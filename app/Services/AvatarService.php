<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Keeps profile photos. A photo is never stored as uploaded: it is decoded and redrawn with
 * GD (EXIF orientation applied, transparency flattened on white, at most 1024 px on the
 * longest side) and written as a new JPEG, so metadata and anything appended to the file
 * are dropped. Files live on the private `local` disk, never on a public link.
 */
class AvatarService
{
    public const MAX_SIDE = 1024;

    /** Largest source picture accepted, in pixels per side (decoding needs memory). */
    public const MAX_SOURCE_SIDE = 4096;

    private const DISK = 'local';

    /**
     * Redraw and store the photo; returns its path on the disk.
     *
     * @throws RuntimeException when the file is not a JPEG or PNG that can be read
     */
    public function store(UploadedFile $file, int $userId): string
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

        $jpeg = $this->flattenToJpeg($source);
        $name = 'avatars/'.$userId.'/'.Str::random(40).'.jpg';

        Storage::disk(self::DISK)->put($name, $jpeg);

        return $name;
    }

    /** Delete a stored photo. A missing path or file is not an error. */
    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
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
    private function flattenToJpeg(\GdImage $image): string
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, self::MAX_SIDE / max($width, $height));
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
