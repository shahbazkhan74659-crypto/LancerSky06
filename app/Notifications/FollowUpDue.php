<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Notifications\Notification;

/**
 * "Today is your follow-up with …", kept in the `notifications` table. One per lead and follow-up
 * date: the `lead_id` and `date` pair is how the reminder command knows it was already sent.
 */
class FollowUpDue extends Notification
{
    public function __construct(private Lead $lead) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array{lead_id: int, name: string, date: string, note: string|null} */
    public function toArray(object $notifiable): array
    {
        return [
            'lead_id' => $this->lead->id,
            'name' => $this->lead->name,
            'date' => $this->lead->follow_up_on->toDateString(),
            'note' => $this->lead->follow_up_note,
        ];
    }
}
