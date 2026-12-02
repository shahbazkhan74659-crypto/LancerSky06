<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * For tests only. `user_id` is not fillable, so tests make a profile through the user:
 * `Profile::factory()->for($user)->create()`.
 *
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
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
        ];
    }
}
