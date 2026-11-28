<?php

namespace App\Http\Controllers;

use App\Support\YtDlpOptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Process\Process;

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
     * Fetch media metadata, preview, available formats, and subtitle tracks via AJAX.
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
            ];

            if (! YtDlpOptions::hasCookies()) {
                $cmd[] = '--extractor-args';
                $cmd[] = 'youtube:player_client=web_embedded,android';
            }

            array_push($cmd, ...YtDlpOptions::extraArguments());
            $cmd[] = $url;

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

            // Extract available subtitles & captions
            $subtitles = [];
            if (! empty($data['subtitles'])) {
                foreach ($data['subtitles'] as $lang => $tracks) {
                    $name = ! empty($tracks[0]['name']) ? $tracks[0]['name'] : strtoupper($lang);
                    $subtitles[] = [
                        'code' => $lang,
                        'name' => $name,
                        'auto' => false,
                    ];
                }
            }

            if (! empty($data['automatic_captions'])) {
                foreach ($data['automatic_captions'] as $lang => $tracks) {
                    $name = ! empty($tracks[0]['name']) ? $tracks[0]['name'] : strtoupper($lang);
                    $subtitles[] = [
                        'code' => $lang,
                        'name' => $name.' (Auto)',
                        'auto' => true,
                    ];
                }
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
                    'subtitles' => $subtitles,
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
     * Dispatch media download to background worker and return downloadId instantly.
     */
    public function download(Request $request): JsonResponse|RedirectResponse|BinaryFileResponse
    {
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

        // Clean URL
        $url = $this->sanitizeMediaUrl($rawUrl);
        $this->cleanOldTempFiles();

        // Store parameters in cache for background Artisan command
        Cache::put("download_params_{$downloadId}", [
            'url' => $url,
            'format' => $format,
            'resolution' => $resolution,
            'bitrate' => $bitrate,
            'custom_filename' => $customFilename,
        ], 300);

        // Initialize progress state
        Cache::put("download_progress_{$downloadId}", [
            'stage' => 'initializing',
            'percent' => 5,
            'speed' => 'Connecting...',
            'text' => 'Connecting to media server...',
        ], 300);

        // Spawn detached background worker process
        $artisanPath = base_path('artisan');
        $isWindows = DIRECTORY_SEPARATOR === '\\';
        $phpBinary = $this->resolvePhpCliBinary();

        if ($isWindows) {
            $cmd = sprintf('start "" /B "%s" "%s" app:process-download %s', $phpBinary, $artisanPath, escapeshellarg($downloadId));
            pclose(popen($cmd, 'r'));
        } else {
            $cmd = sprintf('"%s" "%s" app:process-download %s > /dev/null 2>&1 &', $phpBinary, $artisanPath, escapeshellarg($downloadId));
            exec($cmd);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'download_id' => $downloadId,
                'message' => 'Download worker started successfully.',
            ]);
        }

        return response()->json([
            'success' => true,
            'download_id' => $downloadId,
        ]);
    }

    /**
     * Stream the completed media file to the user's browser.
     */
    public function file(string $downloadId): BinaryFileResponse|RedirectResponse
    {
        $fileData = Cache::get("download_file_{$downloadId}");
        $filePath = null;
        $fileName = null;

        if ($fileData && ! empty($fileData['path']) && file_exists($fileData['path'])) {
            $filePath = $fileData['path'];
            $fileName = $fileData['filename'] ?? basename($filePath);
        } else {
            // Fallback scan in temp download folder
            $tempPath = storage_path('app/temp/downloads/'.$downloadId);
            if (File::isDirectory($tempPath)) {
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
        }

        if (! $filePath || ! file_exists($filePath)) {
            return response('Download session expired or file not found. Please try again.', 404);
        }

        return response()
            ->download($filePath, $fileName, [
                'Accept-Ranges' => 'bytes',
                'Cache-Control' => 'no-cache, private',
            ]);
    }

    /**
     * Download the highest quality video thumbnail (Feature 4).
     */
    public function downloadThumbnail(Request $request): BinaryFileResponse|RedirectResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url'],
            'custom_filename' => ['nullable', 'string', 'max:255'],
        ]);

        $this->ensureEnvironmentPath();
        $url = $this->sanitizeMediaUrl($validated['url']);
        $customFilename = ! empty($validated['custom_filename']) ? trim($validated['custom_filename']) : null;
        $downloadId = (string) Str::uuid();
        $tempPath = storage_path('app/temp/thumbnails/'.$downloadId);

        if (! File::isDirectory($tempPath)) {
            File::makeDirectory($tempPath, 0755, true, true);
        }

        try {
            $ytDlpBin = $this->resolveBinaryPath('yt-dlp', env('YT_DLP_PATH'));
            $ffmpegDir = $this->resolveFfmpegDirectory();

            $cmd = [
                $ytDlpBin,
                '--skip-download',
                '--write-thumbnail',
                '--convert-thumbnails', 'jpg',
                '--paths', $tempPath,
                '--output', '%(title).100B.%(ext)s',
            ];

            if (! YtDlpOptions::hasCookies()) {
                $cmd[] = '--extractor-args';
                $cmd[] = 'youtube:player_client=web_embedded,android';
            }

            array_push($cmd, ...YtDlpOptions::extraArguments());
            $cmd[] = $url;

            if ($ffmpegDir) {
                $cmd[] = '--ffmpeg-location';
                $cmd[] = $ffmpegDir;
            }

            $process = new Process($cmd);
            $process->setTimeout(30);
            $process->run();

            $files = File::files($tempPath);
            $thumbFile = null;
            foreach ($files as $file) {
                $ext = strtolower($file->getExtension());
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $thumbFile = $file;
                    break;
                }
            }

            if (! $thumbFile) {
                throw new \RuntimeException('Unable to extract thumbnail image.');
            }

            $filename = $thumbFile->getFilename();
            if ($customFilename) {
                $sanitized = preg_replace('/[^\w\s\d\-_~,;.\[\]\(\)]/u', '', $customFilename);
                $sanitized = trim($sanitized);
                if ($sanitized !== '') {
                    $filename = $sanitized.'_thumbnail.'.$thumbFile->getExtension();
                }
            }

            return response()
                ->download($thumbFile->getPathname(), $filename)
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            if (File::isDirectory($tempPath)) {
                File::deleteDirectory($tempPath);
            }

            Log::error('Thumbnail download failed: '.$e->getMessage(), ['url' => $url]);

            return back()
                ->withInput()
                ->withErrors(['url' => 'Thumbnail download failed: '.$e->getMessage()]);
        }
    }

    /**
     * Download video subtitles or closed captions (Feature 4).
     */
    public function downloadSubtitles(Request $request): BinaryFileResponse|RedirectResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url'],
            'lang' => ['required', 'string', 'max:20'],
            'format' => ['required', 'in:srt,vtt'],
            'custom_filename' => ['nullable', 'string', 'max:255'],
        ]);

        $this->ensureEnvironmentPath();
        $url = $this->sanitizeMediaUrl($validated['url']);
        $lang = $validated['lang'];
        $subFormat = $validated['format'];
        $customFilename = ! empty($validated['custom_filename']) ? trim($validated['custom_filename']) : null;
        $downloadId = (string) Str::uuid();
        $tempPath = storage_path('app/temp/subtitles/'.$downloadId);

        if (! File::isDirectory($tempPath)) {
            File::makeDirectory($tempPath, 0755, true, true);
        }

        try {
            $ytDlpBin = $this->resolveBinaryPath('yt-dlp', env('YT_DLP_PATH'));
            $ffmpegDir = $this->resolveFfmpegDirectory();

            $cmd = [
                $ytDlpBin,
                '--skip-download',
                '--write-subs',
                '--write-auto-subs',
                '--sub-lang', $lang,
                '--convert-subs', $subFormat,
                '--paths', $tempPath,
                '--output', '%(title).100B.%(ext)s',
            ];

            if (! YtDlpOptions::hasCookies()) {
                $cmd[] = '--extractor-args';
                $cmd[] = 'youtube:player_client=web_embedded,android';
            }

            array_push($cmd, ...YtDlpOptions::extraArguments());
            $cmd[] = $url;

            if ($ffmpegDir) {
                $cmd[] = '--ffmpeg-location';
                $cmd[] = $ffmpegDir;
            }

            $process = new Process($cmd);
            $process->setTimeout(30);
            $process->run();

            $files = File::files($tempPath);
            $subFile = null;
            foreach ($files as $file) {
                $ext = strtolower($file->getExtension());
                if ($ext === $subFormat) {
                    $subFile = $file;
                    break;
                }
            }

            if (! $subFile) {
                throw new \RuntimeException('No subtitle file was generated for language: '.$lang);
            }

            $filename = $subFile->getFilename();
            if ($customFilename) {
                $sanitized = preg_replace('/[^\w\s\d\-_~,;.\[\]\(\)]/u', '', $customFilename);
                $sanitized = trim($sanitized);
                if ($sanitized !== '') {
                    $filename = $sanitized.'.'.$lang.'.'.$subFormat;
                }
            }

            return response()
                ->download($subFile->getPathname(), $filename)
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            if (File::isDirectory($tempPath)) {
                File::deleteDirectory($tempPath);
            }

            Log::error('Subtitle download failed: '.$e->getMessage(), ['url' => $url, 'lang' => $lang]);

            return back()
                ->withInput()
                ->withErrors(['url' => 'Subtitle download failed: '.$e->getMessage()]);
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
     * Resolve the PHP CLI executable path even when serving via Apache or PHP-FPM.
     */
    protected function resolvePhpCliBinary(): string
    {
        if (PHP_SAPI === 'cli' && defined('PHP_BINARY') && PHP_BINARY && file_exists(PHP_BINARY)) {
            return PHP_BINARY;
        }

        if (defined('PHP_BINDIR') && PHP_BINDIR) {
            $cliName = DIRECTORY_SEPARATOR === '\\' ? 'php.exe' : 'php';
            $candidate = PHP_BINDIR.DIRECTORY_SEPARATOR.$cliName;
            if (file_exists($candidate)) {
                return $candidate;
            }
        }

        return 'php';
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

    /**
     * Periodically clean up temporary download folders older than 30 minutes.
     */
    protected function cleanOldTempFiles(): void
    {
        try {
            $baseTemp = storage_path('app/temp');
            if (! File::isDirectory($baseTemp)) {
                return;
            }

            $directories = File::directories($baseTemp);
            $now = time();

            foreach ($directories as $subDir) {
                foreach (File::directories($subDir) as $taskDir) {
                    $lastModified = File::lastModified($taskDir);
                    if ($now - $lastModified > 1800) {
                        File::deleteDirectory($taskDir);
                    }
                }
            }
        } catch (\Throwable) {
            // Silently ignore cleanup errors
        }
    }
}
