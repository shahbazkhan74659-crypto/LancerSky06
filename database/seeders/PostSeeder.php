<?php

namespace Database\Seeders;

use App\Http\Requests\StorePostRequest;
use App\Models\User;
use App\Services\PostCoverService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Nine invented blog posts (the Blog's old sample data) for the owner's account, seven with a
 * cover. Run it only by name:
 *
 *     php artisan db:seed --class=PostSeeder
 *
 * (Plain `db:seed` runs DatabaseSeeder, which creates a test user.) Post dates are counted
 * back from the day it runs. It goes through the same validation and cover handling as the
 * app. It deletes nothing and runs once: the ids it creates are written to `seeded-posts.json`
 * on the private disk, so they can be found (and removed) again.
 */
class PostSeeder extends Seeder
{
    private const RECORD = 'seeded-posts.json';

    public function run(PostCoverService $covers): void
    {
        $disk = Storage::disk('local');
        $entries = json_decode(
            file_get_contents(__DIR__.'/data/posts.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        if (User::count() !== 1) {
            throw new RuntimeException('This seeder needs exactly one user, to know whose posts these are.');
        }

        if ($disk->exists(self::RECORD)) {
            throw new RuntimeException('Already seeded; see '.$disk->path(self::RECORD));
        }

        $user = User::sole();
        $created = [];

        foreach ($entries as $entry) {
            $cover = $entry['cover'];
            $entry['date'] = now('Asia/Kolkata')->subDays($entry['daysAgo'])->toDateString();
            unset($entry['cover'], $entry['daysAgo']);

            $post = $user->posts()->make($this->validated($entry));

            if ($cover !== null) {
                $file = new UploadedFile(__DIR__."/data/covers/{$cover}.png", "{$cover}.png", 'image/png', null, true);
                $post->cover_path = $covers->store($file, $user->id);
            }

            $post->save();
            $created[] = $post->id;
            // Written after each one, so a run that stops half way still leaves a record.
            $disk->put(self::RECORD, json_encode($created));

            $this->command?->info("#{$post->id} {$post->title}");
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
        $request = StorePostRequest::create('/', 'POST', $entry);
        $request->setContainer(app())->setRedirector(app('redirect'));
        $request->validateResolved();

        return $request->columns();
    }
}
