<?php

namespace App\Http\Controllers;

use App\Http\Requests\MarkNotificationsReadRequest;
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

    // How many entries the Marked Read tab gives at a time, and how far back it looks.
    private const PAGE = 10;

    private const READ_MONTHS = 6;

    /**
     * The `new` tab: one entry for each liked or commented thing, follow-up and expiry that has
     * something unread, newest first. The `read` tab: the same for what was already read in the
     * last 6 months, PAGE entries from `offset`, with `has_more`. `unread` is the number of entries
     * in the `new` tab, for the badge.
     *
     * @return array{items: Collection<int, array<string, mixed>>, unread: int, has_more: bool}
     */
    public function index(Request $request): array
    {
        $tab = $request->validate([
            'tab' => ['nullable', 'in:new,read'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ]);
        $isRead = ($tab['tab'] ?? 'new') === 'read';

        $new = $this->groups($request->user()->unreadNotifications()->limit(100)->get());
        $unread = $new->count();

        if (! $isRead) {
            return ['items' => $new->map(fn (Collection $group, string $key) => $this->entry($key, $group))->values(), 'unread' => $unread, 'has_more' => false];
        }

        $read = $this->groups(
            $request->user()->readNotifications()
                ->where('created_at', '>=', now()->subMonths(self::READ_MONTHS))
                ->get(),
        );
        $offset = (int) ($tab['offset'] ?? 0);

        return [
            'items' => $read->slice($offset, self::PAGE)->map(fn (Collection $group, string $key) => $this->entry($key, $group))->values(),
            'unread' => $unread,
            'has_more' => $read->count() > $offset + self::PAGE,
        ];
    }

    /** Marks the given notifications as read, or every unread one when no ids are sent. */
    public function markRead(MarkNotificationsReadRequest $request): Response
    {
        $unread = $request->user()->unreadNotifications();

        if ($request->filled('ids')) {
            $unread->whereIn('id', $request->input('ids'));
        }

        $unread->update(['read_at' => now()]);

        return response()->noContent();
    }

    /**
     * Newest first, of the four types the bell shows, grouped by thing.
     *
     * @param  Collection<int, DatabaseNotification>  $notes
     * @return Collection<string, Collection<int, DatabaseNotification>>
     */
    private function groups(Collection $notes): Collection
    {
        return $notes
            ->whereIn('type', [ThingLiked::class, CommentAdded::class, FollowUpDue::class, DailyTasksExpired::class])
            ->sortByDesc('created_at')
            ->groupBy(fn (DatabaseNotification $note) => $this->groupKey($note));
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
     * @return array{id: string, ids: Collection<int, string>, type: string, text: string, unread: bool, at: string, overdue?: bool, name?: string, on?: string, path?: string}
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

        // `at` is when the newest one happened (for "18m ago" and the day headings); a follow-up also
        // says whether its date has passed.
        $extra = $type === 'followUp' ? ['overdue' => $data['date'] < DailyTask::today()] : [];

        return ['id' => $key, 'ids' => $group->pluck('id')->values(), 'type' => $type, 'unread' => $new > 0, 'at' => $latest->created_at->toIso8601String()] + $extra + $entry;
    }
}
