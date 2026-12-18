<?php

namespace App\Console\Commands;

use App\Models\DailyTask;
use App\Models\User;
use App\Support\DailyTaskExpiry;
use Illuminate\Console\Command;

/** Deletes every user's tasks from before today and tells them, without waiting for them to open the app. */
class ExpireDailyTasks extends Command
{
    protected $signature = 'tasks:expire';

    protected $description = 'Delete the daily tasks of past days and notify their owners';

    public function handle(): int
    {
        $count = 0;

        // Only users who still have an old task are looked at.
        User::whereHas('dailyTasks', fn ($tasks) => $tasks->whereDate('task_date', '<', DailyTask::today()))
            ->each(function (User $user) use (&$count) {
                if (DailyTaskExpiry::run($user) !== null) {
                    $count++;
                }
            });

        $this->info("Expired the tasks of {$count} user(s).");

        return self::SUCCESS;
    }
}
