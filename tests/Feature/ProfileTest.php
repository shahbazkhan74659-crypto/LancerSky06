<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * The Profile page's data. These run on the throw-away in-memory SQLite database from
 * phpunit.xml, never on `lancersky06`.
 */
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_read_a_profile(): void
    {
        $this->getJson('/api/profile')->assertUnauthorized();
    }

    public function test_a_user_without_a_profile_gets_null(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/profile')->assertNoContent();
    }

    public function test_a_user_gets_their_own_profile(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create();
        $this->actingAs($user);

        $this->getJson('/api/profile')
            ->assertOk()
            ->assertExactJson([
                'name' => 'Test Owner',
                'city' => 'Silvassa',
                'state' => 'Dadra and Nagar Haveli',
                'availability' => 'available',
                'work_type' => 'Project & contract',
                'portfolio_url' => 'https://example.com/portfolio',
                'bio' => 'A short bio for tests.',
                'territory_focus' => 'DNH',
                'primary_stack' => 'PHP / Laravel',
                'billing' => 'Milestone based',
                'response_time' => 'Within 4 hours',
                'skills' => ['Laravel', 'Vue', 'SEO', 'Tailwind CSS'],
                'primary_skills' => ['Laravel', 'Vue', 'SEO'],
                'photo_url' => null,
            ]);
    }

    public function test_it_never_shows_ids_or_the_photo_path(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create(['photo_path' => 'avatars/1/secret.jpg']);
        $this->actingAs($user);

        $this->getJson('/api/profile')
            ->assertJsonMissingPath('id')
            ->assertJsonMissingPath('user_id')
            ->assertJsonMissingPath('photo_path');
    }

    public function test_a_user_never_sees_another_users_profile(): void
    {
        Profile::factory()->for(User::factory()->create())->create(['name' => 'Someone Else']);
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/profile')->assertNoContent();
    }

    public function test_a_user_can_have_only_one_profile(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create();

        $this->expectException(QueryException::class);

        Profile::factory()->for($user)->create();
    }

    public function test_a_profile_is_deleted_with_its_user(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create();

        $user->delete();

        $this->assertDatabaseCount('profiles', 0);
    }

    public function test_the_profile_rules_accept_a_good_profile(): void
    {
        $data = Profile::factory()->make()->only(['name', 'city', 'state', 'skills', 'primary_skills']);

        $this->assertTrue(Validator::make($data, Profile::rules($data['skills']))->passes());
    }

    public function test_the_profile_rules_refuse_bad_values(): void
    {
        $base = ['name' => 'A', 'city' => 'B', 'state' => 'C'];
        $fifteen = array_map(fn ($n) => "Skill {$n}", range(1, 15));

        $bad = [
            'no name' => [['name' => ''] + $base, []],
            'unknown availability' => [['availability' => 'asleep'] + $base, []],
            'not a link' => [['portfolio_url' => 'example'] + $base, []],
            'bio too long' => [['bio' => str_repeat('a', Profile::MAX_BIO + 1)] + $base, []],
            '16 skills' => [['skills' => [...$fifteen, 'One more']] + $base, [...$fifteen, 'One more']],
            'repeated skill' => [['skills' => ['Vue', 'vue']] + $base, ['Vue', 'vue']],
            '4 primary skills' => [['skills' => ['a', 'b', 'c', 'd'], 'primary_skills' => ['a', 'b', 'c', 'd']] + $base, ['a', 'b', 'c', 'd']],
            'primary not in skills' => [['skills' => ['Vue'], 'primary_skills' => ['PHP']] + $base, ['Vue']],
        ];

        foreach ($bad as $label => [$data, $skills]) {
            $this->assertTrue(Validator::make($data, Profile::rules($skills))->fails(), $label);
        }
    }
}
