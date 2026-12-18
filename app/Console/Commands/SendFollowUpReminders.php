<?php

namespace App\Console\Commands;

use App\Models\DailyTask;
use App\Models\Lead;
use App\Notifications\FollowUpDue;
use Illuminate\Console\Command;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Sends "Today is your follow-up with …" for every follow-up that is due. Safe to run as often as
 * wanted: a follow-up that already has its notification is skipped.
 */
class SendFollowUpReminders extends Command
{
    protected $signature = 'followups:remind';

    protected $description = 'Notify the owners of leads whose follow-up is due today or overdue';

    public function handle(): int
    {
        $sent = 0;

        Lead::with('user')
            ->whereNotNull('follow_up_on')
            ->whereDate('follow_up_on', '<=', DailyTask::today())
            ->each(function (Lead $lead) use (&$sent) {
                $already = DatabaseNotification::query()
                    ->where('type', FollowUpDue::class)
                    ->where('data->lead_id', $lead->id)
                    ->where('data->date', $lead->follow_up_on->toDateString())
                    ->exists();

                if (! $already) {
                    $lead->user->notify(new FollowUpDue($lead));
                    $sent++;
                }
            });

        $this->info("Sent {$sent} reminder(s).");

        return self::SUCCESS;
    }
}
