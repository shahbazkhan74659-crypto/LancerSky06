<?php

use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\MeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Everything is locked behind login unless it is listed as public here:
// the sign-in screens ("/login"), signing in and resetting a forgotten password.
// There is no sign-up: accounts are made with `php artisan user:password`.
// tests/Feature/AppShellTest.php fails if a new route is left open.
Route::view('login', 'app')->name('signin');

Route::view('/', 'app')->middleware('auth')->name('home');

// JSON endpoints for the Vue app. They live here (not in routes/api.php) so the
// session and CSRF middleware apply.
Route::prefix('api')->group(function () {
    Route::post('auth/login', [SessionController::class, 'store'])->middleware('throttle:login');
    Route::post('auth/password/forgot', [PasswordResetController::class, 'forgot'])->middleware('throttle:password-forgot');
    Route::post('auth/password/verify', [PasswordResetController::class, 'verify'])->middleware('throttle:password-verify');
    // Public, but each refuses unless this session has just verified a code.
    Route::post('auth/password/continue', [PasswordResetController::class, 'continueWithoutReset']);
    Route::post('auth/password/reset', [PasswordResetController::class, 'reset']);

    Route::middleware('auth')->group(function () {
        Route::post('auth/logout', [SessionController::class, 'destroy']);
        Route::get('me', MeController::class);
        Route::get('profile', [ProfileController::class, 'show']);
        // Save is a POST because the form is multipart (the photo file travels with it).
        Route::post('profile', [ProfileController::class, 'update']);
        Route::get('profile/photo', [ProfileController::class, 'photo']);

        // Keep this last in the group. An unknown API address answers 401 to
        // guests, like every other locked address, and 404 once signed in.
        Route::any('{unknown?}', fn () => abort(404))->where('unknown', '.*');
    });
});

// Every other page of the Vue app, current and future, serves the same shell to signed-in
// users only; guests are sent to "/login". A new page only needs a route in
// resources/js/router/index.js. Keep this last. "api/..." is handled above.
Route::view('{page}', 'app')
    ->middleware('auth')
    ->where('page', '(?!api(?:/|$)).*');
