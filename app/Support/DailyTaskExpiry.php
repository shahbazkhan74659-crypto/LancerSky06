<?php

namespace App\Support;

use App\Models\DailyTask;
use App\Models\User;
use App\Notifications\DailyTasksExpired;
use Illuminate\Support\Facades\DB;

/**
 * The one rule for expiry: a user's tasks from before today (in India) are deleted, counted and
 * reported with a notification. Used by the scheduled `tasks:expire` command and by the task list
 * itself, whichever comes first.
 */
class DailyTaskExpiry
{
    /**
     * The rows are locked while they are counted, so two runs at once do not both report them.
     *
     * @return array{done: int, notDone: int}|null  null when nothing expired
     */
    public static function run(User $user): ?array
    {
        return DB::transaction(function () use ($user) {
            $old = $user->dailyTasks()
                ->whereDate('task_date', '<', DailyTask::today())
                ->lockForUpdate()
                ->get();

            if ($old->isEmpty()) {
                return null;
            }

            DailyTask::query()->whereKey($old->modelKeys())->delete();

            $done = $old->where('is_done', true)->count();
            $notDone = $old->count() - $done;

            $user->notify(new DailyTasksExpired($done, $notDone));

            return ['done' => $done, 'notDone' => $notDone];
        });
    }
}
