<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class YtDlpOptions
{
    /**
     * Build optional yt-dlp authentication and proxy CLI arguments from environment variables.
     *
     * @return array<int, string>
     */
    public static function extraArguments(): array
    {
        $args = [];

        if (file_exists('/usr/local/bin/deno')) {
            $args[] = '--js-runtimes';
            $args[] = 'deno:/usr/local/bin/deno';
        }

        if (file_exists('/usr/local/bin/node')) {
            $args[] = '--js-runtimes';
            $args[] = 'node:/usr/local/bin/node';
        }

        $cookiesPath = self::resolveCookiesFilePath();
        if ($cookiesPath !== null) {
            $args[] = '--cookies';
            $args[] = $cookiesPath;
        }

        $proxy = env('YT_DLP_PROXY');
        if (is_string($proxy) && trim($proxy) !== '') {
            $args[] = '--proxy';
            $args[] = trim($proxy);
        }

        return $args;
    }

    /**
     * Determine whether cookies are configured for yt-dlp requests.
     */
    public static function hasCookies(): bool
    {
        return self::resolveCookiesFilePath() !== null;
    }

    /**
     * Resolve a readable Netscape cookies.txt path from env vars, materializing inline cookies if needed.
     */
    public static function resolveCookiesFilePath(): ?string
    {
        $configuredPath = env('YT_DLP_COOKIES_PATH');
        if (is_string($configuredPath) && trim($configuredPath) !== '' && file_exists(trim($configuredPath))) {
            return trim($configuredPath);
        }

        $rawCookies = null;
        $b64Cookies = env('YT_DLP_COOKIES_B64');
        if (is_string($b64Cookies) && trim($b64Cookies) !== '') {
            $decoded = base64_decode(trim($b64Cookies), true);
            if ($decoded !== false && trim($decoded) !== '') {
                $rawCookies = $decoded;
            }
        }

        if ($rawCookies === null) {
            $inlineCookies = env('YT_DLP_COOKIES');
            if (is_string($inlineCookies) && trim($inlineCookies) !== '') {
                $rawCookies = str_replace(["\r\n", '\\n'], "\n", $inlineCookies);
            }
        }

        if ($rawCookies === null) {
            return null;
        }

        $targetPath = storage_path('app/temp/yt-dlp-cookies.txt');
        $targetDir = dirname($targetPath);
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true, true);
        }

        $hashPath = storage_path('app/temp/yt-dlp-cookies.sha256');
        $newHash = hash('sha256', $rawCookies);
        $existingHash = file_exists($hashPath) ? trim((string) @file_get_contents($hashPath)) : null;

        if (! file_exists($targetPath) || $existingHash !== $newHash) {
            file_put_contents($targetPath, $rawCookies);
            @chmod($targetPath, 0600);
            file_put_contents($hashPath, $newHash);
        }

        return $targetPath;
    }
}
