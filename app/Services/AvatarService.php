<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Keeps profile photos. A photo is never stored as uploaded: ImageRedrawer makes a new JPEG
 * of at most 1024 px. Files live on the private `local` disk, never on a public link.
 */
class AvatarService
{
    public const MAX_SIDE = 1024;

    public const MAX_SOURCE_SIDE = ImageRedrawer::MAX_SOURCE_SIDE;

    private const DISK = 'local';

    public function __construct(private readonly ImageRedrawer $redrawer) {}

    /**
     * Redraw and store the photo; returns its path on the disk.
     *
     * @throws RuntimeException when the file is not a JPEG or PNG that can be read
     */
    public function store(UploadedFile $file, int $userId): string
    {
        $jpeg = $this->redrawer->toJpeg($file, self::MAX_SIDE);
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
}
