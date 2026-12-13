<?php

namespace Database\Seeders;

use App\Http\Requests\StoreWorkRequest;
use App\Models\User;
use App\Services\WorkFileService;
use GdImage;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Twenty invented Library works for the owner's account: ten logos drawn here and ten
 * thumbnails that are random photos from picsum.photos (no videos: none can be made without a
 * video tool). Run it only by name:
 *
 *     php artisan db:seed --class=WorkSeeder
 *
 * It uses the same checks and file storage as the app. It deletes nothing and runs once: the
 * ids it creates are written to `seeded-works.json` on the private disk.
 */
class WorkSeeder extends Seeder
{
    private const RECORD = 'seeded-works.json';

    // [name, tagline, category, mark, colour]
    private const LOGOS = [
        ['Mango Leaf', 'A leaf for a kitchen that cooks fresh', 'client', 'circle', [239, 197, 43]],
        ['Kestrel Freight', 'Two wings in forward motion', 'client', 'wings', [92, 200, 255]],
        ['Tidepool Press', 'A press mark with a little tide in it', 'personal', 'waves', [46, 160, 200]],
        ['Lantern House', 'A light left on for late guests', 'client', 'diamond', [240, 160, 50]],
        ['Copper Kettle', 'Warm pours, plain words', 'client', 'ring', [214, 120, 80]],
        ['Harborline', 'Find your boat at a glance', 'client', 'bars', [80, 180, 230]],
        ['Green Orchard', 'Rows, fruit and morning light', 'client', 'triangle', [79, 211, 156]],
        ['Northbound', 'A studio that keeps heading up', 'personal', 'arrow', [160, 140, 255]],
        ['River View', 'Stay where the water is near', 'client', 'peaks', [80, 190, 170]],
        ['Night Market', 'Stalls, lamps and a long evening', 'personal', 'grid', [230, 90, 160]],
    ];

    // [title, tagline, category]
    private const THUMBNAILS = [
        ['Ten ideas in ten minutes', 'One idea a minute, no filler', 'client'],
        ['Colour grading breakdown', 'Four grades of the same frame', 'personal'],
        ['A walk through the orchard', 'Walk the rows before the harvest', 'client'],
        ['My desk setup', 'Small desk, everything within reach', 'personal'],
        ['Homestay morning tour', 'A calm riverside start', 'client'],
        ['Five logo mistakes', 'And how to fix each one', 'personal'],
        ['Menu photo day', 'Plates, steam and good light', 'client'],
        ['Weekend city shoot', 'Streets before the crowd', 'personal'],
        ['Launch week recap', 'Seven days in one frame', 'client'],
        ['Editing at speed', 'Cuts that keep the pace', 'personal'],
    ];

    public function run(WorkFileService $files): void
    {
        $disk = Storage::disk('local');

        if (User::count() !== 1) {
            throw new RuntimeException('This seeder needs exactly one user, to know whose works these are.');
        }

        if ($disk->exists(self::RECORD)) {
            throw new RuntimeException('Already seeded; see '.$disk->path(self::RECORD));
        }

        $user = User::sole();

        // Get every picture first, so a failed download creates nothing.
        $entries = [];
        foreach (self::LOGOS as [$name, $tagline, $scope, $mark, $colour]) {
            $entries[] = ['logo', $name.' logo', $tagline, $scope, $this->logo($name, $mark, $colour), 'png'];
        }
        foreach (self::THUMBNAILS as $index => [$title, $tagline, $scope]) {
            $photo = Http::timeout(60)->get('https://picsum.photos/seed/lancersky-work-'.$index.'/1280/720')->throw()->body();
            $entries[] = ['thumbnail', $title, $tagline, $scope, $photo, 'jpg'];
        }

        // Mixed, so logos and thumbnails alternate by date.
        $order = [0, 10, 1, 11, 2, 12, 3, 13, 4, 14, 5, 15, 6, 16, 7, 17, 8, 18, 9, 19];
        $created = [];

        foreach ($order as $age => $at) {
            [$type, $title, $tagline, $scope, $bytes, $extension] = $entries[$at];

            $temporary = tempnam(sys_get_temp_dir(), 'work');
            file_put_contents($temporary, $bytes);
            $fileName = str($title)->slug().'.'.$extension;
            $upload = new UploadedFile($temporary, $fileName, null, null, true);

            $request = StoreWorkRequest::create('/', 'POST', compact('scope', 'type', 'title', 'tagline'), [], ['file' => $upload]);
            $request->setContainer(app())->setRedirector(app('redirect'));
            $request->validateResolved();

            $work = $user->works()->make($request->columns());
            $work->file_path = $files->store($upload, $user->id);
            $work->file_name = $fileName;
            $work->file_size = strlen($bytes);
            // Spread over the past months, newest first.
            $work->created_at = now()->subDays($age * 9);
            $work->save();
            @unlink($temporary);

            $created[] = $work->id;
            // Written after each one, so a run that stops half way still leaves a record.
            $disk->put(self::RECORD, json_encode($created));
            $this->command?->info("#{$work->id} {$work->title}");
        }

        // Three featured, so the Featured row shows: two thumbnails and a logo.
        foreach ([1, 0, 3] as $place => $index) {
            $work = $user->works()->findOrFail($created[$index]);
            $work->featured_position = $user->works()->whereNotNull('featured_position')->count() + 1;
            if ($work->featured_position <= 3) {
                $work->save();
            }
        }
    }

    /**
     * A simple logo on a transparent background: a shape above the name.
     *
     * @param  array{int, int, int}  $rgb
     */
    private function logo(string $name, string $mark, array $rgb): string
    {
        $image = imagecreatetruecolor(1200, 750);
        imagealphablending($image, false);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
        imagesavealpha($image, true);
        imagealphablending($image, true);

        $colour = imagecolorallocate($image, ...$rgb);
        $grey = imagecolorallocate($image, 139, 150, 162);
        $this->mark($image, $mark, $colour, $grey);
        $this->name($image, strtoupper($name), $colour);

        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    /** The shape, centred around (600, 270). */
    private function mark(GdImage $image, string $mark, int $colour, int $grey): void
    {
        $polygon = fn (array $points, int $fill) => imagefilledpolygon($image, $points, $fill);

        match ($mark) {
            'circle' => [imagefilledellipse($image, 600, 270, 300, 300, $colour), imagefilledellipse($image, 660, 220, 110, 110, $grey)],
            'wings' => [$polygon([380, 400, 560, 140, 660, 140, 480, 400], $colour), $polygon([600, 400, 730, 210, 820, 210, 690, 400], $grey)],
            'waves' => array_map(fn (int $y) => imagefilledrectangle($image, 420 + ($y % 80), $y, 780 - (80 - $y % 80), $y + 44, $y === 240 ? $grey : $colour), [140, 240, 340]),
            'diamond' => [$polygon([600, 100, 760, 270, 600, 440, 440, 270], $colour), imagefilledrectangle($image, 570, 200, 630, 340, $grey)],
            'ring' => [imagesetthickness($image, 1), imagefilledellipse($image, 600, 270, 320, 320, $colour), $this->hole($image, 600, 270, 190)],
            'bars' => array_map(fn (int $x) => imagefilledrectangle($image, $x, 120 + abs($x - 570), $x + 60, 420, $x === 570 ? $grey : $colour), [430, 500, 570, 640, 710]),
            'triangle' => [$polygon([600, 100, 790, 420, 410, 420], $colour), $polygon([600, 250, 690, 420, 510, 420], $grey)],
            'arrow' => [$polygon([600, 100, 780, 290, 660, 290, 660, 430, 540, 430, 540, 290, 420, 290], $colour)],
            'peaks' => [$polygon([360, 420, 540, 150, 720, 420], $colour), $polygon([560, 420, 700, 220, 840, 420], $grey)],
            default => array_map(fn (int $i) => imagefilledrectangle($image, 450 + ($i % 3) * 110, 110 + intdiv($i, 3) * 110, 540 + ($i % 3) * 110, 200 + intdiv($i, 3) * 110, $i % 2 ? $grey : $colour), range(0, 8)),
        };
    }

    /** Cut a transparent circle. */
    private function hole(GdImage $image, int $x, int $y, int $size): bool
    {
        imagealphablending($image, false);
        imagefilledellipse($image, $x, $y, $size, $size, imagecolorallocatealpha($image, 0, 0, 0, 127));

        return imagealphablending($image, true);
    }

    private function name(GdImage $image, string $name, int $colour): void
    {
        $font = 'C:/Windows/Fonts/bahnschrift.ttf';

        if (! is_file($font)) {
            return; // the mark alone, on a computer without this font
        }

        $box = imagettfbbox(64, 0, $font, $name);
        imagettftext($image, 64, 0, (int) (600 - ($box[2] - $box[0]) / 2), 600, $colour, $font, $name);
    }
}
