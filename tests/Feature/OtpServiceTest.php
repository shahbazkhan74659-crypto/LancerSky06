<?php

namespace Tests\Feature;

use App\Exceptions\OtpCooldownException;
use App\Models\OtpCode;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtpServiceTest extends TestCase
{
    use RefreshDatabase;

    private OtpService $otp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->otp = new OtpService;
    }

    public function test_issue_returns_a_six_digit_code_and_stores_only_a_hash(): void
    {
        $code = $this->otp->issue('a@example.com', '127.0.0.1');

        $this->assertMatchesRegularExpression('/^\d{6}$/', $code);

        $record = OtpCode::first();
        $this->assertSame('a@example.com', $record->email);
        $this->assertSame('127.0.0.1', $record->ip);
        $this->assertNotSame($code, $record->code_hash);
        $this->assertSame(hash_hmac('sha256', $code, config('app.key')), $record->code_hash);
        $this->assertSame(0, $record->attempts);
        $this->assertEqualsWithDelta(
            now()->addMinutes(10)->timestamp,
            $record->expires_at->timestamp,
            2,
        );
    }

    public function test_the_correct_code_verifies_once_and_cannot_be_reused(): void
    {
        $code = $this->otp->issue('a@example.com');

        $this->assertTrue($this->otp->verify('a@example.com', $code));
        $this->assertNotNull(OtpCode::first()->consumed_at);
        $this->assertFalse($this->otp->verify('a@example.com', $code));
    }

    public function test_email_is_trimmed_and_case_insensitive(): void
    {
        $code = $this->otp->issue('  A@Example.COM ');

        $this->assertSame('a@example.com', OtpCode::first()->email);
        $this->assertTrue($this->otp->verify('a@EXAMPLE.com', $code));
    }

    public function test_a_wrong_code_fails_and_counts_an_attempt(): void
    {
        $code = $this->otp->issue('a@example.com');
        $wrong = $code === '000000' ? '000001' : '000000';

        $this->assertFalse($this->otp->verify('a@example.com', $wrong));
        $this->assertSame(1, OtpCode::first()->attempts);
        $this->assertNull(OtpCode::first()->consumed_at);

        $this->assertTrue($this->otp->verify('a@example.com', $code));
    }

    public function test_the_code_locks_after_five_wrong_attempts_even_for_the_right_code(): void
    {
        $code = $this->otp->issue('a@example.com');
        $wrong = $code === '000000' ? '000001' : '000000';

        for ($i = 0; $i < 5; $i++) {
            $this->assertFalse($this->otp->verify('a@example.com', $wrong));
        }

        $this->assertFalse($this->otp->verify('a@example.com', $code));
        $this->assertSame(5, OtpCode::first()->attempts);
    }

    public function test_an_expired_code_fails_without_counting_an_attempt(): void
    {
        $code = $this->otp->issue('a@example.com');

        $this->travel(11)->minutes();

        $this->assertFalse($this->otp->verify('a@example.com', $code));
        $this->assertSame(0, OtpCode::first()->attempts);
    }

    public function test_a_code_is_still_valid_just_before_expiry(): void
    {
        $code = $this->otp->issue('a@example.com');

        $this->travel(9)->minutes();

        $this->assertTrue($this->otp->verify('a@example.com', $code));
    }

    public function test_verifying_an_unknown_email_fails(): void
    {
        $this->assertFalse($this->otp->verify('nobody@example.com', '123456'));
    }

    public function test_a_code_for_one_email_does_not_work_for_another(): void
    {
        $code = $this->otp->issue('a@example.com');

        $this->assertFalse($this->otp->verify('b@example.com', $code));
    }

    public function test_requesting_again_within_sixty_seconds_is_refused(): void
    {
        $this->otp->issue('a@example.com');

        $this->travel(30)->seconds();

        try {
            $this->otp->issue('a@example.com');
            $this->fail('Expected the resend cooldown to refuse a second code.');
        } catch (OtpCooldownException $e) {
            $this->assertSame(30, $e->retryAfter);
        }

        $this->assertSame(1, OtpCode::count());
    }

    public function test_the_cooldown_is_per_email(): void
    {
        $this->otp->issue('a@example.com');

        $this->assertMatchesRegularExpression('/^\d{6}$/', $this->otp->issue('b@example.com'));
    }

    public function test_a_new_code_after_the_cooldown_replaces_the_old_one(): void
    {
        $first = $this->otp->issue('a@example.com');

        $this->travel(61)->seconds();

        $second = $this->otp->issue('a@example.com');

        $this->assertSame(2, OtpCode::count());

        if ($first !== $second) {
            $this->assertFalse($this->otp->verify('a@example.com', $first));
        }

        $this->assertTrue($this->otp->verify('a@example.com', $second));
    }
}
