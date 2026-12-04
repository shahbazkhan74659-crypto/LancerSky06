<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;

/**
 * Turns an uploaded picture into a new JPEG. The upload is never kept as it came: it is
 * decoded and redrawn with GD (EXIF orientation applied, transparency flattened on white,
 * scaled down if needed), so metadata and anything appended to the file are dropped.
 * Profile photos and experience pictures both use it.
 */
class ImageRedrawer
{
    /** Largest source picture accepted, in pixels per side (decoding needs memory). */
    public const MAX_SOURCE_SIDE = 4096;

    /**
     * @return string the JPEG bytes, at most `$maxSide` pixels on the longest side
     *
     * @throws RuntimeException when the file is not a JPEG or PNG that can be read
     */
    public function toJpeg(UploadedFile $file, int $maxSide): string
    {
        $path = $file->getRealPath();
        $info = $path === false ? false : @getimagesize($path);

        if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
            throw new RuntimeException('Not a JPEG or PNG image.');
        }

        if ($info[0] > self::MAX_SOURCE_SIDE || $info[1] > self::MAX_SOURCE_SIDE) {
            throw new RuntimeException('The image is too large.');
        }

        @ini_set('memory_limit', '256M');

        $source = $info[2] === IMAGETYPE_PNG ? @imagecreatefrompng($path) : @imagecreatefromjpeg($path);

        if ($source === false) {
            throw new RuntimeException('The image could not be decoded.');
        }

        if ($info[2] === IMAGETYPE_JPEG) {
            $source = $this->applyOrientation($source, $path);
        }

        return $this->flattenToJpeg($source, $maxSide);
    }

    /** Turn the picture upright as its EXIF orientation says. */
    private function applyOrientation(\GdImage $image, string $path): \GdImage
    {
        $orientation = function_exists('exif_read_data') ? (@exif_read_data($path)['Orientation'] ?? 1) : 1;

        // GD rotates counter-clockwise, so a clockwise turn is a negative angle.
        $steps = match ($orientation) {
            2 => [IMG_FLIP_HORIZONTAL, 0],
            3 => [null, 180],
            4 => [IMG_FLIP_VERTICAL, 0],
            5 => [IMG_FLIP_HORIZONTAL, 90],
            6 => [null, -90],
            7 => [IMG_FLIP_HORIZONTAL, -90],
            8 => [null, 90],
            default => [null, 0],
        };

        [$flip, $angle] = $steps;

        if ($flip !== null) {
            imageflip($image, $flip);
        }

        if ($angle !== 0) {
            $image = imagerotate($image, $angle, 0) ?: $image;
        }

        return $image;
    }

    /** Scale down if needed, put the picture on white and return JPEG bytes. */
    private function flattenToJpeg(\GdImage $image, int $maxSide): string
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, $maxSide / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        imagejpeg($canvas, null, 85);

        return (string) ob_get_clean();
    }
}
