<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LeadNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The Clients (leads) endpoints. These run on the throw-away in-memory SQLite database from
 * phpunit.xml, never on `lancersky06`.
 */
class LeadTest extends TestCase
{
    use RefreshDatabase;

    /** What the lead form sends. */
    private function body(array $changes = []): array
    {
        return [
            'name' => 'Sharma Sweets',
            'category' => 'Food & Hospitality',
            'city' => 'Naroli',
            'address' => 'Main Road, Naroli',
            'contact' => 'R. Sharma',
            'role' => 'Owner',
            'phone' => '+91 98765 43210',
            'whatsapp' => '9876543210',
            'email' => 'sharma@example.com',
            'website' => 'https://example.com',
            'social' => '@sharmasweets',
            'needs' => ['No website', 'Needs a logo'],
            'description' => 'Wants a menu online.',
            'value' => '₹24,500',
            'persona' => 'Families',
            'personaNote' => 'Weekend buyers',
            'scope' => 'Small',
            'scopeNote' => 'One page',
            'score' => 70,
            'scoreNote' => 'Warm',
            'status' => 'new',
            'priority' => true,
            'followUp' => null,
            'followUpNote' => '',
            ...$changes,
        ];
    }

    /** A lead saved through the API, so it has its number and first timeline entry. */
    private function add(User $user, array $changes = []): int
    {
        return $this->actingAs($user)->postJson('/api/leads', $this->body($changes))
            ->assertCreated()
            ->json('id');
    }

    /** @return array<int, array{string, string, array<string, mixed>}> */
    private function addressesOfOneLead(int $id): array
    {
        return [
            ['get', "/api/leads/$id", []],
            ['put', "/api/leads/$id", $this->body()],
            ['delete', "/api/leads/$id", []],
            ['patch', "/api/leads/$id/status", ['status' => 'won']],
            ['put', "/api/leads/$id/follow-up", ['date' => Carbon::today()->toDateString()]],
            ['post', "/api/leads/$id/follow-up/done", []],
            ['post', "/api/leads/$id/notes", ['body' => 'Hello']],
        ];
    }

    public function test_guests_are_refused_every_lead_address(): void
    {
        $this->getJson('/api/leads')->assertUnauthorized();
        $this->postJson('/api/leads', $this->body())->assertUnauthorized();

        foreach ($this->addressesOfOneLead(1) as [$method, $url, $body]) {
            $this->json($method, $url, $body)->assertUnauthorized();
        }
    }

    public function test_a_created_lead_comes_back_as_the_screens_expect(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/leads', $this->body())
            ->assertCreated()
            ->assertJsonPath('code', 'LD-001')
            ->assertJsonPath('name', 'Sharma Sweets')
            ->assertJsonPath('needs', ['No website', 'Needs a logo'])
            ->assertJsonPath('value', 24500)
            ->assertJsonPath('score', 70)
            ->assertJsonPath('priority', true)
            ->assertJsonPath('followUp', null)
            ->assertJsonPath('followUpNote', '')
            ->assertJsonPath('notes', [])
            ->assertJsonCount(1, 'activity')
            ->assertJsonPath('activity.0.type', 'created')
            ->assertJsonMissingPath('user_id')
            ->assertJsonMissingPath('number');
    }

    public function test_only_name_category_town_needs_status_and_priority_are_needed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/leads', [
            'name' => 'Bare lead',
            'category' => 'Retail',
            'city' => 'Dadra',
            'needs' => [],
            'status' => 'new',
            'priority' => false,
        ])
            ->assertCreated()
            ->assertJsonPath('address', '')
            ->assertJsonPath('phone', '')
            ->assertJsonPath('value', 0)
            ->assertJsonPath('score', null)
            ->assertJsonPath('persona', '');

        $this->assertNull(Lead::sole()->assessment);
    }

    public function test_ids_owner_and_number_in_the_body_are_ignored(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->postJson('/api/leads', $this->body([
            'id' => 999, 'user_id' => $other->id, 'number' => 50,
        ]))->assertCreated()->assertJsonPath('code', 'LD-001');

        $this->assertSame($user->id, Lead::sole()->user_id);
        $this->assertNotSame(999, Lead::sole()->id);
    }

    public function test_numbers_are_counted_for_each_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->add($user);
        $this->add($user);
        $this->add($other);

        $this->assertSame([1, 2], $user->leads()->reorder('number')->pluck('number')->all());
        $this->assertSame([1], $other->leads()->pluck('number')->all());
    }

    public function test_the_list_holds_only_the_users_own_leads_newest_first_with_history(): void
    {
        $user = User::factory()->create();
        $first = $this->add($user, ['name' => 'First']);
        $this->travel(1)->minutes();
        $second = $this->add($user, ['name' => 'Second']);
        $this->add(User::factory()->create(), ['name' => 'Someone else']);

        $this->actingAs($user)->getJson('/api/leads')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.id', $second)
            ->assertJsonPath('1.id', $first)
            ->assertJsonPath('0.activity.0.type', 'created')
            ->assertJsonPath('0.notes', []);
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function refused(): array
    {
        return [
            'no name' => [['name' => ''], 'name'],
            'blank name' => [['name' => '   '], 'name'],
            'long name' => [['name' => str_repeat('a', 81)], 'name'],
            'unknown category' => [['category' => 'Mining'], 'category'],
            'unknown town' => [['city' => 'Mumbai'], 'city'],
            'long address' => [['address' => str_repeat('a', 121)], 'address'],
            'long contact' => [['contact' => str_repeat('a', 61)], 'contact'],
            'long role' => [['role' => str_repeat('a', 61)], 'role'],
            'short phone' => [['phone' => '123456789'], 'phone'],
            'long phone' => [['phone' => '12345678901234'], 'phone'],
            'letters in phone' => [['phone' => '98765abcde'], 'phone'],
            'short whatsapp' => [['whatsapp' => '12345'], 'whatsapp'],
            'bad email' => [['email' => 'not-an-email'], 'email'],
            'website without scheme' => [['website' => 'example.com'], 'website'],
            'javascript website' => [['website' => 'javascript:alert(1)'], 'website'],
            'long social' => [['social' => str_repeat('a', 121)], 'social'],
            'needs not a list' => [['needs' => 'No website'], 'needs'],
            'unknown need' => [['needs' => ['A rocket']], 'needs.0'],
            'repeated need' => [['needs' => ['No website', 'No website']], 'needs.0'],
            'long description' => [['description' => str_repeat('a', 1001)], 'description'],
            'negative value' => [['value' => -1], 'value'],
            'huge value' => [['value' => 1000000000], 'value'],
            'value in words' => [['value' => 'lots'], 'value'],
            'long persona' => [['persona' => str_repeat('a', 41)], 'persona'],
            'long scope note' => [['scopeNote' => str_repeat('a', 101)], 'scopeNote'],
            'score over 100' => [['score' => 101], 'score'],
            'unknown status' => [['status' => 'maybe'], 'status'],
            'priority not yes or no' => [['priority' => 'very'], 'priority'],
            'follow-up not a date' => [['followUp' => 'tomorrow'], 'followUp'],
            'follow-up in year zero' => [['followUp' => '0000-01-01'], 'followUp'],
            'long follow-up note' => [['followUpNote' => str_repeat('a', 201)], 'followUpNote'],
        ];
    }

    #[DataProvider('refused')]
    public function test_bad_input_is_refused_and_nothing_is_saved(array $changes, string $field): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/leads', $this->body($changes))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        $this->assertSame(0, Lead::count());
        $this->assertSame(0, LeadActivity::count());
    }

    public function test_the_largest_allowed_values_are_saved(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/api/leads', $this->body([
            'name' => str_repeat('क', 80),
            'address' => str_repeat('a', 120),
            'contact' => str_repeat('a', 60),
            'role' => str_repeat('a', 60),
            'phone' => '1234567890123',
            'social' => str_repeat('a', 120),
            'description' => str_repeat('a', 1000),
            'value' => 999999999,
            'score' => 100,
            'followUpNote' => str_repeat('a', 200),
        ]))->assertCreated()->assertJsonPath('name', str_repeat('क', 80));
    }

    public function test_a_lead_can_be_read_changed_and_deleted_with_its_history(): void
    {
        $user = User::factory()->create();
        $id = $this->add($user);
        $this->postJson("/api/leads/$id/notes", ['body' => 'Visited.'])->assertOk();

        $this->getJson("/api/leads/$id")->assertOk()->assertJsonPath('notes.0.text', 'Visited.');

        // Every field is sent again, so an emptied one is emptied.
        $this->putJson("/api/leads/$id", $this->body(['name' => 'New name', 'phone' => '', 'needs' => []]))
            ->assertOk()
            ->assertJsonPath('name', 'New name')
            ->assertJsonPath('phone', '')
            ->assertJsonPath('needs', [])
            ->assertJsonPath('code', 'LD-001')
            ->assertJsonPath('activity.0.type', 'updated')
            ->assertJsonCount(1, 'notes');

        $this->deleteJson("/api/leads/$id")->assertNoContent();

        $this->getJson("/api/leads/$id")->assertNotFound();
        $this->assertSame(0, LeadNote::count());
        $this->assertSame(0, LeadActivity::count());
    }

    public function test_an_edit_is_checked_like_a_new_lead(): void
    {
        $id = $this->add(User::factory()->create());

        $this->putJson("/api/leads/$id", $this->body(['name' => '', 'city' => 'Mumbai']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'city']);

        $this->assertSame('Sharma Sweets', Lead::sole()->name);
    }

    public function test_a_status_changed_by_the_edit_form_is_written_as_a_status_entry(): void
    {
        $id = $this->add(User::factory()->create());

        $this->putJson("/api/leads/$id", $this->body(['status' => 'won']))
            ->assertOk()
            ->assertJsonPath('activity.0.type', 'status')
            ->assertJsonPath('activity.0.text', 'Marked “Won”.');
    }

    public function test_changing_the_stage_is_written_once(): void
    {
        $id = $this->add(User::factory()->create());

        foreach (Lead::STATUSES as $status) {
            $this->patchJson("/api/leads/$id/status", ['status' => $status])
                ->assertOk()
                ->assertJsonPath('status', $status);
        }

        // "created", then one for each change; "new" again changed nothing.
        $this->assertSame(7, LeadActivity::count());
        $this->patchJson("/api/leads/$id/status", ['status' => 'not-interested'])->assertOk();
        $this->assertSame(7, LeadActivity::count());

        $this->patchJson("/api/leads/$id/status", ['status' => 'maybe'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');
    }

    public function test_a_follow_up_can_be_set_and_marked_done_once(): void
    {
        $id = $this->add(User::factory()->create());
        $today = Carbon::today()->toDateString();

        $this->putJson("/api/leads/$id/follow-up", ['date' => $today, 'note' => 'Call'])
            ->assertOk()
            ->assertJsonPath('followUp', $today)
            ->assertJsonPath('followUpNote', 'Call')
            ->assertJsonPath('activity.0.type', 'followup');

        $this->postJson("/api/leads/$id/follow-up/done")
            ->assertOk()
            ->assertJsonPath('followUp', null)
            ->assertJsonPath('followUpNote', '')
            ->assertJsonPath('activity.0.type', 'followup-done');

        $this->postJson("/api/leads/$id/follow-up/done")->assertOk();
        $this->assertSame(3, LeadActivity::count());
    }

    public function test_a_follow_up_needs_a_date_from_today_on_and_a_short_note(): void
    {
        $id = $this->add(User::factory()->create());
        $url = "/api/leads/$id/follow-up";

        $this->putJson($url, [])->assertJsonValidationErrors('date');
        $this->putJson($url, ['date' => Carbon::yesterday()->toDateString()])->assertJsonValidationErrors('date');
        $this->putJson($url, ['date' => '31/12/2026'])->assertJsonValidationErrors('date');
        $this->putJson($url, ['date' => Carbon::today()->toDateString(), 'note' => str_repeat('a', 201)])
            ->assertJsonValidationErrors('note');

        $this->assertNull(Lead::sole()->follow_up_on);
    }

    public function test_notes_are_newest_first_and_have_a_limit(): void
    {
        $id = $this->add(User::factory()->create());
        $url = "/api/leads/$id/notes";

        $this->postJson($url, ['body' => 'First'])->assertOk();
        $this->postJson($url, ['body' => str_repeat('a', 500)])
            ->assertOk()
            ->assertJsonCount(2, 'notes')
            ->assertJsonPath('notes.1.text', 'First')
            ->assertJsonPath('notes.1.kind', 'Note')
            ->assertJsonPath('activity.0.type', 'note');

        $this->postJson($url, ['body' => '  '])->assertJsonValidationErrors('body');
        $this->postJson($url, ['body' => str_repeat('a', 501)])->assertJsonValidationErrors('body');
        $this->assertSame(2, LeadNote::count());
    }

    public function test_another_users_lead_is_not_found_and_stays_unchanged(): void
    {
        $id = $this->add(User::factory()->create());
        $before = Lead::sole()->getAttributes();

        $this->actingAs(User::factory()->create());

        foreach ($this->addressesOfOneLead($id) as [$method, $url, $body]) {
            $this->json($method, $url, $body)->assertNotFound();
            // Also with a body that would be refused: nothing about the lead is given away.
            $this->json($method, $url, [])->assertNotFound();
        }

        $this->assertSame($before, Lead::sole()->getAttributes());
        $this->assertSame(0, LeadNote::count());
        $this->assertSame(1, LeadActivity::count());
    }

    public function test_an_id_that_is_missing_or_not_a_number_is_not_found(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['999', 'abc', '-1', '1.5', str_repeat('9', 19)] as $id) {
            $this->getJson("/api/leads/$id")->assertNotFound();
            $this->deleteJson("/api/leads/$id")->assertNotFound();
        }
    }

    public function test_deleting_a_user_removes_their_leads_and_history(): void
    {
        $user = User::factory()->create();
        $id = $this->add($user);
        $this->postJson("/api/leads/$id/notes", ['body' => 'Visited.'])->assertOk();

        $user->delete();

        $this->assertSame(0, Lead::count());
        $this->assertSame(0, LeadNote::count());
        $this->assertSame(0, LeadActivity::count());
    }
}
