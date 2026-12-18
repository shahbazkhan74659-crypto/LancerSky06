<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** "Yesterday's tasks have expired", with how many were done. One per expiry run that deleted tasks. */
class DailyTasksExpired extends Notification
{
    public function __construct(private int $done, private int $notDone) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array{done: int, not_done: int} */
    public function toArray(object $notifiable): array
    {
        return ['done' => $this->done, 'not_done' => $this->notDone];
    }
}
