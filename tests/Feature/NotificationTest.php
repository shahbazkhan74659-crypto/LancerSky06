<?php

namespace Tests\Feature;

use App\Models\DailyTask;
use App\Models\User;
use App\Notifications\CommentAdded;
use App\Notifications\DailyTasksExpired;
use App\Notifications\FollowUpDue;
use App\Notifications\ThingLiked;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * The bell panel's backend: the New and Marked Read tabs, marking read, and the clean-up when the
 * thing a notification is about goes away. Runs on the in-memory SQLite database from phpunit.xml,
 * never on `lancersky06`.
 */
class NotificationTest extends TestCase
{
    use RefreshDatabase;

    /** Stores a notification row directly, so its time and read state can be chosen. */
    private function note(User $user, string $type, array $data, ?Carbon $at = null, bool $read = false): DatabaseNotification
    {
        $at ??= now();

        return DatabaseNotification::forceCreate([
            'id' => (string) Str::uuid(),
            'type' => $type,
            'notifiable_type' => $user->getMorphClass(),
            'notifiable_id' => $user->id,
            'data' => $data,
            'read_at' => $read ? $at : null,
            'created_at' => $at,
            'updated_at' => $at,
        ]);
    }

    private function like(User $user, int $postId, int $likeId, bool $read = false, ?Carbon $at = null): DatabaseNotification
    {
        return $this->note($user, ThingLiked::class, [
            'like_id' => $likeId, 'thing_type' => 'post', 'thing_id' => $postId, 'title' => 'Ledger story',
        ], $at, $read);
    }

    private function expiry(User $user, ?Carbon $at = null, bool $read = false): DatabaseNotification
    {
        return $this->note($user, DailyTasksExpired::class, ['done' => 4, 'not_done' => 2], $at, $read);
    }

    private function addPost(User $user): int
    {
        return $this->actingAs($user)->postJson('/api/posts', [
            'title' => 'Ordering on WhatsApp',
            'subtitle' => 'A menu without fees',
            'excerpt' => 'How a small eatery takes orders.',
            'body' => "## Start\n\nThe story.",
            'section' => 'case',
            'status' => 'published',
            'date' => '2026-12-13',
            'tags' => ['WhatsApp'],
            'metric' => 'No commission',
        ])->assertCreated()->json('id');
    }

    public function test_guests_are_refused(): void
    {
        $this->getJson('/api/notifications')->assertUnauthorized();
        $this->postJson('/api/notifications/read')->assertUnauthorized();
    }

    public function test_new_shows_only_unread_grouped_and_read_shows_the_rest(): void
    {
        $user = User::factory()->create();
        $this->like($user, 5, 1);
        $this->like($user, 5, 2);
        $this->like($user, 5, 3);
        $this->like($user, 5, 4, read: true, at: now()->subDay());
        $this->note($user, CommentAdded::class, [
            'comment_id' => 9, 'thing_type' => 'post', 'thing_id' => 5, 'title' => 'Ledger story', 'body' => 'Nice',
        ]);

        $new = $this->actingAs($user)->getJson('/api/notifications')->assertOk();
        $new->assertJsonCount(2, 'items')->assertJsonPath('unread', 2)->assertJsonPath('has_more', false);
        $texts = collect($new->json('items'))->pluck('text')->all();
        $this->assertContains('3 new likes on Post: Ledger story', $texts);
        $this->assertTrue(collect($new->json('items'))->every(fn ($i) => $i['unread'] === true && count($i['ids']) >= 1));

        $read = $this->actingAs($user)->getJson('/api/notifications?tab=read')->assertOk();
        $read->assertJsonCount(1, 'items')->assertJsonPath('unread', 2);
        $this->assertSame('1 like on Post: Ledger story', $read->json('items.0.text'));
        $this->assertFalse($read->json('items.0.unread'));
        $this->assertSame('/blog/5', $read->json('items.0.path'));
    }

    public function test_an_entry_carries_its_time_and_a_follow_up_says_if_it_is_overdue(): void
    {
        $user = User::factory()->create();
        $this->note($user, FollowUpDue::class, ['lead_id' => 1, 'name' => 'Aarav Textiles', 'date' => '2020-01-02', 'note' => null]);
        $this->note($user, FollowUpDue::class, ['lead_id' => 2, 'name' => 'Pinecone Homestay', 'date' => DailyTask::today(), 'note' => null]);

        $items = collect($this->actingAs($user)->getJson('/api/notifications')->json('items'))->keyBy('id');

        $this->assertTrue($items['followUp-1-2020-01-02']['overdue']);
        $this->assertFalse($items['followUp-2-'.DailyTask::today()]['overdue']);
        $this->assertNotNull(Carbon::parse($items['followUp-1-2020-01-02']['at']));
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $items['followUp-1-2020-01-02']['at']);
    }

    public function test_marking_by_ids_marks_the_whole_group_and_only_those(): void
    {
        $user = User::factory()->create();
        $a = $this->like($user, 5, 1);
        $b = $this->like($user, 5, 2);
        $other = $this->expiry($user);

        $this->actingAs($user)->postJson('/api/notifications/read', ['ids' => [$a->id, $b->id]])->assertNoContent();

        $this->assertNotNull($a->fresh()->read_at);
        $this->assertNotNull($b->fresh()->read_at);
        $this->assertNull($other->fresh()->read_at);
        $this->actingAs($user)->getJson('/api/notifications')->assertJsonPath('unread', 1)->assertJsonCount(1, 'items');
    }

    public function test_an_empty_list_of_ids_marks_nothing_and_no_ids_marks_everything(): void
    {
        $user = User::factory()->create();
        $a = $this->expiry($user);
        $b = $this->expiry($user);

        $this->actingAs($user)->postJson('/api/notifications/read', ['ids' => []])->assertNoContent();
        $this->assertNull($a->fresh()->read_at);
        $this->assertNull($b->fresh()->read_at);

        $this->actingAs($user)->postJson('/api/notifications/read')->assertNoContent();
        $this->assertNotNull($a->fresh()->read_at);
        $this->assertNotNull($b->fresh()->read_at);
    }

    public function test_ids_of_someone_else_or_unknown_ones_change_nothing_and_bad_ids_are_refused(): void
    {
        $user = User::factory()->create();
        $stranger = User::factory()->create();
        $mine = $this->expiry($user);
        $theirs = $this->expiry($stranger);

        $this->actingAs($user)->postJson('/api/notifications/read', ['ids' => [$theirs->id, (string) Str::uuid()]])->assertNoContent();
        $this->assertNull($theirs->fresh()->read_at);
        $this->assertNull($mine->fresh()->read_at);

        $this->actingAs($user)->postJson('/api/notifications/read', ['ids' => ['not-a-uuid']])->assertUnprocessable();
        $this->actingAs($user)->postJson('/api/notifications/read', ['ids' => 'x'])->assertUnprocessable();
    }

    public function test_you_never_see_another_users_notifications(): void
    {
        $user = User::factory()->create();
        $stranger = User::factory()->create();
        $this->expiry($stranger);
        $this->expiry($stranger, now()->subDay(), read: true);

        $this->actingAs($user)->getJson('/api/notifications')->assertJsonCount(0, 'items')->assertJsonPath('unread', 0);
        $this->actingAs($user)->getJson('/api/notifications?tab=read')->assertJsonCount(0, 'items');
    }

    public function test_marked_read_is_newest_first_ten_at_a_time_and_stops_at_six_months(): void
    {
        $user = User::factory()->create();
        foreach (range(1, 25) as $days) {
            $this->expiry($user, now()->subDays($days), read: true);
        }
        $this->expiry($user, now()->subMonths(7), read: true);

        $first = $this->actingAs($user)->getJson('/api/notifications?tab=read')->assertOk();
        $first->assertJsonCount(10, 'items')->assertJsonPath('has_more', true);
        $times = collect($first->json('items'))->pluck('at')->map(fn ($t) => Carbon::parse($t)->timestamp);
        $this->assertSame($times->sortDesc()->values()->all(), $times->all());

        $second = $this->actingAs($user)->getJson('/api/notifications?tab=read&offset=10')->assertJsonCount(10, 'items')->assertJsonPath('has_more', true);
        $third = $this->actingAs($user)->getJson('/api/notifications?tab=read&offset=20')->assertJsonCount(5, 'items')->assertJsonPath('has_more', false);

        $ids = collect([$first, $second, $third])->flatMap(fn ($r) => collect($r->json('items'))->pluck('id'));
        $this->assertCount(25, $ids->unique());

        $this->actingAs($user)->getJson('/api/notifications?tab=read&offset=100')->assertJsonCount(0, 'items')->assertJsonPath('has_more', false);
    }

    public function test_bad_tab_and_offset_are_refused(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/api/notifications?tab=old')->assertUnprocessable();
        $this->actingAs($user)->getJson('/api/notifications?tab=read&offset=-1')->assertUnprocessable();
    }

    public function test_taking_a_like_or_a_comment_back_takes_its_notification_back(): void
    {
        $user = User::factory()->create();
        $post = $this->addPost($user);

        $this->actingAs($user)->postJson("/api/posts/{$post}/likes")->assertOk();
        $comment = $this->actingAs($user)->postJson("/api/posts/{$post}/comments", ['body' => 'Looks great'])->assertCreated()->json('id');
        $this->assertSame(2, DatabaseNotification::count());

        $this->actingAs($user)->deleteJson("/api/posts/{$post}/likes")->assertOk();
        $this->assertSame(1, DatabaseNotification::count());

        $this->actingAs($user)->deleteJson("/api/posts/{$post}/comments/{$comment}")->assertNoContent();
        $this->assertSame(0, DatabaseNotification::count());
    }

    public function test_deleting_the_thing_removes_its_like_and_comment_notifications(): void
    {
        $user = User::factory()->create();
        $post = $this->addPost($user);
        $keep = $this->addPost($user);

        $this->actingAs($user)->postJson("/api/posts/{$post}/likes")->assertOk();
        $this->actingAs($user)->postJson("/api/posts/{$post}/comments", ['body' => 'Looks great'])->assertCreated();
        $this->actingAs($user)->postJson("/api/posts/{$keep}/comments", ['body' => 'Kept'])->assertCreated();
        $this->assertSame(3, DatabaseNotification::count());

        $this->actingAs($user)->deleteJson("/api/posts/{$post}")->assertNoContent();

        $left = DatabaseNotification::all();
        $this->assertCount(1, $left);
        $this->assertSame($keep, $left->first()->data['thing_id']);
        $this->actingAs($user)->getJson('/api/notifications')->assertJsonCount(1, 'items');
    }
}
