<?php

namespace Database\Seeders;

use App\Http\Requests\StoreProjectRequest;
use App\Models\User;
use App\Services\PostCoverService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Ten invented projects (the Projects pages' old sample data) for the owner's account, nine with
 * a drawn screenshot and one featured. Run it only by name:
 *
 *     php artisan db:seed --class=ProjectSeeder
 *
 * (Plain `db:seed` runs DatabaseSeeder, which creates a test user.) It goes through the same
 * validation and screenshot handling as the app. It deletes nothing and runs once: the ids it
 * creates are written to `seeded-projects.json` on the private disk, so they can be found (and
 * removed) again. No likes or comments are created.
 */
class ProjectSeeder extends Seeder
{
    private const RECORD = 'seeded-projects.json';

    public function run(PostCoverService $covers): void
    {
        $disk = Storage::disk('local');
        $entries = json_decode(
            file_get_contents(__DIR__.'/data/projects.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        if (User::count() !== 1) {
            throw new RuntimeException('This seeder needs exactly one user, to know whose projects these are.');
        }

        if ($disk->exists(self::RECORD)) {
            throw new RuntimeException('Already seeded; see '.$disk->path(self::RECORD));
        }

        $user = User::sole();
        $created = [];

        foreach ($entries as $entry) {
            $colour = $entry['colour'];
            $featured = $entry['featured'];
            unset($entry['colour'], $entry['featured']);

            $project = $user->projects()->make($this->validated($entry));

            if ($colour !== null) {
                $project->cover_path = $covers->store($this->screenshot($colour), $user->id);
            }

            $project->is_featured = $featured ? true : null;
            $project->save();
            $created[] = $project->id;
            // Written after each one, so a run that stops half way still leaves a record.
            $disk->put(self::RECORD, json_encode($created));

            $this->command?->info("#{$project->id} {$project->title}");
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
        $request = StoreProjectRequest::create('/', 'POST', $entry);
        $request->setContainer(app())->setRedirector(app('redirect'));
        $request->validateResolved();

        return $request->columns();
    }

    /** A drawn web page in one colour: a browser bar, a headline and three blocks. */
    private function screenshot(string $hex): UploadedFile
    {
        $image = imagecreatetruecolor(640, 360);
        $rgb = sscanf($hex, '#%02x%02x%02x');
        $paper = [246, 244, 238];

        $fill = fn (int $x1, int $y1, int $x2, int $y2, array $colour) => imagefilledrectangle(
            $image, $x1, $y1, $x2 - 1, $y2 - 1, imagecolorallocate($image, ...$colour),
        );
        // The colour at 28% over the paper, for the three blocks.
        $pale = array_map(fn ($c, $p) => (int) round($c * 0.28 + $p * 0.72), $rgb, $paper);

        $fill(0, 0, 640, 360, $paper);
        $fill(0, 0, 640, 34, [11, 22, 34]);
        foreach ([14, 32, 50] as $x) {
            $fill($x, 12, $x + 10, 22, [133, 139, 145]);
        }
        $fill(32, 60, 608, 190, $rgb);
        $fill(58, 92, 328, 112, [255, 255, 255]);
        $fill(58, 124, 248, 134, [230, 230, 230]);
        $fill(58, 148, 150, 170, [255, 255, 255]);
        foreach ([32, 231, 430] as $x) {
            $fill($x, 212, $x + 178, 328, $pale);
        }

        $path = tempnam(sys_get_temp_dir(), 'proj');
        imagepng($image, $path);

        return new UploadedFile($path, 'screenshot.png', 'image/png', null, true);
    }
}
