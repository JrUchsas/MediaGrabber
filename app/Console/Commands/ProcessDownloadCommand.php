<?php

namespace App\Console\Commands;

use App\Support\YtDlpOptions;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class ProcessDownloadCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:process-download {downloadId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Execute a media download task in the background and stream progress to Cache';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $downloadId = $this->argument('downloadId');

        try {
            $params = Cache::get("download_params_{$downloadId}");

            if (! is_array($params)) {
                Log::error("Download parameters not found in cache for ID: {$downloadId}");
                Cache::put("download_progress_{$downloadId}", [
                    'stage' => 'error',
                    'percent' => 0,
                    'speed' => 'Failed',
                    'text' => 'Download session expired or invalid.',
                ], 60);

                return self::FAILURE;
            }

            $url = $params['url'];
            $format = $params['format'] ?? 'video';
            $resolution = $params['resolution'] ?? 'best';
            $bitrate = $params['bitrate'] ?? 'best';
            $customFilename = $params['custom_filename'] ?? null;

            $tempPath = storage_path('app/temp/downloads/'.$downloadId);
            if (! File::isDirectory($tempPath)) {
                File::makeDirectory($tempPath, 0755, true, true);
            }

            $this->ensureEnvironmentPath();

            $ytDlpBin = $this->resolveBinaryPath('yt-dlp', env('YT_DLP_PATH'));
            $ffmpegDir = $this->resolveFfmpegDirectory();

            if (! $ytDlpBin) {
                Cache::put("download_progress_{$downloadId}", [
                    'stage' => 'error',
                    'percent' => 0,
                    'speed' => 'Failed',
                    'text' => 'yt-dlp executable not found.',
                ], 60);

                return self::FAILURE;
            }

            $cmd = [
                $ytDlpBin,
                '--no-playlist',
                '--no-cache-dir',
                '--retries', '5',
                '--fragment-retries', '5',
                '--write-info-json',
                '--paths', $tempPath,
                '--output', '%(title).100B.%(ext)s',
                '--newline',
                '--user-agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36',
            ];

            if ($ffmpegDir) {
                $cmd[] = '--ffmpeg-location';
                $cmd[] = $ffmpegDir;
            }

            if ($format === 'audio') {
                $audioQuality = match ($bitrate) {
                    '256k' => '256K',
                    '192k' => '192K',
                    '128k' => '128K',
                    '64k' => '64K',
                    default => '320K',
                };

                if (! YtDlpOptions::hasCookies()) {
                    $cmd[] = '--extractor-args';
                    $cmd[] = 'youtube:player_client=web_creator,mweb,web,android';
                }
                $cmd[] = '-x';
                $cmd[] = '--audio-format';
                $cmd[] = 'mp3';
                $cmd[] = '--audio-quality';
                $cmd[] = $audioQuality;
                $cmd[] = '--embed-thumbnail';
                $cmd[] = '--embed-metadata';
            } else {
                $formatSelector = match ($resolution) {
                    '1080', 'best' => 'bestvideo[height<=1080]+bestaudio/best[height<=1080]/best',
                    '720' => 'bestvideo[height<=720]+bestaudio/best[height<=720]/best',
                    '480' => 'bestvideo[height<=480]+bestaudio/best[height<=480]/best',
                    '360' => 'bestvideo[height<=360]+bestaudio/best[height<=360]/best',
                };

                if (! YtDlpOptions::hasCookies()) {
                    $cmd[] = '--extractor-args';
                    $cmd[] = 'youtube:player_client=web,web_embedded,android';
                }
                $cmd[] = '-f';
                $cmd[] = $formatSelector;
                $cmd[] = '--merge-output-format';
                $cmd[] = 'mp4';
                $cmd[] = '--embed-metadata';
            }

            array_push($cmd, ...YtDlpOptions::extraArguments());
            $cmd[] = $url;

            Cache::put("download_progress_{$downloadId}", [
                'stage' => 'downloading',
                'percent' => 10,
                'speed' => 'Processing...',
                'text' => 'Fetching stream and preparing download...',
            ], 180);

            $process = new Process($cmd);
            $process->setTimeout(300);

            $lastKnownSpeed = null;
            $lastKnownPercent = 10;

            $process->run(function (string $type, string $buffer) use ($downloadId, &$lastKnownSpeed, &$lastKnownPercent): void {
                $lines = explode("\n", $buffer);
                foreach ($lines as $line) {
                    $trimmed = trim($line);
                    if ($trimmed === '') {
                        continue;
                    }

                    if (preg_match('/\[download\]\s+(?<percent>\d+(?:\.\d+)?%)\s+of\s+(?<size>[~]?\d+(?:\.\d+)?(?:K|M|G)iB)(?:\s+at\s+(?<speed>\d+(?:\.\d+)?(?:K|M|G)iB\/s))?/i', $trimmed, $pm)) {
                        if (! empty($pm['speed'])) {
                            $lastKnownSpeed = trim($pm['speed']);
                        }
                        $cleanPercent = (float) str_replace('%', '', (string) $pm['percent']);
                        $lastKnownPercent = min(94, max($lastKnownPercent, (int) round($cleanPercent)));

                        Cache::put("download_progress_{$downloadId}", [
                            'stage' => 'downloading',
                            'percent' => $lastKnownPercent,
                            'speed' => $lastKnownSpeed ?: 'Processing stream...',
                            'text' => "Downloading media stream ({$lastKnownPercent}%)...",
                        ], 180);
                    }

                    if (str_contains($trimmed, '[ffmpeg]') || str_contains($trimmed, '[Merger]') || str_contains($trimmed, '[ExtractAudio]')) {
                        $lastKnownPercent = max($lastKnownPercent, 96);
                        Cache::put("download_progress_{$downloadId}", [
                            'stage' => 'transcoding',
                            'percent' => 96,
                            'speed' => $lastKnownSpeed ?: 'Processing...',
                            'text' => 'Assembling & finalizing media...',
                        ], 180);
                    }
                }
            });

            if (! $process->isSuccessful()) {
                Cache::put("download_progress_{$downloadId}", [
                    'stage' => 'error',
                    'percent' => 0,
                    'speed' => 'Failed',
                    'text' => 'Download failed: '.($process->getErrorOutput() ?: 'Extraction error'),
                ], 60);

                return self::FAILURE;
            }

            // Find completed media file
            $files = File::files($tempPath);
            $filePath = null;
            $fileName = null;

            foreach ($files as $file) {
                $ext = strtolower($file->getExtension());
                if (in_array($ext, ['mp4', 'mp3', 'm4a', 'webm', 'mkv']) && ! str_ends_with($file->getFilename(), '.part') && ! str_ends_with($file->getFilename(), '.info.json')) {
                    $filePath = $file->getPathname();
                    $fileName = $file->getFilename();
                    break;
                }
            }

            if (! $filePath || ! file_exists($filePath)) {
                Cache::put("download_progress_{$downloadId}", [
                    'stage' => 'error',
                    'percent' => 0,
                    'speed' => 'Failed',
                    'text' => 'No media file could be assembled.',
                ], 60);

                return self::FAILURE;
            }

            // Handle custom filename
            if ($customFilename) {
                $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                $sanitized = preg_replace('/[^\w\s\d\-_~,;.\[\]\(\)]/u', '', $customFilename);
                $sanitized = trim($sanitized);
                if ($sanitized !== '') {
                    $newFileName = $sanitized.'.'.$ext;
                    $newFilePath = $tempPath.DIRECTORY_SEPARATOR.$newFileName;
                    File::move($filePath, $newFilePath);
                    $filePath = $newFilePath;
                    $fileName = $newFileName;
                }
            }

            // Store file info for download endpoint
            Cache::put("download_file_{$downloadId}", [
                'path' => $filePath,
                'filename' => $fileName,
            ], 300);

            $cleanTitle = pathinfo($fileName, PATHINFO_FILENAME);
            $metaTitle = null;
            $metaThumbnail = null;
            $metaDuration = null;
            $metaUploader = null;
            $metaPlatform = null;

            $infoFiles = File::glob($tempPath.DIRECTORY_SEPARATOR.'*.info.json');
            if (! empty($infoFiles)) {
                $infoJson = json_decode(File::get($infoFiles[0]), true);
                if (is_array($infoJson)) {
                    $metaTitle = $infoJson['title'] ?? null;
                    $metaThumbnail = $infoJson['thumbnail'] ?? null;
                    $metaDuration = $infoJson['duration_string'] ?? null;
                    if (! $metaDuration && ! empty($infoJson['duration'])) {
                        $dur = (int) $infoJson['duration'];
                        $metaDuration = $dur >= 3600
                            ? sprintf('%02d:%02d:%02d', ($dur / 3600), ($dur / 60 % 60), $dur % 60)
                            : sprintf('%02d:%02d', ($dur / 60 % 60), $dur % 60);
                    }
                    $metaUploader = $infoJson['uploader'] ?? ($infoJson['channel'] ?? null);
                    $metaPlatform = $infoJson['extractor_key'] ?? ($infoJson['extractor'] ?? null);
                }
            }

            Cache::put("download_progress_{$downloadId}", [
                'stage' => 'completed',
                'percent' => 100,
                'speed' => $lastKnownSpeed ?: 'Complete',
                'text' => 'Download ready! Saving file to your device...',
                'title' => $metaTitle ?: $cleanTitle,
                'filename' => $fileName,
                'thumbnail' => $metaThumbnail,
                'duration' => $metaDuration,
                'uploader' => $metaUploader,
                'platform' => $metaPlatform,
                'file_url' => route('downloader.file', ['downloadId' => $downloadId], false),
            ], 300);

            return self::SUCCESS;

        } catch (\Throwable $e) {
            Log::error('Background download command failed: '.$e->getMessage(), [
                'download_id' => $downloadId,
                'exception' => $e,
            ]);

            Cache::put("download_progress_{$downloadId}", [
                'stage' => 'error',
                'percent' => 0,
                'speed' => 'Failed',
                'text' => 'Download failed: '.$e->getMessage(),
            ], 60);

            return self::FAILURE;
        }
    }

    protected function ensureEnvironmentPath(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $userProfile = getenv('USERPROFILE') ?: ($_SERVER['USERPROFILE'] ?? null) ?: 'C:\\Users\\juchs';
            $tempDir = getenv('TEMP') ?: ($_SERVER['TEMP'] ?? null) ?: ($userProfile.'\\AppData\\Local\\Temp');
            $localAppData = getenv('LOCALAPPDATA') ?: ($_SERVER['LOCALAPPDATA'] ?? null) ?: ($userProfile.'\\AppData\\Local');
            $appData = getenv('APPDATA') ?: ($_SERVER['APPDATA'] ?? null) ?: ($userProfile.'\\AppData\\Roaming');
            $systemRoot = getenv('SystemRoot') ?: ($_SERVER['SystemRoot'] ?? 'C:\\Windows');

            putenv("TEMP={$tempDir}");
            putenv("TMP={$tempDir}");
            putenv("USERPROFILE={$userProfile}");
            putenv("LOCALAPPDATA={$localAppData}");
            putenv("APPDATA={$appData}");
            putenv("SystemRoot={$systemRoot}");
            putenv("WINDIR={$systemRoot}");

            $_ENV['TEMP'] = $tempDir;
            $_ENV['TMP'] = $tempDir;
            $_ENV['USERPROFILE'] = $userProfile;
            $_ENV['LOCALAPPDATA'] = $localAppData;
            $_ENV['APPDATA'] = $appData;
            $_ENV['SystemRoot'] = $systemRoot;

            $_SERVER['TEMP'] = $tempDir;
            $_SERVER['TMP'] = $tempDir;
            $_SERVER['USERPROFILE'] = $userProfile;
            $_SERVER['LOCALAPPDATA'] = $localAppData;
            $_SERVER['APPDATA'] = $appData;
            $_SERVER['SystemRoot'] = $systemRoot;

            $additionalPaths = [
                'C:\\Program Files\\nodejs',
                $userProfile.'\\AppData\\Local\\Microsoft\\WinGet\\Links',
                $userProfile.'\\AppData\\Local\\Programs\\Python\\Python314',
                $userProfile.'\\AppData\\Local\\Programs\\Python\\Python314\\Scripts',
                $this->resolveFfmpegDirectory() ?? '',
                'C:\\Windows\\system32',
                'C:\\Windows',
            ];

            $currentPath = getenv('PATH') ?: ($_SERVER['PATH'] ?? '');
            $pathsToAdd = [];

            foreach ($additionalPaths as $path) {
                if ($path !== '' && file_exists($path) && ! str_contains($currentPath, $path)) {
                    $pathsToAdd[] = $path;
                }
            }

            if (! empty($pathsToAdd)) {
                $newPath = implode(';', $pathsToAdd).';'.$currentPath;
                putenv('PATH='.$newPath);
                $_ENV['PATH'] = $newPath;
                $_SERVER['PATH'] = $newPath;
            }
        }
    }

    protected function resolveFfmpegDirectory(): ?string
    {
        if ($customPath = env('FFMPEG_PATH')) {
            return is_dir($customPath) ? $customPath : dirname($customPath);
        }

        if (DIRECTORY_SEPARATOR === '\\') {
            $userProfile = getenv('USERPROFILE') ?: ($_SERVER['USERPROFILE'] ?? null) ?: 'C:\\Users\\juchs';
            $packagesDir = $userProfile.'\\AppData\\Local\\Microsoft\\WinGet\\Packages';

            if (File::isDirectory($packagesDir)) {
                $ffmpegFiles = File::glob($packagesDir.'/**/bin/ffmpeg.exe');
                if (! empty($ffmpegFiles)) {
                    return dirname($ffmpegFiles[0]);
                }
            }

            $linksDir = $userProfile.'\\AppData\\Local\\Microsoft\\WinGet\\Links';
            if (file_exists($linksDir.'\\ffmpeg.exe')) {
                return $linksDir;
            }
        }

        $unixPaths = ['/usr/local/bin', '/usr/bin', '/bin'];
        foreach ($unixPaths as $path) {
            if (file_exists($path.'/ffmpeg')) {
                return $path;
            }
        }

        return null;
    }

    protected function resolveBinaryPath(string $binaryName, ?string $customPath = null): ?string
    {
        if ($customPath && file_exists($customPath)) {
            return $customPath;
        }

        $isWindows = DIRECTORY_SEPARATOR === '\\';
        $executable = $isWindows ? $binaryName.'.exe' : $binaryName;

        if ($isWindows) {
            $userProfile = getenv('USERPROFILE') ?: ($_SERVER['USERPROFILE'] ?? null) ?: 'C:\\Users\\juchs';
            if ($userProfile) {
                $wingetPath = $userProfile.'\\AppData\\Local\\Microsoft\\WinGet\\Links\\'.$executable;
                if (file_exists($wingetPath)) {
                    return $wingetPath;
                }
            }

            $directPath = 'C:\\Users\\juchs\\AppData\\Local\\Microsoft\\WinGet\\Links\\'.$executable;
            if (file_exists($directPath)) {
                return $directPath;
            }
        }

        $unixPaths = [
            '/usr/local/bin/'.$binaryName,
            '/usr/bin/'.$binaryName,
            '/bin/'.$binaryName,
        ];

        foreach ($unixPaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }
}
