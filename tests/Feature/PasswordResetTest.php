<?php

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Models\OtpCode;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_PASSWORD = 'a-brand-new-password';

    private const EXPIRED = 'Your verification has expired. Please start again.';

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    private function user(): User
    {
        return User::factory()->create(['email' => 'a@example.com']);
    }

    private function forgot(string $email = 'a@example.com'): TestResponse
    {
        return $this->postJson('/api/auth/password/forgot', ['email' => $email]);
    }

    private function verify(string $code, string $email = 'a@example.com'): TestResponse
    {
        return $this->postJson('/api/auth/password/verify', ['email' => $email, 'code' => $code]);
    }

    private function continueWithoutReset(): TestResponse
    {
        return $this->postJson('/api/auth/password/continue');
    }

    private function reset(array $overrides = []): TestResponse
    {
        return $this->postJson('/api/auth/password/reset', array_merge([
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ], $overrides));
    }

    /** Ask for a code through the API and return the plain code from the sent mail. */
    private function codeFor(string $email = 'a@example.com'): string
    {
        $this->forgot($email)->assertOk();

        $code = null;
        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        return $code;
    }

    private function verified(): User
    {
        $user = $this->user();
        $this->verify($this->codeFor())->assertOk();

        return $user;
    }

    private function wrongCode(string $code): string
    {
        return $code === '000000' ? '000001' : '000000';
    }

    private function assertPasswordUnchanged(User $user): void
    {
        $this->assertTrue(Hash::check(UserFactory::PASSWORD, $user->fresh()->password));
    }

    private function assertNothingUnlocked(): void
    {
        $this->continueWithoutReset()->assertForbidden()->assertJson(['message' => self::EXPIRED]);
        $this->reset()->assertForbidden()->assertJson(['message' => self::EXPIRED]);
        $this->assertGuest();
    }

    // ---- forgot ---------------------------------------------------------

    public function test_a_known_email_gets_a_code_and_only_a_hash_is_stored(): void
    {
        $this->user();

        $this->forgot('  A@Example.COM ')->assertOk()->assertJson(['expires_in' => 600, 'resend_after' => 60]);

        Mail::assertSent(OtpMail::class, fn (OtpMail $m) => $m->hasTo('a@example.com'));
        $this->assertNotSame(Mail::sent(OtpMail::class)->first()->code, OtpCode::first()->code_hash);
    }

    public function test_an_unknown_email_is_told_so_and_nothing_happens(): void
    {
        $this->forgot('stranger@example.com')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email' => 'No account uses this email.']);

        Mail::assertNothingSent();
        $this->assertSame(0, OtpCode::count());
        $this->assertSame(0, User::count());
    }

    public function test_a_second_request_within_a_minute_gets_429_with_retry_after(): void
    {
        $this->user();
        $this->forgot()->assertOk();
        $this->travel(20)->seconds();

        $this->forgot()
            ->assertStatus(429)
            ->assertJson(['retry_after' => 40])
            ->assertHeader('Retry-After', 40);

        Mail::assertSent(OtpMail::class, 1);
    }

    public function test_a_mail_failure_returns_503_and_allows_an_immediate_retry(): void
    {
        $this->user();
        Mail::shouldReceive('to->send')->twice()->andThrow(new \RuntimeException('smtp down'));

        foreach ([1, 2] as $try) {
            $this->forgot()
                ->assertStatus(503)
                ->assertJson(['message' => 'We could not send the email. Please try again shortly.']);
        }

        $this->assertSame(0, OtpCode::count());
    }

    public function test_forgot_validates_the_email(): void
    {
        $this->forgot('not-an-email')->assertStatus(422)->assertJsonValidationErrors('email');

        Mail::assertNothingSent();
    }

    public function test_forgot_is_limited_to_five_an_hour_per_email(): void
    {
        $this->user();

        for ($i = 0; $i < 5; $i++) {
            $this->forgot()->assertOk();
            $this->travel(61)->seconds();
        }

        $this->forgot()->assertStatus(429)->assertJsonMissingPath('retry_after');
    }

    public function test_forgot_is_limited_to_twenty_an_hour_per_ip(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $this->forgot("user{$i}@example.com")->assertStatus(422);
        }

        $this->forgot('user21@example.com')->assertStatus(429);
    }

    // ---- verify ---------------------------------------------------------

    public function test_the_right_code_verifies_without_signing_in(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'a@example.com']);
        $code = $this->codeFor();
        $this->startSession();
        $before = session()->getId();

        $this->verify($code)->assertOk()->assertJson(['expires_in' => 600]);

        $this->assertGuest();
        $this->assertNotSame($before, session()->getId());
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertPasswordUnchanged($user);
    }

    public function test_a_wrong_code_unlocks_nothing(): void
    {
        $user = $this->user();
        $code = $this->codeFor();

        $this->verify($this->wrongCode($code))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['code' => 'The code is invalid or has expired.']);

        $this->assertSame(1, OtpCode::first()->attempts);
        $this->assertNothingUnlocked();
        $this->assertPasswordUnchanged($user);
    }

    public function test_an_expired_code_is_rejected(): void
    {
        $this->user();
        $code = $this->codeFor();
        $this->travel(11)->minutes();

        $this->verify($code)->assertStatus(422)->assertJsonValidationErrors('code');
        $this->assertNothingUnlocked();
    }

    public function test_a_code_locks_after_five_wrong_tries(): void
    {
        $this->user();
        $code = $this->codeFor();

        for ($i = 0; $i < 5; $i++) {
            $this->verify($this->wrongCode($code))->assertStatus(422);
        }

        $this->verify($code)->assertStatus(422);
        $this->assertNothingUnlocked();
    }

    public function test_a_code_cannot_be_used_twice(): void
    {
        $this->user();
        $code = $this->codeFor();

        $this->verify($code)->assertOk();
        $this->verify($code)->assertStatus(422);
    }

    public function test_verify_is_limited_per_email(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->verify('123456')->assertStatus(422);
        }

        $this->verify('123456')->assertStatus(429);
    }

    public function test_verify_is_limited_per_ip(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $this->verify('123456', "user{$i}@example.com")->assertStatus(422);
        }

        $this->verify('123456', 'user21@example.com')->assertStatus(429);
    }

    // ---- without a verification -----------------------------------------

    public function test_nothing_is_possible_without_a_verification(): void
    {
        $user = $this->user();

        // Naming the user in the request changes nothing.
        $this->reset(['email' => 'a@example.com', 'user_id' => $user->id])->assertForbidden();
        $this->assertNothingUnlocked();
        $this->assertPasswordUnchanged($user);
    }

    public function test_a_verification_expires_after_ten_minutes(): void
    {
        $user = $this->verified();
        $this->travel(11)->minutes();

        $this->assertNothingUnlocked();
        $this->assertPasswordUnchanged($user);
    }

    public function test_asking_for_a_new_code_clears_the_verification(): void
    {
        $this->verified();
        $this->travel(61)->seconds();
        $this->forgot()->assertOk();

        $this->assertNothingUnlocked();
    }

    public function test_signing_in_clears_the_verification(): void
    {
        $this->verified();
        $this->postJson('/api/auth/login', ['email' => 'a@example.com', 'password' => UserFactory::PASSWORD])->assertOk();

        $this->reset()->assertForbidden();
    }

    // ---- go to home -----------------------------------------------------

    public function test_continuing_signs_in_and_keeps_the_password(): void
    {
        $user = $this->verified();

        $this->continueWithoutReset()
            ->assertOk()
            ->assertJson(['id' => $user->id, 'email' => 'a@example.com'])
            ->assertJsonMissingPath('password');

        $this->assertAuthenticatedAs($user);
        $this->assertPasswordUnchanged($user);
    }

    public function test_a_verification_cannot_be_used_after_continuing(): void
    {
        $this->verified();
        $this->continueWithoutReset()->assertOk();

        $this->continueWithoutReset()->assertForbidden();
        $this->reset()->assertForbidden();
    }

    // ---- reset ----------------------------------------------------------

    public function test_a_verified_user_can_set_a_new_password(): void
    {
        $user = $this->verified();

        $this->reset()->assertOk();

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $user->fresh()->password));
        $this->assertGuest(); // a reset does not sign in

        $this->postJson('/api/auth/login', ['email' => 'a@example.com', 'password' => UserFactory::PASSWORD])
            ->assertStatus(422);
        $this->postJson('/api/auth/login', ['email' => 'a@example.com', 'password' => self::NEW_PASSWORD])
            ->assertOk();
    }

    public function test_a_reset_replaces_the_remember_token(): void
    {
        $user = $this->verified();
        $user->forceFill(['remember_token' => 'token-before-reset'])->save();

        $this->reset()->assertOk();

        $this->assertNotSame('token-before-reset', $user->fresh()->remember_token);
        $this->assertSame(60, strlen($user->fresh()->remember_token));
    }

    public function test_a_reset_gives_a_first_password_to_an_account_without_one(): void
    {
        $user = User::factory()->create(['email' => 'a@example.com', 'password' => null]);
        $this->verify($this->codeFor())->assertOk();

        $this->reset()->assertOk();

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $user->fresh()->password));
    }

    public function test_a_verification_cannot_be_used_after_a_reset(): void
    {
        $this->verified();
        $this->reset()->assertOk();

        $this->assertNothingUnlocked();
    }

    public function test_a_bad_password_is_rejected_and_the_verification_stays(): void
    {
        $user = $this->verified();

        foreach ([
            ['password' => 'short', 'password_confirmation' => 'short'],
            ['password' => str_repeat('a', 73), 'password_confirmation' => str_repeat('a', 73)],
            ['password_confirmation' => 'something-different'],
        ] as $bad) {
            $this->reset($bad)->assertStatus(422)->assertJsonValidationErrors('password');
        }

        $this->assertPasswordUnchanged($user);
        $this->reset()->assertOk();
    }

    public function test_a_reset_ends_that_users_sessions_only(): void
    {
        $user = $this->verified();
        $other = User::factory()->create();

        foreach (['mine-1' => $user->id, 'mine-2' => $user->id, 'theirs' => $other->id] as $id => $userId) {
            DB::table('sessions')->insert(['id' => $id, 'user_id' => $userId, 'payload' => '', 'last_activity' => time()]);
        }

        $this->reset()->assertOk();

        $this->assertSame(['theirs'], DB::table('sessions')->pluck('id')->all());
    }
}
