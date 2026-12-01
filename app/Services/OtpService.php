<?php

namespace App\Services;

use App\Exceptions\OtpCooldownException;
use App\Models\OtpCode;
use Illuminate\Support\Facades\DB;

class OtpService
{
    public const EXPIRY_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    public const RESEND_COOLDOWN_SECONDS = 60;

    /**
     * Create a new 6-digit code for the email and return it.
     *
     * Only an HMAC of the code is stored, so the plain code exists only in the
     * return value (to be emailed). Any earlier unused code is invalidated.
     *
     * @throws OtpCooldownException when a code was issued less than 60 seconds ago
     */
    public function issue(string $email, ?string $ip = null): string
    {
        $email = $this->normalize($email);

        $latest = OtpCode::where('email', $email)->latest('id')->first();

        if ($latest) {
            $retryAfter = $latest->created_at->timestamp + self::RESEND_COOLDOWN_SECONDS - now()->timestamp;

            if ($retryAfter > 0) {
                throw new OtpCooldownException($retryAfter);
            }
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($email, $code, $ip) {
            OtpCode::where('email', $email)
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);

            OtpCode::create([
                'email' => $email,
                'code_hash' => $this->hash($code),
                'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
                'attempts' => 0,
                'ip' => $ip,
            ]);
        });

        return $code;
    }

    /**
     * Check a code. Returns true once, then the code is used up.
     *
     * Every try counts, right or wrong. After 5 tries the code is locked, even
     * for the right answer. Wrong, expired, used and locked all return false,
     * so the caller cannot tell them apart.
     */
    public function verify(string $email, string $code): bool
    {
        $email = $this->normalize($email);

        return DB::transaction(function () use ($email, $code) {
            $record = OtpCode::where('email', $email)
                ->whereNull('consumed_at')
                ->where('expires_at', '>', now())
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $record || $record->attempts >= self::MAX_ATTEMPTS) {
                return false;
            }

            $record->increment('attempts');

            if (! hash_equals($record->code_hash, $this->hash($code))) {
                return false;
            }

            $record->update(['consumed_at' => now()]);

            return true;
        });
    }

    private function hash(string $code): string
    {
        return hash_hmac('sha256', $code, config('app.key'));
    }

    private function normalize(string $email): string
    {
        return strtolower(trim($email));
    }
}
