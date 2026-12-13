<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Keeps the files of Library works. Unlike photos and blog covers, a work is stored exactly as
 * uploaded (owner's choice), so a PNG logo keeps its transparency and nothing loses quality.
 * Hidden data such as camera details stays in the file. Files live on the private `local` disk,
 * never on a public link.
 */
class WorkFileService
{
    private const DISK = 'local';

    /**
     * Store the file under a random name; returns its path on the disk. The extension comes
     * from the content, not from the uploaded name.
     *
     * @throws RuntimeException when the file cannot be written
     */
    public function store(UploadedFile $file, int $userId): string
    {
        $name = Str::random(40).'.'.$file->extension();
        $path = Storage::disk(self::DISK)->putFileAs('works/'.$userId, $file, $name);

        if ($path === false) {
            throw new RuntimeException('The work\'s file could not be stored.');
        }

        return $path;
    }

    /** Delete a stored file. A missing path or file is not an error. */
    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
