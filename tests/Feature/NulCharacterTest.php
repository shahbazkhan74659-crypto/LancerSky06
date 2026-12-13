<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Profile;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** RemoveNulCharacters works on every form, not only the Blog's (see PostTest). */
class NulCharacterTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_lead_keeps_the_text_after_a_nul(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/api/leads', [
            'name' => "Sharma\0 Sweets",
            'category' => 'Food & Hospitality',
            'city' => 'Naroli',
            'needs' => ["No\0 website"],
            'description' => "before\0after",
            'status' => 'new',
            'priority' => false,
        ])->assertCreated();

        $lead = Lead::sole();
        $this->assertSame('Sharma Sweets', $lead->name);
        $this->assertSame('beforeafter', $lead->description);
        $this->assertSame(['No website'], $lead->needs);
    }

    public function test_a_service_keeps_the_text_after_a_nul(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/api/services', [
            'title' => "Web\0site",
            'summary' => 'Short',
            'tags' => ["a\0b"],
            'description' => 'Text',
            'points' => ["one\0", 'two', 'three', 'four'],
            'pitch' => "Hello\0 there",
        ])->assertCreated();

        $service = Service::sole();
        $this->assertSame('Website', $service->title);
        $this->assertSame(['ab'], $service->tags);
        $this->assertSame('one', $service->points[0]);
        $this->assertSame('Hello there', $service->pitch);
    }

    public function test_a_multipart_form_is_cleaned_too(): void
    {
        $this->actingAs(User::factory()->create())->post('/api/profile', [
            'name' => "Sha\0hbaz",
            'city' => 'Naroli',
            'state' => 'DNH',
            'availability' => 'available',
            'skills' => ["P\0HP"],
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertSame('Shahbaz', Profile::sole()->name);
        $this->assertSame(['PHP'], Profile::sole()->skills);
    }

    public function test_a_password_is_not_altered_and_a_nul_in_a_new_one_is_refused(): void
    {
        $rules = validator(
            ['password' => "long-enough\0password"],
            ['password' => User::PASSWORD_RULES],
        );

        $this->assertTrue($rules->fails());

        $user = User::factory()->create();
        $user->password = 'correct-password';
        $user->save();

        // If the NUL were stripped, this would be the right password.
        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => "correct-\0password"])
            ->assertUnprocessable();
        $this->assertGuest();
    }
}
