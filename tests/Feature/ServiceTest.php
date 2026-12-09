<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The Services endpoints. These run on the throw-away in-memory SQLite database from
 * phpunit.xml, never on `lancersky06`.
 */
class ServiceTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function body(array $changes = []): array
    {
        return [
            'title' => 'WhatsApp menu',
            'summary' => 'A QR menu that sends orders to WhatsApp.',
            'tags' => ['Food', 'QR code'],
            'description' => 'A one-page menu opened by scanning a QR code.',
            'points' => ['Live in 48 hours', 'Three languages', 'Orders on WhatsApp', 'No monthly fee'],
            'solution' => 'The menu page and table stickers.',
            'hook' => 'Stop reprinting menus.',
            'pitch' => 'Namaste [Client Name], I build digital menus.',
            ...$changes,
        ];
    }

    private function makeFor(User $user, array $changes = []): Service
    {
        return $user->services()->create($this->body($changes));
    }

    public function test_guests_are_refused_every_service_address(): void
    {
        $this->getJson('/api/services')->assertUnauthorized();
        $this->postJson('/api/services', $this->body())->assertUnauthorized();
        $this->getJson('/api/services/1')->assertUnauthorized();
        $this->putJson('/api/services/1', $this->body())->assertUnauthorized();
        $this->deleteJson('/api/services/1')->assertUnauthorized();
        $this->postJson('/api/services/1/use')->assertUnauthorized();
    }

    public function test_the_list_holds_only_the_users_own_services_oldest_first(): void
    {
        $user = User::factory()->create();
        $first = $this->makeFor($user, ['title' => 'First']);
        $second = $this->makeFor($user, ['title' => 'Second']);
        $this->makeFor(User::factory()->create(), ['title' => 'Someone else']);

        $this->actingAs($user)->getJson('/api/services')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.id', $first->id)
            ->assertJsonPath('1.id', $second->id);
    }

    public function test_a_service_can_be_created(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/services', $this->body())
            ->assertCreated()
            ->assertJsonPath('title', 'WhatsApp menu')
            ->assertJsonPath('tags', ['Food', 'QR code'])
            ->assertJsonPath('uses', 0)
            ->assertJsonMissingPath('user_id');

        $this->assertSame(1, $user->services()->count());
    }

    public function test_empty_deliverable_and_hook_come_back_as_empty_text(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/services', $this->body(['solution' => '', 'hook' => null]))
            ->assertCreated()
            ->assertJsonPath('solution', '')
            ->assertJsonPath('hook', '');
    }

    public function test_blank_tags_and_points_are_dropped_before_they_are_counted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/services', $this->body([
            'tags' => ['Food', '  ', ''],
            'points' => ['One', 'Two', 'Three', 'Four', '', '   '],
        ]))
            ->assertCreated()
            ->assertJsonPath('tags', ['Food'])
            ->assertJsonPath('points', ['One', 'Two', 'Three', 'Four']);
    }

    public function test_the_rules_are_enforced(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $cases = [
            'title' => [['title' => ''], 'title'],
            'long title' => [['title' => str_repeat('x', Service::MAX_TITLE + 1)], 'title'],
            'summary' => [['summary' => ''], 'summary'],
            'no tags' => [['tags' => []], 'tags'],
            'nine tags' => [['tags' => range(1, 9)], 'tags'],
            'same tag twice' => [['tags' => ['Food', 'food']], 'tags.1'],
            'long tag' => [['tags' => [str_repeat('x', Service::MAX_TAG + 1)]], 'tags.0'],
            'description' => [['description' => ''], 'description'],
            'three points' => [['points' => ['1', '2', '3']], 'points'],
            'seven points' => [['points' => range(1, 7)], 'points'],
            'long point' => [['points' => ['1', '2', '3', str_repeat('x', Service::MAX_POINT + 1)]], 'points.3'],
            'long deliverable' => [['solution' => str_repeat('x', Service::MAX_SOLUTION + 1)], 'solution'],
            'long hook' => [['hook' => str_repeat('x', Service::MAX_HOOK + 1)], 'hook'],
            'pitch' => [['pitch' => ''], 'pitch'],
            'long pitch' => [['pitch' => str_repeat('x', Service::MAX_PITCH + 1)], 'pitch'],
        ];

        foreach ($cases as $name => [$changes, $field]) {
            $this->postJson('/api/services', $this->body($changes))
                ->assertUnprocessable()
                ->assertJsonValidationErrors($field);
        }

        $this->assertSame(0, $user->services()->count(), 'nothing may be saved by a refused request');
    }

    public function test_the_boundary_sizes_are_accepted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/services', $this->body([
            'title' => str_repeat('x', Service::MAX_TITLE),
            'tags' => array_map(fn ($n) => "tag $n", range(1, Service::MAX_TAGS)),
            'points' => array_fill(0, Service::MAX_POINTS, str_repeat('p', Service::MAX_POINT)),
            'pitch' => str_repeat('x', Service::MAX_PITCH),
        ]))->assertCreated();
    }

    public function test_a_service_can_be_read_changed_and_deleted(): void
    {
        $user = User::factory()->create();
        $service = $this->makeFor($user);
        $this->actingAs($user);

        $this->getJson("/api/services/{$service->id}")->assertOk()->assertJsonPath('id', $service->id);

        $this->putJson("/api/services/{$service->id}", $this->body(['title' => 'Renamed', 'hook' => '']))
            ->assertOk()
            ->assertJsonPath('title', 'Renamed')
            ->assertJsonPath('hook', '');
        $this->assertSame('Renamed', $service->fresh()->title);
        $this->assertNull($service->fresh()->hook);

        $this->deleteJson("/api/services/{$service->id}")->assertNoContent();
        $this->assertNull(Service::find($service->id));
    }

    public function test_an_update_is_checked_like_a_create(): void
    {
        $user = User::factory()->create();
        $service = $this->makeFor($user);

        $this->actingAs($user)->putJson("/api/services/{$service->id}", $this->body(['points' => ['1']]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('points');
        $this->assertSame('WhatsApp menu', $service->fresh()->title);
    }

    public function test_another_users_service_is_a_404_for_every_action(): void
    {
        $owner = User::factory()->create();
        $service = $this->makeFor($owner);
        $this->actingAs(User::factory()->create());

        $this->getJson("/api/services/{$service->id}")->assertNotFound();
        $this->putJson("/api/services/{$service->id}", $this->body(['title' => 'Taken']))->assertNotFound();
        // Even a body that would be refused is a 404: the service is looked up first.
        $this->putJson("/api/services/{$service->id}", ['title' => ''])->assertNotFound();
        $this->deleteJson("/api/services/{$service->id}")->assertNotFound();
        $this->postJson("/api/services/{$service->id}/use")->assertNotFound();

        $service->refresh();
        $this->assertSame('WhatsApp menu', $service->title);
        $this->assertSame(0, $service->uses);
    }

    public function test_an_unknown_or_non_numeric_id_is_a_404(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/services/9999')->assertNotFound();
        $this->getJson('/api/services/abc')->assertNotFound();
        $this->getJson('/api/services/12abc')->assertNotFound();
        $this->postJson('/api/services/abc/use')->assertNotFound();
    }

    public function test_each_copy_adds_exactly_one(): void
    {
        $user = User::factory()->create();
        $service = $this->makeFor($user);
        $this->actingAs($user);

        $this->postJson("/api/services/{$service->id}/use")->assertOk()->assertJsonPath('uses', 1);
        $this->postJson("/api/services/{$service->id}/use")->assertOk()->assertJsonPath('uses', 2);
        $this->assertSame(2, $service->fresh()->uses);
    }

    public function test_the_owner_and_the_copy_count_cannot_be_set_from_the_body(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user);

        $id = $this->postJson('/api/services', $this->body(['uses' => 500, 'user_id' => $other->id]))
            ->assertCreated()
            ->assertJsonPath('uses', 0)
            ->json('id');
        $this->assertSame($user->id, Service::find($id)->user_id);

        $this->putJson("/api/services/{$id}", $this->body(['uses' => 900, 'user_id' => $other->id]))->assertOk();
        $this->assertSame(0, Service::find($id)->uses);
        $this->assertSame($user->id, Service::find($id)->user_id);
    }

    public function test_deleting_a_user_deletes_their_services(): void
    {
        $user = User::factory()->create();
        $this->makeFor($user);
        $this->makeFor($user);

        $user->delete();

        $this->assertSame(0, Service::count());
    }
}
