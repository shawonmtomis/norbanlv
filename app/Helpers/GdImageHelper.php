<?php

namespace App\Helpers;

class GdImageHelper
{
    /**
     * Resize image keeping aspect ratio
     *
     * @param string $sourcePath      Full path of uploaded file
     * @param string $destinationPath Full output path
     * @param int    $maxWidth
     * @param int    $maxHeight
     * @param int    $quality         JPEG/WebP quality (0–100)
     *
     * @throws \Exception
     */
    public static function resize(
        string $sourcePath,
        string $destinationPath,
        int $maxWidth = 512,
        int $maxHeight = 512,
        int $quality = 85
    ): void {
        [$width, $height, $type] = getimagesize($sourcePath);

        $ratio = min($maxWidth / $width, $maxHeight / $height, 1);

        $newWidth  = (int) ($width * $ratio);
        $newHeight = (int) ($height * $ratio);

        $canvas = imagecreatetruecolor($newWidth, $newHeight);

        switch ($type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($sourcePath);
                break;

            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($sourcePath);
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                break;

            case IMAGETYPE_WEBP:
                $source = imagecreatefromwebp($sourcePath);
                break;

            default:
                throw new \Exception('Unsupported image type');
        }

        imagecopyresampled(
            $canvas,
            $source,
            0, 0, 0, 0,
            $newWidth,
            $newHeight,
            $width,
            $height
        );

        if (!is_dir(dirname($destinationPath))) {
            mkdir(dirname($destinationPath), 0755, true);
        }

        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($canvas, $destinationPath, $quality);
                break;

            case IMAGETYPE_PNG:
                imagepng($canvas, $destinationPath);
                break;

            case IMAGETYPE_WEBP:
                imagewebp($canvas, $destinationPath, $quality);
                break;
        }

        imagedestroy($source);
        imagedestroy($canvas);
    }

    /**
     * Crop square avatar (center)
     */
    public static function cropSquare(
        string $sourcePath,
        string $destinationPath,
        int $size = 512,
        int $quality = 85
    ): void {
        [$width, $height, $type] = getimagesize($sourcePath);

        $min = min($width, $height);
        $srcX = (int)(($width - $min) / 2);
        $srcY = (int)(($height - $min) / 2);

        $canvas = imagecreatetruecolor($size, $size);

        switch ($type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($sourcePath);
                break;

            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($sourcePath);
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                break;

            case IMAGETYPE_WEBP:
                $source = imagecreatefromwebp($sourcePath);
                break;

            default:
                throw new \Exception('Unsupported image type');
        }

        imagecopyresampled(
            $canvas,
            $source,
            0, 0,
            $srcX, $srcY,
            $size, $size,
            $min, $min
        );

        if (!is_dir(dirname($destinationPath))) {
            mkdir(dirname($destinationPath), 0755, true);
        }

        imagejpeg($canvas, $destinationPath, $quality);

        imagedestroy($source);
        imagedestroy($canvas);
    }
}
