<?php

namespace App\Notifications;

use App\Models\Like;
use App\Models\Post;
use App\Models\Project;
use App\Models\Work;
use Illuminate\Notifications\Notification;

/**
 * "Someone liked your work, post or project", kept in the `notifications` table and shown under
 * the header bell. One row per like; the list groups them by the thing liked.
 */
class ThingLiked extends Notification
{
    public function __construct(private Work|Post|Project $thing, private Like $like) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * What goes into the `data` column. The title is as it was when the like was made.
     *
     * @return array{like_id: int, thing_type: string, thing_id: int, title: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'like_id' => $this->like->id,
            'thing_type' => $this->thing->getMorphClass(),
            'thing_id' => $this->thing->id,
            'title' => $this->thing->title,
        ];
    }
}
