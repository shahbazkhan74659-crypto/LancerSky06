<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\PasswordResetVerification;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    /**
     * Sign in with email and password. This never creates an account.
     *
     * An unknown email, a wrong password and an account without a password all
     * get the same message.
     */
    public function store(LoginRequest $request, PasswordResetVerification $verification): UserResource
    {
        // "remember" is not a credential: it only decides whether to also set the
        // long-lived "remember me" cookie.
        if (! Auth::attempt($request->safe()->only(['email', 'password']), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        // A new session id at login, so an id planted before login is useless.
        $request->session()->regenerate();
        $verification->forget($request); // a pending password reset no longer applies

        return new UserResource(Auth::user());
    }

    public function destroy(Request $request): Response
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }
}
