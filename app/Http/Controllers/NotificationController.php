<?php

namespace App\Http\Controllers;

use App\Notifications\ThingLiked;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** The signed-in user's notifications, as the header bell shows them. */
class NotificationController extends Controller
{
    /**
     * One entry for each liked thing, newest first, from the latest 100 notifications.
     * `unread` is the number of entries with something new, for the badge.
     *
     * @return array{items: Collection<int, array<string, mixed>>, unread: int}
     */
    public function index(Request $request): array
    {
        $items = $request->user()->notifications()
            ->where('type', ThingLiked::class)
            ->limit(100)
            ->get()
            ->groupBy(fn (DatabaseNotification $note) => $note->data['thing_type'].'-'.$note->data['thing_id'])
            ->map(fn (Collection $group, string $key) => $this->entry($key, $group))
            ->values();

        return ['items' => $items, 'unread' => $items->where('unread', true)->count()];
    }

    public function markRead(Request $request): Response
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->noContent();
    }

    /**
     * @param  Collection<int, DatabaseNotification>  $group  newest first
     * @return array{id: string, type: string, text: string, unread: bool}
     */
    private function entry(string $key, Collection $group): array
    {
        $new = $group->whereNull('read_at')->count();
        $count = $new ?: $group->count();

        return [
            'id' => $key,
            'type' => 'like',
            'text' => $count.($new ? ' new ' : ' ').Str::plural('like', $count).' on '.$group->first()->data['title'],
            'unread' => $new > 0,
        ];
    }
}
