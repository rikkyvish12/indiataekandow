<?php

namespace App\Services;

class WebpImageService
{
    /** @var array<string, array{src:string,width:int,height:int,fallback:string}> */
    protected static array $cache = [];

    /**
     * Resolve explicit image dimensions and auto-convert local PNG/JPG assets to cached WebP.
     *
     * @return array{src:string, width:int, height:int, fallback:string}
     */
    public static function attrs(?string $rawSrc, int $defaultWidth = 800, int $defaultHeight = 533): array
    {
        $src = trim((string) $rawSrc);
        if ($src === '') {
            return [
                'src'      => '',
                'width'    => $defaultWidth,
                'height'   => $defaultHeight,
                'fallback' => '',
            ];
        }

        $cacheKey = $src . '|' . $defaultWidth . '|' . $defaultHeight;
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }

        $relativePath = self::toLocalRelativePath($src);
        $fallbackUrl = preg_match('#^https?://#i', $src) ? $src : url('/' . ltrim($src, '/'));

        $width = $defaultWidth;
        $height = $defaultHeight;
        $finalUrl = $fallbackUrl;

        if ($relativePath !== null) {
            $fullPath = public_path(ltrim($relativePath, '/'));
            if (is_file($fullPath)) {
                $size = @getimagesize($fullPath);
                if (is_array($size) && !empty($size[0]) && !empty($size[1])) {
                    $width = (int) $size[0];
                    $height = (int) $size[1];
                }

                $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                    $webpUrl = self::ensureWebp($fullPath, $relativePath, $ext);
                    if ($webpUrl !== null) {
                        $finalUrl = $webpUrl;
                    }
                }
            }
        }

        return self::$cache[$cacheKey] = [
            'src'      => $finalUrl,
            'width'    => $width,
            'height'   => $height,
            'fallback' => $fallbackUrl,
        ];
    }

    protected static function toLocalRelativePath(string $src): ?string
    {
        if (preg_match('#^https?://#i', $src)) {
            $appHost = parse_url((string) config('app.url', ''), PHP_URL_HOST);
            $reqHost = request() ? request()->getHost() : null;
            $srcHost = parse_url($src, PHP_URL_HOST);
            $allowed = array_filter([$appHost, $reqHost, 'indiataekwondo.com', 'www.indiataekwondo.com', 'staging.indiataekwondo.com', '127.0.0.1', 'localhost']);
            if (!$srcHost || !in_array(strtolower($srcHost), array_map('strtolower', $allowed), true)) {
                return null;
            }
            $path = parse_url($src, PHP_URL_PATH);
            return $path ? ltrim(rawurldecode($path), '/') : null;
        }

        $clean = strtok($src, '?');
        return $clean ? ltrim(rawurldecode($clean), '/') : null;
    }

    protected static function ensureWebp(string $fullPath, string $relativePath, string $ext): ?string
    {
        if (!function_exists('imagewebp')) {
            return null;
        }

        $webpDir = public_path('storage/webp');
        if (!is_dir($webpDir) && !@mkdir($webpDir, 0775, true)) {
            return null;
        }
        if (!is_writable($webpDir)) {
            return null;
        }

        $baseName = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($relativePath, PATHINFO_FILENAME));
        $baseName = trim((string) $baseName, '-') ?: 'img';
        $hash = substr(md5($relativePath), 0, 10);
        $webpRel = '/storage/webp/' . substr($baseName, 0, 40) . '-' . $hash . '.webp';
        $webpFull = public_path(ltrim($webpRel, '/'));

        $srcMtime = @filemtime($fullPath) ?: 0;
        if (is_file($webpFull) && (@filemtime($webpFull) ?: 0) >= $srcMtime && filesize($webpFull) > 0) {
            return url($webpRel);
        }

        try {
            $img = null;
            if ($ext === 'png' && function_exists('imagecreatefrompng')) {
                $img = @imagecreatefrompng($fullPath);
                if ($img) {
                    imagepalettetotruecolor($img);
                    imagealphablending($img, true);
                    imagesavealpha($img, true);
                }
            } elseif (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('imagecreatefromjpeg')) {
                $img = @imagecreatefromjpeg($fullPath);
            }

            if (!$img) {
                return null;
            }

            $ok = @imagewebp($img, $webpFull, 82);
            imagedestroy($img);

            if ($ok && is_file($webpFull) && filesize($webpFull) > 0) {
                return url($webpRel);
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }
}
