<?php

namespace App\Support;

final class Media
{
    /** @var array<string, string|null> */
    private static array $webpCache = [];

    /** @var array<string, array{width: int, height: int}|null> */
    private static array $dimensionCache = [];

    public static function webpPath(string $assetPath): ?string
    {
        $normalized = ltrim($assetPath, '/');

        if (array_key_exists($normalized, self::$webpCache)) {
            return self::$webpCache[$normalized];
        }

        if (! preg_match('/\.(jpe?g|png)$/i', $normalized)) {
            return self::$webpCache[$normalized] = null;
        }

        $candidate = preg_replace('/\.(jpe?g|png)$/i', '.webp', $normalized);
        if (! is_string($candidate)) {
            return self::$webpCache[$normalized] = null;
        }

        return self::$webpCache[$normalized] = is_file(public_path($candidate)) ? $candidate : null;
    }

    public static function bestPath(string $assetPath): string
    {
        return self::webpPath($assetPath) ?? ltrim($assetPath, '/');
    }

    public static function bestUrl(string $assetPath): string
    {
        return asset(self::bestPath($assetPath));
    }

    /** @return array{width: int, height: int}|null */
    public static function dimensions(string $assetPath): ?array
    {
        $normalized = ltrim($assetPath, '/');

        if (array_key_exists($normalized, self::$dimensionCache)) {
            return self::$dimensionCache[$normalized];
        }

        $fullPath = public_path($normalized);
        if (! is_file($fullPath)) {
            return self::$dimensionCache[$normalized] = null;
        }

        $size = @getimagesize($fullPath);
        if ($size === false || $size[0] <= 0 || $size[1] <= 0) {
            return self::$dimensionCache[$normalized] = null;
        }

        return self::$dimensionCache[$normalized] = [
            'width' => (int) $size[0],
            'height' => (int) $size[1],
        ];
    }
}
