<?php

namespace Database\Seeders;

use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use App\Models\User;
use App\Services\ServiceCatalogue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Three invented service propositions (the Services page's old sample data) for the owner's
 * account. Run it only by name:
 *
 *     php artisan db:seed --class=ServiceSeeder
 *
 * (Plain `db:seed` runs DatabaseSeeder, which creates a test user.) It goes through the same
 * validation and handler as the app. It deletes nothing and runs once: the ids it creates are
 * written to `seeded-services.json` on the private disk, so they can be found (and removed)
 * again. The copy counts of the samples are kept, which the app itself never sets directly.
 */
class ServiceSeeder extends Seeder
{
    private const RECORD = 'seeded-services.json';

    public function run(ServiceCatalogue $services): void
    {
        $disk = Storage::disk('local');
        $entries = json_decode(
            file_get_contents(__DIR__.'/data/services.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        if (User::count() !== 1) {
            throw new RuntimeException('This seeder needs exactly one user, to know whose services these are.');
        }

        if ($disk->exists(self::RECORD)) {
            throw new RuntimeException('Already seeded; see '.$disk->path(self::RECORD));
        }

        $user = User::sole();
        $created = [];

        foreach ($entries as $entry) {
            $uses = (int) ($entry['uses'] ?? 0);
            unset($entry['uses']);

            $service = $services->create($user, $this->validated($entry));
            $created[] = $service->id;
            // Written after each one, so a run that stops half way still leaves a record.
            $disk->put(self::RECORD, json_encode($created));

            // `uses` is not fillable, so the sample's count is set on its own.
            Service::whereKey($service->id)->update(['uses' => $uses]);

            $this->command?->info("#{$service->id} {$service->title}");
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
        $request = StoreServiceRequest::create('/', 'POST', $entry);
        $request->setContainer(app())->setRedirector(app('redirect'));
        $request->validateResolved();

        return $request->columns();
    }
}
