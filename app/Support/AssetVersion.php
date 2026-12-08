<?php

namespace App\Support;

/**
 * Cache-busting token for files in public/.
 *
 * Uses a short content hash rather than filemtime(): deploy builds can reset
 * file timestamps, which left browsers (e.g. Edge) on stale CSS/JS after a deploy.
 * Large files (video etc.) fall back to size + mtime to avoid hashing them per request.
 */
class AssetVersion
{
    /** @var array<string, string> */
    private static array $cache = [];

    public static function of(string $relativePath): string
    {
        if (isset(self::$cache[$relativePath])) {
            return self::$cache[$relativePath];
        }

        $path = public_path($relativePath);

        if (! is_file($path)) {
            return self::$cache[$relativePath] = '0';
        }

        $size = (int) filesize($path);

        $token = $size <= 2 * 1024 * 1024
            ? substr(md5_file($path) ?: (string) $size, 0, 10)
            : $size.'-'.filemtime($path);

        return self::$cache[$relativePath] = $token;
    }
}
