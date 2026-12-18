<?php

namespace App\Http\Controllers;

use App\Models\DailyTask;
use App\Notifications\CommentAdded;
use App\Notifications\DailyTasksExpired;
use App\Notifications\FollowUpDue;
use App\Notifications\ThingLiked;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** The signed-in user's notifications, as the header bell shows them. */
class NotificationController extends Controller
{
    // The morph-map names kept in `thing_type`, with the page each thing opens at and its label.
    private const THINGS = [
        'work' => ['path' => 'library', 'label' => 'Work'],
        'post' => ['path' => 'blog', 'label' => 'Post'],
        'project' => ['path' => 'projects', 'label' => 'Project'],
    ];

    /**
     * One entry for each liked or commented thing, follow-up and expiry, newest first, from the
     * latest 100 notifications. `unread` is the number of entries with something new, for the badge.
     *
     * @return array{items: Collection<int, array<string, mixed>>, unread: int}
     */
    public function index(Request $request): array
    {
        $items = $request->user()->notifications()
            ->whereIn('type', [ThingLiked::class, CommentAdded::class, FollowUpDue::class, DailyTasksExpired::class])
            ->limit(100)
            ->get()
            ->groupBy(fn (DatabaseNotification $note) => $this->groupKey($note))
            ->map(fn (Collection $group, string $key) => $this->entry($key, $group))
            ->values();

        return ['items' => $items, 'unread' => $items->where('unread', true)->count()];
    }

    public function markRead(Request $request): Response
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->noContent();
    }

    /** Notifications with the same key become one entry: likes and comments by thing, the rest one each. */
    private function groupKey(DatabaseNotification $note): string
    {
        $data = $note->data;

        return match ($note->type) {
            ThingLiked::class => 'like-'.$data['thing_type'].'-'.$data['thing_id'],
            CommentAdded::class => 'comment-'.$data['thing_type'].'-'.$data['thing_id'],
            FollowUpDue::class => 'followUp-'.$data['lead_id'].'-'.$data['date'],
            default => 'taskExpiry-'.$note->id,
        };
    }

    /**
     * @param  Collection<int, DatabaseNotification>  $group  newest first
     * @return array{id: string, type: string, text: string, unread: bool, name?: string, on?: string, path?: string}
     */
    private function entry(string $key, Collection $group): array
    {
        $new = $group->whereNull('read_at')->count();
        $count = $new ?: $group->count();
        $latest = $group->first();
        $data = $latest->data;
        $type = Str::before($key, '-');
        $many = $count.($new ? ' new ' : ' ');

        // Likes and comments name the thing ("Post: Title") and open its detail page.
        $thing = fn () => self::THINGS[$data['thing_type']];
        $label = fn () => $thing()['label'].': '.$data['title'];

        $entry = match ($type) {
            'like' => [
                'text' => $many.Str::plural('like', $count).' on '.$label(),
                'path' => '/'.$thing()['path'].'/'.$data['thing_id'],
            ],
            'comment' => ($count === 1
                ? ['name' => 'You', 'text' => $data['body'], 'on' => $label()]
                : ['text' => $many.Str::plural('comment', $count).' on '.$label()])
                + ['path' => '/'.$thing()['path'].'/'.$data['thing_id']],
            'followUp' => ['text' => ($data['date'] === DailyTask::today()
                ? 'Today is your follow-up with '.$data['name'].'.'
                : 'Your follow-up with '.$data['name'].' was due on '.Carbon::parse($data['date'])->format('j M').'.').($data['note'] ? ' '.$data['note'] : '')],
            default => ['text' => $data['done'].' done and '.$data['not_done'].' not done: your tasks of the day before have expired.'],
        };

        return ['id' => $key, 'type' => $type, 'unread' => $new > 0] + $entry;
    }
}
