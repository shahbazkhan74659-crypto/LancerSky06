<?php

namespace Database\Seeders;

use App\Http\Requests\StoreLeadRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Twelve invented leads for development (the Clients page's old sample data) for the owner's
 * account, with notes and a back-dated timeline. Run it only by name:
 *
 *     php artisan db:seed --class=LeadSeeder
 *
 * (Plain `db:seed` runs DatabaseSeeder, which creates a test user.) Each lead goes through the
 * same validation as the form. Dates are counted from the day it runs. It deletes nothing and
 * runs once: the ids it creates are written to `seeded-leads.json` on the private disk, so
 * they can be found (and removed) again.
 */
class LeadSeeder extends Seeder
{
    private const RECORD = 'seeded-leads.json';

    private const STATUS_LABELS = [
        'contacted' => 'Contacted',
        'replied' => 'Replied',
        'talks' => 'In Talks',
        'won' => 'Won',
        'lost' => 'Lost',
        'not-interested' => 'Not Interested',
    ];

    public function run(): void
    {
        $disk = Storage::disk('local');
        $entries = json_decode(
            file_get_contents(__DIR__.'/data/leads.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        if (User::count() !== 1) {
            throw new RuntimeException('This seeder needs exactly one user, to know whose leads these are.');
        }

        if ($disk->exists(self::RECORD)) {
            throw new RuntimeException('Already seeded; see '.$disk->path(self::RECORD));
        }

        $user = User::sole();

        // All or nothing: if one entry fails, none is kept.
        $created = DB::transaction(fn () => array_map(
            fn (array $entry) => $this->seed($user, $entry),
            $entries,
        ));

        $disk->put(self::RECORD, json_encode($created));
        $this->command?->info(count($created).' leads seeded.');
    }

    /**
     * One lead with its notes and timeline. Returns its id.
     *
     * @param  array<string, mixed>  $entry
     */
    private function seed(User $user, array $entry): int
    {
        $added = Carbon::now()->subDays($entry['daysAgo']);
        // The last change: half way between being added and today.
        $changed = Carbon::now()->subDays(intdiv($entry['daysAgo'], 2));

        $input = $entry['lead'];
        $input['followUp'] = $entry['followUpIn'] === null
            ? null
            : Carbon::today()->addDays($entry['followUpIn'])->format('Y-m-d');

        $lead = $user->leads()->make($this->validated($input));
        // Numbered after any leads already there.
        $lead->number = (int) $user->leads()->reorder()->max('number') + 1;
        $lead->forceFill(['created_at' => $added, 'updated_at' => $changed])->save();

        $log = fn (string $type, string $text, Carbon $at) => $lead->activities()
            ->forceCreate(['type' => $type, 'text' => $text, 'created_at' => $at]);

        $log('created', 'Lead added to your register.', $added);

        if ($lead->status !== 'new') {
            $log('status', 'Marked “'.self::STATUS_LABELS[$lead->status].'”.', $changed);
        }

        if ($lead->follow_up_on !== null) {
            $log('followup', 'Follow-up scheduled.', $changed);
        }

        foreach ($entry['notes'] as $note) {
            $at = Carbon::now()->subDays($note['daysAgo']);
            $lead->notes()->forceCreate([
                'kind' => $note['kind'],
                'body' => $note['body'],
                'created_at' => $at,
                'updated_at' => $at,
            ]);
            $log('note', 'Note added.', $at);
        }

        return $lead->id;
    }

    /**
     * The same checks as a save from the form, giving values named like the columns.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function validated(array $input): array
    {
        $input += ['needs' => [], 'priority' => false];

        $request = StoreLeadRequest::create('/', 'POST', $input);
        $request->setContainer(app())->setRedirector(app('redirect'));
        $request->validateResolved();

        return $request->columns();
    }
}
