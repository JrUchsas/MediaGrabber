<?php

namespace App\Support;

class YtDlpHelper
{
    /**
     * Determine whether the given URL belongs to YouTube.
     */
    public static function isYouTubeUrl(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return str_contains($host, 'youtube.com') || str_contains($host, 'youtu.be');
    }

    /**
     * Build optional yt-dlp authentication cookie flags from environment settings.
     *
     * @return list<string>
     */
    public static function cookieArguments(): array
    {
        $cookiesPath = env('YT_DLP_COOKIES_PATH');
        if (is_string($cookiesPath) && $cookiesPath !== '' && is_file($cookiesPath)) {
            return ['--cookies', $cookiesPath];
        }

        $cookiesFromBrowser = env('YT_DLP_COOKIES_FROM_BROWSER');
        if (is_string($cookiesFromBrowser) && trim($cookiesFromBrowser) !== '') {
            return ['--cookies-from-browser', trim($cookiesFromBrowser)];
        }

        return [];
    }

    /**
     * Extract unique descending video quality tiers from yt-dlp format entries.
     *
     * @param  array<int, array<string, mixed>>  $formats
     * @return list<int>
     */
    public static function extractResolutions(array $formats): array
    {
        $allowedTiers = [2160, 1440, 1080, 720, 540, 480, 360];
        $resolutions = [];

        foreach ($formats as $format) {
            $height = isset($format['height']) && is_numeric($format['height']) ? (int) $format['height'] : 0;
            $width = isset($format['width']) && is_numeric($format['width']) ? (int) $format['width'] : 0;

            if ($height <= 0) {
                continue;
            }

            // Use the shorter edge for portrait/vertical videos (e.g. 720x1280 Reels -> 720p).
            $effectiveTier = ($width > 0 && $height > $width) ? $width : $height;

            if (in_array($effectiveTier, $allowedTiers, true)) {
                $resolutions[] = $effectiveTier;
            }
        }

        $unique = array_values(array_unique($resolutions));
        rsort($unique);

        return $unique;
    }
}
