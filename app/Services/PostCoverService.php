<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Keeps blog post covers and project screenshots, together under `covers/{user}/`. As with profile photos, an image is never stored as uploaded:
 * ImageRedrawer makes a new JPEG. Files live on the private `local` disk, never on a public link.
 */
class PostCoverService
{
    public const MAX_SIDE = 1600;

    private const DISK = 'local';

    public function __construct(private readonly ImageRedrawer $redrawer) {}

    /**
     * Redraw and store the cover; returns its path on the disk.
     *
     * @throws RuntimeException when the file is not a JPEG or PNG that can be read
     */
    public function store(UploadedFile $file, int $userId): string
    {
        $jpeg = $this->redrawer->toJpeg($file, self::MAX_SIDE);
        $name = 'covers/'.$userId.'/'.Str::random(40).'.jpg';

        Storage::disk(self::DISK)->put($name, $jpeg);

        return $name;
    }

    /** Delete a stored cover. A missing path or file is not an error. */
    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
