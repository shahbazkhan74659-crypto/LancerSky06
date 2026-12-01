<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\OtpCooldownException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyResetCodeRequest;
use App\Http\Resources\UserResource;
use App\Mail\OtpMail;
use App\Models\OtpCode;
use App\Models\User;
use App\Services\OtpService;
use App\Services\PasswordResetVerification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * "Forgot password", in steps:
 *   forgot   -> email a code
 *   verify   -> check the code and remember that in the session
 *   then either continueWithoutReset (sign in) or reset (set a new password)
 */
class PasswordResetController extends Controller
{
    private const EXPIRED = 'Your verification has expired. Please start again.';

    public function __construct(private PasswordResetVerification $verification) {}

    /**
     * Email a code to an account.
     *
     * The owner's choice: an unknown email is told so. That means anyone can test
     * whether an address has an account; the rate limits slow that down.
     */
    public function forgot(ForgotPasswordRequest $request, OtpService $otp): JsonResponse
    {
        $email = $request->validated('email');

        if (! User::where('email', $email)->exists()) {
            throw ValidationException::withMessages(['email' => 'No account uses this email.']);
        }

        $this->verification->forget($request);

        try {
            $code = $otp->issue($email, $request->ip());
        } catch (OtpCooldownException $e) {
            return response()
                ->json(['message' => $e->getMessage(), 'retry_after' => $e->retryAfter], 429)
                ->header('Retry-After', $e->retryAfter);
        }

        try {
            Mail::to($email)->send(new OtpMail($code));
        } catch (Throwable $e) {
            report($e);

            // Nobody received this code, so it must not start the resend cooldown.
            OtpCode::where('email', $email)->whereNull('consumed_at')->delete();

            return response()->json(['message' => 'We could not send the email. Please try again shortly.'], 503);
        }

        return response()->json([
            'message' => 'A verification code has been sent to your email.',
            'expires_in' => OtpService::EXPIRY_MINUTES * 60,
            'resend_after' => OtpService::RESEND_COOLDOWN_SECONDS,
        ]);
    }

    /**
     * Check the code. A good one does not sign in yet; it only unlocks the two
     * choices that follow, for this browser and for a few minutes.
     */
    public function verify(VerifyResetCodeRequest $request, OtpService $otp): JsonResponse
    {
        $email = $request->validated('email');

        // Not inside a transaction of our own: throwing afterwards would roll
        // back the attempt that was just counted.
        $codeIsGood = $otp->verify($email, $request->validated('code'));
        $user = $codeIsGood ? User::where('email', $email)->first() : null;

        if ($user === null) {
            throw ValidationException::withMessages(['code' => 'The code is invalid or has expired.']);
        }

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save(); // the code proved the email
        }

        // A new session id, so an id planted beforehand never holds the verification.
        $request->session()->regenerate();
        $this->verification->store($request, $user);

        return response()->json([
            'message' => 'Verification successful.',
            'expires_in' => PasswordResetVerification::MINUTES * 60,
        ]);
    }

    /** "Go to Home": sign in with the verification and keep the password. */
    public function continueWithoutReset(Request $request): UserResource
    {
        $user = $this->verifiedUser($request);

        Auth::login($user);
        $request->session()->regenerate();
        $this->verification->forget($request);

        return new UserResource($user);
    }

    /**
     * Set the new password. Every existing session and "remember me" cookie of
     * that user ends; they sign in again with the new password.
     */
    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        $user = $this->verifiedUser($request);
        $password = $request->validated('password');

        $this->verification->forget($request);

        // If this browser is signed in as that user, sign it out as well;
        // otherwise its session would be saved again after the delete below.
        if ($request->user()?->is($user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        DB::transaction(function () use ($user, $password) {
            $user->forceFill([
                'password' => $password, // hashed by the model's cast
                'remember_token' => Str::random(60), // old remember cookies stop working
            ])->save();

            DB::table(config('session.table'))->where('user_id', $user->id)->delete();
        });

        return response()->json(['message' => 'Your password has been changed. Sign in with the new password.']);
    }

    private function verifiedUser(Request $request): User
    {
        return $this->verification->user($request) ?? abort(403, self::EXPIRED);
    }
}
