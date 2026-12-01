<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function login(string $email = 'a@example.com', string $password = UserFactory::PASSWORD): TestResponse
    {
        return $this->postJson('/api/auth/login', ['email' => $email, 'password' => $password]);
    }

    private function user(): User
    {
        return User::factory()->create(['email' => 'a@example.com']);
    }

    // ---- sign in --------------------------------------------------------

    public function test_the_right_password_signs_in(): void
    {
        $user = $this->user();

        $this->login()
            ->assertOk()
            ->assertJson(['id' => $user->id, 'email' => 'a@example.com'])
            ->assertJsonMissingPath('password')
            ->assertJsonMissingPath('data');

        $this->assertAuthenticatedAs($user);
    }

    public function test_the_email_is_trimmed_and_lowercased(): void
    {
        $this->user();

        $this->login('  A@Example.COM ')->assertOk();
    }

    public function test_the_password_is_stored_hashed(): void
    {
        $user = $this->user();

        $this->assertNotSame(UserFactory::PASSWORD, $user->password);
        $this->assertTrue(Hash::check(UserFactory::PASSWORD, $user->password));
    }

    public function test_the_session_id_changes_on_login(): void
    {
        $this->user();
        $this->startSession();
        $before = session()->getId();

        $this->login()->assertOk();

        $this->assertNotSame($before, session()->getId());
    }

    public function test_every_kind_of_failure_gets_the_same_message(): void
    {
        $this->user();
        User::factory()->create(['email' => 'nopassword@example.com', 'password' => null]);

        foreach ([
            ['a@example.com', 'wrong-password'],
            ['unknown@example.com', UserFactory::PASSWORD],
            ['nopassword@example.com', UserFactory::PASSWORD],
        ] as [$email, $password]) {
            $this->login($email, $password)
                ->assertStatus(422)
                ->assertJsonValidationErrors(['email' => 'These credentials do not match our records.']);
        }

        $this->assertGuest();
    }

    public function test_login_validates_its_input(): void
    {
        $this->postJson('/api/auth/login', [])
            ->assertStatus(422)->assertJsonValidationErrors(['email', 'password']);

        $this->postJson('/api/auth/login', ['email' => ['a@example.com'], 'password' => ['x']])
            ->assertStatus(422)->assertJsonValidationErrors(['email', 'password']);
    }

    // ---- no sign-up -----------------------------------------------------

    public function test_signing_in_with_an_unknown_email_creates_no_account(): void
    {
        $this->login('new@example.com')->assertStatus(422);

        $this->assertSame(0, User::count());
    }

    public function test_the_old_sign_up_endpoints_are_gone(): void
    {
        // Unknown addresses are locked like everything else: 401 for a guest.
        foreach (['/api/auth/otp/request', '/api/auth/otp/verify', '/api/auth/register'] as $path) {
            $this->postJson($path, ['email' => 'new@example.com', 'code' => '123456'])
                ->assertUnauthorized();
        }

        $this->assertSame(0, User::count());
    }

    // ---- limits ---------------------------------------------------------

    public function test_login_is_limited_to_five_a_minute_per_email(): void
    {
        $this->user();

        for ($i = 0; $i < 5; $i++) {
            $this->login('a@example.com', 'wrong-password')->assertStatus(422);
        }

        $this->login()->assertStatus(429);

        $this->travel(61)->seconds();
        $this->login()->assertOk();
    }

    public function test_one_address_cannot_lock_the_account_for_another(): void
    {
        $this->user();

        for ($i = 0; $i < 6; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])->login('a@example.com', 'wrong-password');
        }

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])->login()->assertOk();
    }

    public function test_login_is_limited_per_ip(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $this->login("user{$i}@example.com")->assertStatus(422);
        }

        $this->login('user21@example.com')->assertStatus(429);
    }

    // ---- remember me ----------------------------------------------------

    private function rememberCookie(): string
    {
        return Auth::guard('web')->getRecallerName();
    }

    public function test_remember_me_sets_a_thirty_day_cookie(): void
    {
        $user = $this->user();

        $response = $this->postJson('/api/auth/login', [
            'email' => 'a@example.com', 'password' => UserFactory::PASSWORD, 'remember' => true,
        ])->assertOk()->assertCookie($this->rememberCookie());

        $this->assertEqualsWithDelta(
            now()->addDays(30)->timestamp,
            $response->getCookie($this->rememberCookie())->getExpiresTime(),
            5,
        );
        $this->assertNotNull($user->fresh()->remember_token);
        $response->assertJsonMissingPath('remember_token');
    }

    public function test_without_remember_me_there_is_no_remember_cookie(): void
    {
        $this->user();

        $this->login()->assertOk()->assertCookieMissing($this->rememberCookie());

        $this->postJson('/api/auth/login', [
            'email' => 'a@example.com', 'password' => UserFactory::PASSWORD, 'remember' => false,
        ])->assertOk()->assertCookieMissing($this->rememberCookie());
    }

    public function test_the_remember_cookie_alone_signs_in_again_until_the_token_changes(): void
    {
        $user = $this->user();
        $user->forceFill(['remember_token' => 'the-first-token'])->save();
        $cookie = $user->id.'|the-first-token|'.Auth::guard('web')->hashPasswordForCookie($user->password);

        $this->withCredentials()->withCookie($this->rememberCookie(), $cookie)
            ->getJson('/api/me')->assertOk();

        $user->forceFill(['remember_token' => 'a-new-token'])->save();
        Auth::forgetGuards();
        $this->flushSession();

        $this->withCredentials()->withCookie($this->rememberCookie(), $cookie)
            ->getJson('/api/me')->assertUnauthorized();
    }

    public function test_remember_must_be_true_or_false(): void
    {
        $this->postJson('/api/auth/login', [
            'email' => 'a@example.com', 'password' => 'x', 'remember' => 'sometimes',
        ])->assertStatus(422)->assertJsonValidationErrors('remember');
    }

    // ---- me and logout --------------------------------------------------

    public function test_me_needs_a_login(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
        $this->get('/api/me')->assertUnauthorized();
    }

    public function test_me_returns_the_user(): void
    {
        $user = $this->user();

        $this->actingAs($user)->getJson('/api/me')
            ->assertOk()
            ->assertJson(['id' => $user->id, 'email' => 'a@example.com']);
    }

    public function test_me_never_exposes_internal_fields(): void
    {
        $this->actingAs($this->user())->getJson('/api/me')
            ->assertJsonMissingPath('password')
            ->assertJsonMissingPath('remember_token')
            ->assertJsonMissingPath('code_hash');
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs($this->user())->postJson('/api/auth/logout')->assertNoContent();

        $this->assertGuest();
    }

    public function test_logout_needs_a_login(): void
    {
        $this->postJson('/api/auth/logout')->assertUnauthorized();
    }

    public function test_the_full_flow_login_me_logout(): void
    {
        $this->user();

        $this->login()->assertOk();
        $this->getJson('/api/me')->assertOk()->assertJson(['email' => 'a@example.com']);
        $this->postJson('/api/auth/logout')->assertNoContent();
        $this->assertGuest();
    }
}
