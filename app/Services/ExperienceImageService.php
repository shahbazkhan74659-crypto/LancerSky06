<?php

namespace App\Services;

use App\Enums\ImagePurpose;
use App\Models\Experience;
use App\Models\ExperienceImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * The pictures of experiences. Each is redrawn as a JPEG and kept on the private disk under
 * `experiences/{user}/{experience}/`; the table row only describes it. A file is deleted
 * only after the database no longer points at it.
 */
class ExperienceImageService
{
    /** Longest side kept, in pixels: enough to read a certificate. */
    public const MAX_SIDE = 2048;

    private const DISK = 'local';

    public function __construct(private readonly ImageRedrawer $redrawer) {}

    /**
     * Fill one slot of an experience: add the picture, replace it, or (without a file) change
     * only the caption of the one there.
     *
     * @throws RuntimeException when the file is not a JPEG or PNG that can be read
     */
    public function save(
        Experience $experience,
        ImagePurpose $purpose,
        int $position,
        ?UploadedFile $file,
        ?string $caption,
    ): ExperienceImage {
        $path = null;

        if ($file !== null) {
            $jpeg = $this->redrawer->toJpeg($file, self::MAX_SIDE);
            $path = $this->directory($experience).'/'.Str::random(40).'.jpg';
            Storage::disk(self::DISK)->put($path, $jpeg);
        }

        $oldPath = null;

        try {
            $image = DB::transaction(function () use ($experience, $purpose, $position, $file, $caption, $path, &$jpeg, &$oldPath) {
                // Two uploads to the same experience wait for each other.
                Experience::whereKey($experience->id)->lockForUpdate()->first();

                $image = $experience->images()
                    ->where('purpose', $purpose)->where('position', $position)->first()
                    ?? $experience->images()->make(['purpose' => $purpose, 'position' => $position]);

                $image->caption = $caption;

                if ($path !== null) {
                    $oldPath = $image->path;
                    $image->forceFill([
                        'path' => $path,
                        'original_name' => Str::limit($file->getClientOriginalName(), 250, ''),
                        'size' => strlen($jpeg), // of the stored file, not of the upload
                    ]);
                }

                $image->save();

                return $image;
            });
        } catch (Throwable $failure) {
            $this->deleteFile($path); // the new file would be left unused

            throw $failure;
        }

        $this->deleteFile($oldPath);

        return $image;
    }

    public function delete(ExperienceImage $image): void
    {
        $image->delete();
        $this->deleteFile($image->path);
    }

    /** All the files of an experience, once its rows are gone. */
    public function deleteFiles(Experience $experience): void
    {
        Storage::disk(self::DISK)->deleteDirectory($this->directory($experience));
    }

    private function directory(Experience $experience): string
    {
        return "experiences/{$experience->user_id}/{$experience->id}";
    }

    private function deleteFile(?string $path): void
    {
        if ($path !== null) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
