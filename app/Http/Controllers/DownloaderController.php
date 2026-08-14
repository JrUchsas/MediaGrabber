<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Process\Process;
use YoutubeDl\Options;
use YoutubeDl\YoutubeDl;

class DownloaderController extends Controller
{
    /**
     * Display the downloader landing page.
     */
    public function index()
    {
        return view('downloader');
    }

    /**
     * Fetch media metadata, preview, and available formats via AJAX.
     */
    public function info(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url'],
        ]);

        $this->ensureEnvironmentPath();
        $url = $this->sanitizeMediaUrl($validated['url']);

        try {
            $ytDlpBin = $this->resolveBinaryPath('yt-dlp', env('YT_DLP_PATH'));
            if (! $ytDlpBin) {
                throw new \RuntimeException('yt-dlp binary is not installed or resolved.');
            }

            $cmd = [
                $ytDlpBin,
                '--dump-single-json',
                '--no-playlist',
                '--skip-download',
                '--no-warnings',
                '--extractor-args',
                'youtube:player_client=web_embedded,tv_embedded,android',
                $url,
            ];

            $process = new Process($cmd);
            $process->setTimeout(30);
            $process->run();

            if (! $process->isSuccessful()) {
                throw new \RuntimeException($process->getErrorOutput() ?: 'Failed to fetch media metadata.');
            }

            $data = json_decode($process->getOutput(), true);

            if (! is_array($data) || empty($data['title'])) {
                throw new \RuntimeException('Could not parse metadata from the provided URL.');
            }

            $resolutions = [];
            if (! empty($data['formats'])) {
                foreach ($data['formats'] as $f) {
                    if (! empty($f['height']) && is_numeric($f['height'])) {
                        $height = (int) $f['height'];
                        if (in_array($height, [1080, 720, 480, 360])) {
                            $resolutions[] = $height;
                        }
                    }
                }
            }

            $resolutions = array_values(array_unique($resolutions));
            rsort($resolutions);

            // Formatted duration
            $durationFormatted = $data['duration_string'] ?? null;
            if (! $durationFormatted && ! empty($data['duration'])) {
                $duration = (int) $data['duration'];
                $durationFormatted = $duration >= 3600
                    ? sprintf('%02d:%02d:%02d', ($duration / 3600), ($duration / 60 % 60), $duration % 60)
                    : sprintf('%02d:%02d', ($duration / 60 % 60), $duration % 60);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'title' => $data['title'] ?? 'Unknown Title',
                    'uploader' => $data['uploader'] ?? ($data['channel'] ?? 'Unknown Artist/Creator'),
                    'thumbnail' => $data['thumbnail'] ?? null,
                    'duration' => $durationFormatted ?: 'Live / Unknown',
                    'platform' => $data['extractor_key'] ?? ($data['extractor'] ?? 'Social Media'),
                    'resolutions' => $resolutions,
                ],
            ]);

        } catch (\Throwable $e) {
            Log::error('Info fetch failed: '.$e->getMessage(), ['url' => $url]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to preview media: '.$e->getMessage(),
            ], 422);
        }
    }

    /**
     * Check real-time progress for a running download task (Feature 2).
     */
    public function progress(string $downloadId): JsonResponse
    {
        $data = Cache::get("download_progress_{$downloadId}");

        if (! $data) {
            return response()->json([
                'success' => true,
                'stage' => 'initializing',
                'percent' => 5,
                'speed' => 'Connecting...',
                'text' => 'Connecting to media server...',
            ]);
        }

        return response()->json(array_merge(['success' => true], $data));
    }

    /**
     * Process the URL and stream the downloaded media file to the user.
     */
    public function download(Request $request): BinaryFileResponse|RedirectResponse
    {
        // Increase execution time for larger downloads
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $validated = $request->validate([
            'url' => ['required', 'url'],
            'format' => ['required', 'in:video,audio'],
            'resolution' => ['nullable', 'string', 'in:best,1080,720,480,360'],
            'bitrate' => ['nullable', 'string', 'in:best,320k,256k,192k,128k,64k'],
            'custom_filename' => ['nullable', 'string', 'max:255'],
            'download_id' => ['nullable', 'string', 'max:100'],
        ]);

        $rawUrl = $validated['url'];
        $format = $validated['format'];
        $resolution = $validated['resolution'] ?? 'best';
        $bitrate = $validated['bitrate'] ?? 'best';
        $customFilename = ! empty($validated['custom_filename']) ? trim($validated['custom_filename']) : null;
        $downloadId = ! empty($validated['download_id']) ? trim($validated['download_id']) : (string) Str::uuid();

        // Initialize progress state in cache
        Cache::put("download_progress_{$downloadId}", [
            'stage' => 'initializing',
            'percent' => 8,
            'speed' => 'Connecting...',
            'text' => 'Initializing stream extractor...',
        ], 120);

        // Ensure system PATH and Windows PyInstaller temp environment variables are populated
        $this->ensureEnvironmentPath();

        // Clean and sanitize the URL (strip playlist & mix tracking parameters)
        $url = $this->sanitizeMediaUrl($rawUrl);

        $tempPath = storage_path('app/temp/downloads/'.$downloadId);

        if (! File::isDirectory($tempPath)) {
            File::makeDirectory($tempPath, 0755, true, true);
        }

        $processLogs = [];
        $lastKnownSpeed = null;
        $lastKnownSize = null;

        try {
            $yt = new YoutubeDl;

            // Progress callback for live percentage & speed tracking
            $yt->onProgress(function ($target, $percent, $size, $speed) use ($downloadId, &$lastKnownSpeed, &$lastKnownSize): void {
                $cleanPercent = (float) str_replace('%', '', (string) $percent);
                $rounded = min(94, max(10, (int) round($cleanPercent)));

                if (! empty($speed) && trim($speed) !== '' && ! str_contains(strtolower($speed), 'unknown')) {
                    $lastKnownSpeed = trim($speed);
                }
                if (! empty($size) && trim($size) !== '') {
                    $lastKnownSize = trim($size);
                }

                Cache::put("download_progress_{$downloadId}", [
                    'stage' => 'downloading',
                    'percent' => $rounded,
                    'size' => $lastKnownSize,
                    'speed' => $lastKnownSpeed ?: 'Processing stream...',
                    'text' => "Downloading media stream ({$rounded}%)...",
                ], 120);
            });

            // Capture CLI output for debugging & transcode/merge detection + buffer regex fallback
            $yt->debug(function (string $type, string $buffer) use (&$processLogs, $downloadId, &$lastKnownSpeed, &$lastKnownSize): void {
                $trimmed = trim($buffer);
                if ($trimmed !== '') {
                    $processLogs[] = "[$type] ".$trimmed;

                    if (preg_match('/\[download\]\s+(?<percent>\d+(?:\.\d+)?%)\s+of\s+(?<size>[~]?\d+(?:\.\d+)?(?:K|M|G)iB)(?:\s+at\s+(?<speed>\d+(?:\.\d+)?(?:K|M|G)iB\/s))?/i', $buffer, $pm)) {
                        if (! empty($pm['speed'])) {
                            $lastKnownSpeed = trim($pm['speed']);
                        }
                        if (! empty($pm['size'])) {
                            $lastKnownSize = trim($pm['size']);
                        }
                        $cleanPercent = (float) str_replace('%', '', (string) $pm['percent']);
                        $rounded = min(94, max(10, (int) round($cleanPercent)));

                        Cache::put("download_progress_{$downloadId}", [
                            'stage' => 'downloading',
                            'percent' => $rounded,
                            'size' => $lastKnownSize,
                            'speed' => $lastKnownSpeed ?: 'Processing stream...',
                            'text' => "Downloading media stream ({$rounded}%)...",
                        ], 120);
                    }

                    if (str_contains($buffer, '[ffmpeg]') || str_contains($buffer, '[Merger]') || str_contains($buffer, '[ExtractAudio]')) {
                        Cache::put("download_progress_{$downloadId}", [
                            'stage' => 'transcoding',
                            'percent' => 96,
                            'speed' => $lastKnownSpeed ?: 'Processing...',
                            'text' => 'Transcoding & assembling media...',
                        ], 120);
                    }
                }
            });

            $ytDlpBin = $this->resolveBinaryPath('yt-dlp', env('YT_DLP_PATH'));
            if ($ytDlpBin) {
                $yt->setBinPath($ytDlpBin);
            }

            $options = Options::create()
                ->downloadPath($tempPath)
                ->url($url)
                ->output('%(title).100B.%(ext)s')
                ->noPlaylist()
                ->userAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36')
                ->extractorArgs('youtube', 'player_client=web_embedded,tv_embedded,android');

            $ffmpegDir = $this->resolveFfmpegDirectory();
            if ($ffmpegDir) {
                $options = $options->ffmpegLocation($ffmpegDir);
            }

            if ($format === 'audio') {
                $audioQuality = match ($bitrate) {
                    '256k' => '256K',
                    '192k' => '192K',
                    '128k' => '128K',
                    '64k' => '64K',
                    default => '320K', // Fixed 320 kbps CBR for best quality
                };

                $options = $options->extractAudio(true)
                    ->audioFormat('mp3')
                    ->audioQuality($audioQuality);
            } else {
                $formatSelector = match ($resolution) {
                    '1080', 'best' => 'bestvideo[height<=1080]+bestaudio/best[height<=1080]/best',
                    '720' => 'bestvideo[height<=720]+bestaudio/best[height<=720]/best',
                    '480' => 'bestvideo[height<=480]+bestaudio/best[height<=480]/best',
                    '360' => 'bestvideo[height<=360]+bestaudio/best[height<=360]/best',
                };

                $options = $options->format($formatSelector)
                    ->mergeOutputFormat('mp4');
            }

            $collection = $yt->download($options);
            $filePath = null;
            $fileName = null;

            // Strategy 1: Check wrapper's parsed video collection
            foreach ($collection->getVideos() as $video) {
                if ($video->getError() !== null) {
                    throw new \RuntimeException($video->getError());
                }

                $downloadedFile = $video->getFile();
                if ($downloadedFile && file_exists($downloadedFile->getPathname())) {
                    $filePath = $downloadedFile->getPathname();
                    $fileName = $downloadedFile->getFilename();
                    break;
                }
            }

            // Strategy 2: Fallback scan for downloaded media file directly in temp folder
            if (! $filePath || ! file_exists($filePath)) {
                $files = File::files($tempPath);
                foreach ($files as $file) {
                    $ext = strtolower($file->getExtension());
                    if (in_array($ext, ['mp4', 'mp3', 'm4a', 'webm', 'mkv']) && ! str_ends_with($file->getFilename(), '.part') && ! str_ends_with($file->getFilename(), '.info.json')) {
                        $filePath = $file->getPathname();
                        $fileName = $file->getFilename();
                        break;
                    }
                }
            }

            if (! $filePath || ! file_exists($filePath)) {
                throw new \RuntimeException('No media stream could be extracted from the provided URL.');
            }

            // Custom Filename Renaming
            if ($customFilename) {
                $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                $sanitized = preg_replace('/[^\w\s\d\-_~,;.\[\]\(\)]/u', '', $customFilename);
                $sanitized = trim($sanitized);
                if ($sanitized !== '') {
                    $fileName = $sanitized.'.'.$extension;
                }
            }

            // Mark completion in cache
            Cache::put("download_progress_{$downloadId}", [
                'stage' => 'completed',
                'percent' => 100,
                'speed' => $lastKnownSpeed ?: 'Complete',
                'text' => 'Download ready! Saving file to your device...',
            ], 60);

            return response()
                ->download($filePath, $fileName)
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            if (File::isDirectory($tempPath)) {
                File::deleteDirectory($tempPath);
            }

            Cache::put("download_progress_{$downloadId}", [
                'stage' => 'error',
                'percent' => 0,
                'speed' => 'Failed',
                'text' => 'Download failed: '.$e->getMessage(),
            ], 60);

            Log::error('Media download failed: '.$e->getMessage(), [
                'url' => $url,
                'raw_url' => $rawUrl,
                'format' => $format,
                'resolution' => $resolution,
                'bitrate' => $bitrate,
                'process_logs' => implode("\n", $processLogs),
            ]);

            return back()
                ->withInput()
                ->withErrors(['url' => 'Download failed: '.$e->getMessage()]);
        }
    }

    /**
     * Ensure environment PATH and PyInstaller variables (TEMP/TMP/LOCALAPPDATA) are set in PHP.
     */
    protected function ensureEnvironmentPath(): void
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            $userProfile = getenv('USERPROFILE') ?: ($_SERVER['USERPROFILE'] ?? null) ?: 'C:\\Users\\juchs';
            $tempDir = getenv('TEMP') ?: ($_SERVER['TEMP'] ?? null) ?: ($userProfile.'\\AppData\\Local\\Temp');
            $localAppData = getenv('LOCALAPPDATA') ?: ($_SERVER['LOCALAPPDATA'] ?? null) ?: ($userProfile.'\\AppData\\Local');
            $appData = getenv('APPDATA') ?: ($_SERVER['APPDATA'] ?? null) ?: ($userProfile.'\\AppData\\Roaming');
            $systemRoot = getenv('SystemRoot') ?: ($_SERVER['SystemRoot'] ?? 'C:\\Windows');

            // Set environment for PyInstaller and child processes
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
                $userProfile.'\\AppData\\Local\\Microsoft\\WinGet\\Links',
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

    /**
     * Clean up input URLs (e.g. remove playlist/mix parameters from YouTube URLs).
     */
    protected function sanitizeMediaUrl(string $url): string
    {
        $parsed = parse_url($url);

        if (! isset($parsed['host'])) {
            return $url;
        }

        $host = strtolower($parsed['host']);

        // Check if YouTube URL
        if (str_contains($host, 'youtube.com') || str_contains($host, 'youtu.be')) {
            // Standard watch URL: extract video ID and strip mix/playlist params
            if (isset($parsed['query'])) {
                parse_str($parsed['query'], $queryParams);
                if (isset($queryParams['v'])) {
                    return 'https://www.youtube.com/watch?v='.$queryParams['v'];
                }
            }

            // Shortened youtu.be URL
            if (str_contains($host, 'youtu.be') && isset($parsed['path'])) {
                $videoId = trim($parsed['path'], '/');
                if ($videoId !== '') {
                    return 'https://www.youtube.com/watch?v='.$videoId;
                }
            }
        }

        return $url;
    }

    /**
     * Locate the directory containing FFmpeg & FFprobe binaries.
     */
    protected function resolveFfmpegDirectory(): ?string
    {
        if ($customPath = env('FFMPEG_PATH')) {
            return is_dir($customPath) ? $customPath : dirname($customPath);
        }

        $isWindows = DIRECTORY_SEPARATOR === '\\';

        if ($isWindows) {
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

    /**
     * Resolve the absolute path to a system executable.
     */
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
