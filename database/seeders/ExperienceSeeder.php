<?php

namespace Database\Seeders;

use App\Enums\ImagePurpose;
use App\Http\Requests\StoreExperienceRequest;
use App\Models\Experience;
use App\Models\User;
use App\Services\ExperienceImageService;
use App\Services\ExperienceService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Six invented experiences, one per layout, for the owner's account, with random photos from
 * picsum.photos. Run it only by name:
 *
 *     php artisan db:seed --class=ExperienceSeeder
 *
 * (Plain `db:seed` runs DatabaseSeeder, which creates a test user.) It goes through the same
 * validation and services as the app. It deletes nothing and runs once: the ids it creates are
 * written to `seeded-experiences.json` on the private disk, so they can be found again.
 */
class ExperienceSeeder extends Seeder
{
    private const RECORD = 'seeded-experiences.json';

    public function run(ExperienceService $experiences, ExperienceImageService $images): void
    {
        $disk = Storage::disk('local');
        $entries = json_decode(
            file_get_contents(__DIR__.'/data/experiences.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        if (User::count() !== 1) {
            throw new RuntimeException('This seeder needs exactly one user, to know whose entries these are.');
        }

        if ($disk->exists(self::RECORD)) {
            throw new RuntimeException('Already seeded; see '.$disk->path(self::RECORD));
        }

        $user = User::sole();

        if ($user->experiences()->count() + count($entries) > Experience::MAX_PER_USER) {
            throw new RuntimeException('Not enough room: at most '.Experience::MAX_PER_USER.' experiences.');
        }

        // Better to stop before creating anything than to make six entries with no pictures.
        Http::timeout(30)->get('https://picsum.photos/16')->throw();

        $created = [];

        foreach ($entries as $entry) {
            $pictures = $entry['pictures'];
            unset($entry['pictures']);

            $experience = $experiences->create($user, $this->validated($entry));
            $created[] = $experience->id;
            // Written after each one, so a run that stops half way still leaves a record.
            $disk->put(self::RECORD, json_encode($created));

            foreach ($pictures as $picture) {
                try {
                    $this->addPicture($images, $experience, $picture);
                } catch (Throwable $failure) {
                    $this->command?->warn("No picture \"{$picture['name']}\": {$failure->getMessage()}");
                }
            }

            $this->command?->info("#{$experience->id} {$experience->title}");
        }
    }

    /**
     * The same checks as a save from the form, giving values named like the columns.
     *
     * @param  array<string, mixed>  $entry
     * @return array<string, mixed>
     */
    private function validated(array $entry): array
    {
        $request = StoreExperienceRequest::create('/', 'POST', $entry);
        $request->setContainer(app())->setRedirector(app('redirect'));
        $request->validateResolved();

        return $request->columns();
    }

    /**
     * Download a random photo and store it as an upload would be.
     *
     * @param  array{purpose: string, position: int, name: string, width: int, height: int, caption?: string}  $picture
     */
    private function addPicture(ExperienceImageService $images, Experience $experience, array $picture): void
    {
        $response = Http::timeout(30)
            ->retry(2, 1000)
            ->get("https://picsum.photos/{$picture['width']}/{$picture['height']}");
        $response->throw();

        $path = tempnam(sys_get_temp_dir(), 'seed');
        file_put_contents($path, $response->body());

        try {
            $images->save(
                $experience,
                ImagePurpose::from($picture['purpose']),
                $picture['position'],
                // The photo is a JPEG; the name keeps no other ending.
                new UploadedFile($path, pathinfo($picture['name'], PATHINFO_FILENAME).'.jpg', 'image/jpeg', null, true),
                $picture['caption'] ?? null,
            );
        } finally {
            @unlink($path); // our own temporary download
        }
    }
}
