<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * Remembers that this browser proved it can read a user's email, by entering the
 * reset code. It lives only in the server-side session, so the browser cannot
 * make one up. It lasts a few minutes and is forgotten once it has been used.
 */
class PasswordResetVerification
{
    public const MINUTES = 10;

    private const KEY = 'password_reset';

    public function store(Request $request, User $user): void
    {
        $request->session()->put(self::KEY, [
            'user_id' => $user->id,
            'expires_at' => now()->addMinutes(self::MINUTES)->timestamp,
        ]);
    }

    /** The verified user, or null when there is no verification or it has expired. */
    public function user(Request $request): ?User
    {
        $verification = $request->session()->get(self::KEY);

        if ($verification === null) {
            return null;
        }

        if ($verification['expires_at'] <= now()->timestamp) {
            $this->forget($request);

            return null;
        }

        return User::find($verification['user_id']);
    }

    public function forget(Request $request): void
    {
        $request->session()->forget(self::KEY);
    }
}
