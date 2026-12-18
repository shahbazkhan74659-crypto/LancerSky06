<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Project;
use App\Models\Work;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/**
 * "Someone commented on your work, post or project", kept in the `notifications` table and shown
 * under the header bell. One row per comment or reply; the list groups them by the thing.
 */
class CommentAdded extends Notification
{
    public function __construct(private Work|Post|Project $thing, private Comment $comment) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * What goes into the `data` column. The title and the start of the text are as they were
     * when the comment was made.
     *
     * @return array{comment_id: int, thing_type: string, thing_id: int, title: string, body: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'comment_id' => $this->comment->id,
            'thing_type' => $this->thing->getMorphClass(),
            'thing_id' => $this->thing->id,
            'title' => $this->thing->title,
            'body' => Str::limit($this->comment->body, 80),
        ];
    }
}
