<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

/**
 * The Blog (posts) endpoints and cover images. These run on the database from phpunit.xml
 * (in-memory SQLite) with a fake disk, never on `lancersky06` or the real stored files.
 */
class PostTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    /** What the post form sends. */
    private function body(array $changes = []): array
    {
        return [
            'title' => 'Ordering on WhatsApp',
            'subtitle' => 'A menu without fees',
            'excerpt' => 'How a small eatery takes orders.',
            'body' => "## Start\n\nThe story.",
            'section' => 'case',
            'status' => 'published',
            'date' => '2026-12-13',
            'tags' => ['WhatsApp', 'Performance'],
            'metric' => 'No commission',
            ...$changes,
        ];
    }

    private function add(User $user, array $changes = []): int
    {
        return $this->actingAs($user)->postJson('/api/posts', $this->body($changes))
            ->assertCreated()
            ->json('id');
    }

    private function image(int $width = 800, int $height = 450): UploadedFile
    {
        return UploadedFile::fake()->image('cover.png', $width, $height);
    }

    /** A multipart save, as the write page sends it. */
    private function send(string $url, array $changes = [])
    {
        return $this->post($url, $this->body($changes), ['Accept' => 'application/json']);
    }

    /** @return array<int, string> */
    private function files(): array
    {
        return Storage::disk('local')->allFiles('covers');
    }

    /** @return array<int, array{string, string, array<string, mixed>}> */
    private function addressesOfOnePost(int $id): array
    {
        return [
            ['get', "/api/posts/$id", []],
            ['put', "/api/posts/$id", $this->body()],
            ['put', "/api/posts/$id", []],
            ['delete', "/api/posts/$id", []],
            ['get', "/api/posts/$id/cover", []],
        ];
    }

    public function test_guests_are_refused_every_post_address(): void
    {
        $this->getJson('/api/posts')->assertUnauthorized();
        $this->postJson('/api/posts', $this->body())->assertUnauthorized();

        foreach ($this->addressesOfOnePost(1) as [$method, $url, $body]) {
            $this->json($method, $url, $body)->assertUnauthorized();
        }
    }

    public function test_a_created_post_comes_back_as_the_screens_expect(): void
    {
        $answer = $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', $this->body())
            ->assertCreated()
            ->assertJsonMissingPath('user_id')
            ->assertJsonMissingPath('cover_path');

        $id = $answer->json('id');
        $answer->assertExactJson([
            'id' => $id,
            'cover' => '',
            'updatedAt' => $answer->json('updatedAt'),
            ...$this->body(),
        ]);
    }

    public function test_a_draft_needs_only_a_title_category_status_and_date(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', ['title' => 'Note', 'section' => 'ops', 'status' => 'draft', 'date' => '2026-12-13'])
            ->assertCreated()
            ->assertJson(['subtitle' => '', 'excerpt' => '', 'body' => '', 'metric' => '', 'tags' => []]);
    }

    public function test_publishing_needs_a_body_and_an_excerpt(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', $this->body(['body' => '', 'excerpt' => '   ']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['body', 'excerpt']);

        $this->assertSame(0, Post::count());
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function badInput(): array
    {
        return [
            'no title' => [['title' => ''], 'title'],
            'title of spaces' => [['title' => '   '], 'title'],
            'title too long' => [['title' => str_repeat('a', 121)], 'title'],
            'title not text' => [['title' => ['a']], 'title'],
            'subtitle too long' => [['subtitle' => str_repeat('a', 181)], 'subtitle'],
            'excerpt too long' => [['excerpt' => str_repeat('a', 161)], 'excerpt'],
            'body too long' => [['body' => str_repeat('a', 20001)], 'body'],
            'body not text' => [['body' => ['a']], 'body'],
            'no category' => [['section' => ''], 'section'],
            'unknown category' => [['section' => 'news'], 'section'],
            'unknown status' => [['status' => 'live'], 'status'],
            'no status' => [['status' => ''], 'status'],
            'no date' => [['date' => ''], 'date'],
            'date in words' => [['date' => 'tomorrow'], 'date'],
            'date that does not exist' => [['date' => '2026-02-30'], 'date'],
            'year 0000' => [['date' => '0000-01-01'], 'date'],
            'before 2000' => [['date' => '1999-12-31'], 'date'],
            'too many tags' => [['tags' => ['a', 'b', 'c', 'd', 'e', 'f', 'g']], 'tags'],
            'tag too long' => [['tags' => [str_repeat('a', 41)]], 'tags.0'],
            'same tag twice' => [['tags' => ['GST', 'gst']], 'tags.0'],
            'tag not text' => [['tags' => [['a']]], 'tags.0'],
            'tags not a list' => [['tags' => 'GST'], 'tags'],
            'key result too long' => [['metric' => str_repeat('a', 41)], 'metric'],
        ];
    }

    #[DataProvider('badInput')]
    public function test_bad_input_is_refused_and_nothing_is_saved(array $changes, string $field): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', $this->body($changes))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        $this->assertSame(0, Post::count());
    }

    public function test_the_largest_allowed_values_are_saved(): void
    {
        $largest = [
            'title' => str_repeat('é', 120),
            'subtitle' => str_repeat('a', 180),
            'excerpt' => str_repeat('a', 160),
            'body' => str_repeat('a', 20000),
            'metric' => str_repeat('a', 40),
            'tags' => array_map(fn (int $n) => $n.str_repeat('a', 39), range(1, 6)),
            'date' => '2000-01-01',
        ];

        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', $this->body($largest))
            ->assertCreated()
            ->assertJson($largest);
    }

    public function test_line_breaks_from_a_form_are_kept_as_typed_and_counted_once(): void
    {
        // 20,000 characters as typed; a multipart form sends each line break as two.
        $body = str_repeat("abc\r\n", 4999);

        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', $this->body(['body' => $body.'abcx']))
            ->assertCreated()
            ->assertJson(['body' => str_repeat("abc\n", 4999).'abcx']);
    }

    public function test_nul_characters_are_removed_and_the_text_after_them_is_kept(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', $this->body([
                'title' => "before\0after",
                'subtitle' => "a\0b",
                'excerpt' => "c\0d",
                'body' => "e\0f",
                'metric' => "g\0h",
                'tags' => ["G\0ST"],
            ]))
            ->assertCreated()
            ->assertJson([
                'title' => 'beforeafter',
                'subtitle' => 'ab',
                'excerpt' => 'cd',
                'body' => 'ef',
                'metric' => 'gh',
                'tags' => ['GST'],
            ]);
    }

    public function test_blank_tags_are_dropped(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/posts', $this->body(['tags' => ['  GST ', '', '   ', null]]))
            ->assertCreated()
            ->assertJson(['tags' => ['GST']]);
    }

    public function test_the_owner_and_cover_path_in_the_body_are_ignored(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $id = $this->add($user, [
            'id' => 999,
            'user_id' => $other->id,
            'cover_path' => 'avatars/secret.jpg',
            'cover' => null,
        ]);

        $post = Post::findOrFail($id);
        $this->assertNotSame(999, $id);
        $this->assertSame($user->id, $post->user_id);
        $this->assertNull($post->cover_path);
    }

    public function test_the_list_holds_only_the_users_own_posts_newest_date_first(): void
    {
        $user = User::factory()->create();
        $old = $this->add($user, ['date' => '2026-01-01']);
        $new = $this->add($user, ['date' => '2026-12-01']);
        $sameDay = $this->add($user, ['date' => '2026-12-01']);
        $this->add(User::factory()->create());

        $ids = $this->actingAs($user)->getJson('/api/posts')->assertOk()->json('*.id');

        $this->assertSame([$sameDay, $new, $old], $ids);
    }

    public function test_an_edit_replaces_every_field(): void
    {
        $user = User::factory()->create();
        $id = $this->add($user);
        $change = ['title' => 'New', 'section' => 'tech', 'status' => 'draft', 'date' => '2026-11-01'];

        $this->actingAs($user)->putJson("/api/posts/$id", $change)
            ->assertOk()
            ->assertJson([...$change, 'subtitle' => '', 'excerpt' => '', 'body' => '', 'metric' => '', 'tags' => []]);

        $this->getJson("/api/posts/$id")->assertOk()->assertJson($change);
    }

    public function test_an_edit_is_checked_like_a_new_post(): void
    {
        $user = User::factory()->create();
        $id = $this->add($user);

        $this->actingAs($user)->putJson("/api/posts/$id", $this->body(['title' => '', 'body' => '']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'body']);

        $this->assertSame('Ordering on WhatsApp', Post::findOrFail($id)->title);
    }

    public function test_another_users_post_is_not_found_and_stays_unchanged(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner);
        $id = $this->send('/api/posts', ['cover' => $this->image()])->assertCreated()->json('id');
        $files = $this->files();

        $this->actingAs(User::factory()->create());

        foreach ($this->addressesOfOnePost($id) as [$method, $url, $body]) {
            $this->json($method, $url, $body)->assertNotFound();
        }

        $this->send("/api/posts/$id", ['_method' => 'PUT', 'title' => 'Taken', 'cover' => $this->image()])
            ->assertNotFound();

        $this->assertSame('Ordering on WhatsApp', Post::findOrFail($id)->title);
        $this->assertSame($files, $this->files());
    }

    public function test_an_id_that_is_missing_or_not_a_number_is_not_found(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['1', 'abc', '-1', '1.5', str_repeat('9', 19)] as $id) {
            $this->getJson("/api/posts/$id")->assertNotFound();
            $this->deleteJson("/api/posts/$id")->assertNotFound();
        }
    }

    public function test_a_cover_is_redrawn_stored_privately_and_read_by_its_owner(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $cover = $this->send('/api/posts', ['cover' => $this->image(3000, 1500)])->assertCreated()->json('cover');

        $this->assertCount(1, $this->files());
        $this->assertMatchesRegularExpression('#^covers/'.$user->id.'/[A-Za-z0-9]{40}\.jpg$#', $this->files()[0]);

        [$width, $height, $type] = getimagesizefromstring(Storage::disk('local')->get($this->files()[0]));
        $this->assertSame([1600, 800, IMAGETYPE_JPEG], [$width, $height, $type]);

        $this->get($cover)->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_a_cover_is_kept_replaced_and_removed_as_asked(): void
    {
        $this->actingAs(User::factory()->create());
        $answer = $this->send('/api/posts', ['cover' => $this->image()]);
        [$id, $first] = [$answer->json('id'), $answer->json('cover')];
        $file = $this->files();

        // A save without a file leaves it alone.
        $this->send("/api/posts/$id", ['_method' => 'PUT'])->assertOk()->assertJson(['cover' => $first]);
        $this->assertSame($file, $this->files());

        $second = $this->send("/api/posts/$id", ['_method' => 'PUT', 'cover' => $this->image(300, 200)])
            ->assertOk()->json('cover');
        $this->assertNotSame($first, $second);
        $this->assertCount(1, $this->files());
        $this->assertNotSame($file, $this->files());

        $this->send("/api/posts/$id", ['_method' => 'PUT', 'remove_cover' => '1'])
            ->assertOk()->assertJson(['cover' => '']);
        $this->assertSame([], $this->files());
        $this->getJson("/api/posts/$id/cover")->assertNotFound();
    }

    /** @return array<string, array{callable}> */
    public static function badCovers(): array
    {
        return [
            'a PDF' => [fn () => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')],
            'a GIF' => [fn () => UploadedFile::fake()->image('a.gif')],
            'text named png' => [fn () => UploadedFile::fake()->createWithContent('a.png', 'not an image')],
            'over 2 MB' => [fn () => UploadedFile::fake()->image('a.jpg')->size(2049)],
            'too many pixels' => [fn () => UploadedFile::fake()->image('a.png', 4097, 10)],
        ];
    }

    #[DataProvider('badCovers')]
    public function test_a_refused_cover_changes_nothing(callable $file): void
    {
        $this->actingAs(User::factory()->create());
        $id = $this->send('/api/posts', ['cover' => $this->image()])->json('id');
        $files = $this->files();

        $this->send("/api/posts/$id", ['_method' => 'PUT', 'title' => 'Changed', 'cover' => $file()])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cover');

        $this->assertSame('Ordering on WhatsApp', Post::findOrFail($id)->title);
        $this->assertSame($files, $this->files());
    }

    public function test_deleting_a_post_removes_its_cover(): void
    {
        $this->actingAs(User::factory()->create());
        $id = $this->send('/api/posts', ['cover' => $this->image()])->json('id');

        $this->deleteJson("/api/posts/$id")->assertNoContent();

        $this->assertSame(0, Post::count());
        $this->assertSame([], $this->files());
        $this->getJson("/api/posts/$id")->assertNotFound();
    }

    public function test_deleting_a_user_removes_their_posts(): void
    {
        $user = User::factory()->create();
        $this->add($user);
        $this->add(User::factory()->create());

        $user->delete();

        $this->assertSame(1, Post::count());
    }

    public function test_the_seeder_adds_the_nine_sample_posts_once(): void
    {
        $user = User::factory()->create();

        $this->seed(PostSeeder::class);

        $this->assertSame(9, $user->posts()->count());
        $this->assertSame(7, $user->posts()->where('status', 'published')->count());
        $this->assertCount(7, $this->files());

        $this->expectException(RuntimeException::class);
        $this->seed(PostSeeder::class);
    }
}
