<?php

use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\ClockController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DailyTaskController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ExperienceImageController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadNoteController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\WorkController;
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
        Route::get('clock', ClockController::class);
        Route::get('profile', [ProfileController::class, 'show']);
        // Save is a POST because the form is multipart (the photo file travels with it).
        Route::post('profile', [ProfileController::class, 'update']);
        Route::get('profile/photo', [ProfileController::class, 'photo']);

        // The signed-in user's own experiences. An id is digits only (18 at most, so it
        // always fits a PHP integer); anything else falls through to the 404 below.
        Route::controller(ExperienceController::class)->group(function () {
            Route::get('experiences', 'index');
            Route::post('experiences', 'store');
            Route::get('experiences/{experience}', 'show')->where('experience', '[0-9]{1,18}');
            Route::put('experiences/{experience}', 'update')->where('experience', '[0-9]{1,18}');
            Route::delete('experiences/{experience}', 'destroy')->where('experience', '[0-9]{1,18}');
        });

        // Their pictures, private to the owner.
        Route::controller(ExperienceImageController::class)->group(function () {
            $ids = ['experience' => '[0-9]{1,18}', 'image' => '[0-9]{1,18}'];

            Route::post('experiences/{experience}/images', 'store')->where('experience', $ids['experience']);
            Route::get('experiences/{experience}/images/{image}', 'show')->where($ids);
            Route::delete('experiences/{experience}/images/{image}', 'destroy')->where($ids);
        });

        // The signed-in user's own services, and the "pitch was copied" count. Ids are digits
        // only, as for experiences.
        Route::controller(ServiceController::class)->group(function () {
            Route::get('services', 'index');
            Route::post('services', 'store');
            Route::get('services/{service}', 'show')->where('service', '[0-9]{1,18}');
            Route::put('services/{service}', 'update')->where('service', '[0-9]{1,18}');
            Route::delete('services/{service}', 'destroy')->where('service', '[0-9]{1,18}');
            Route::post('services/{service}/use', 'use')->where('service', '[0-9]{1,18}');
        });

        // The signed-in user's own leads and clients. Ids are digits only, as above.
        Route::controller(LeadController::class)->group(function () {
            Route::get('leads', 'index');
            Route::post('leads', 'store');
            Route::get('leads/{lead}', 'show')->where('lead', '[0-9]{1,18}');
            Route::put('leads/{lead}', 'update')->where('lead', '[0-9]{1,18}');
            Route::delete('leads/{lead}', 'destroy')->where('lead', '[0-9]{1,18}');
            Route::patch('leads/{lead}/status', 'updateStatus')->where('lead', '[0-9]{1,18}');
            Route::put('leads/{lead}/follow-up', 'scheduleFollowUp')->where('lead', '[0-9]{1,18}');
            Route::post('leads/{lead}/follow-up/done', 'completeFollowUp')->where('lead', '[0-9]{1,18}');
        });
        Route::post('leads/{lead}/notes', [LeadNoteController::class, 'store'])->where('lead', '[0-9]{1,18}');

        // The signed-in user's own blog posts. Ids are digits only, as above.
        Route::controller(PostController::class)->group(function () {
            Route::get('posts', 'index');
            Route::post('posts', 'store');
            Route::get('posts/{post}', 'show')->where('post', '[0-9]{1,18}');
            Route::put('posts/{post}', 'update')->where('post', '[0-9]{1,18}');
            Route::delete('posts/{post}', 'destroy')->where('post', '[0-9]{1,18}');
            Route::get('posts/{post}/cover', 'cover')->where('post', '[0-9]{1,18}');
        });

        // The signed-in user's own projects. Ids are digits only, as above. A change that carries
        // a screenshot is sent as a POST with `_method=PUT`.
        Route::controller(ProjectController::class)->group(function () {
            Route::get('projects', 'index');
            Route::post('projects', 'store');
            Route::get('projects/{project}', 'show')->where('project', '[0-9]{1,18}');
            Route::put('projects/{project}', 'update')->where('project', '[0-9]{1,18}');
            Route::delete('projects/{project}', 'destroy')->where('project', '[0-9]{1,18}');
            Route::patch('projects/{project}/status', 'updateStatus')->where('project', '[0-9]{1,18}');
            Route::put('projects/{project}/featured', 'feature')->where('project', '[0-9]{1,18}');
            Route::get('projects/{project}/cover', 'cover')->where('project', '[0-9]{1,18}');
        });

        // The signed-in user's own Library works. Ids are digits only, as above. A change that
        // carries a file is sent as a POST with `_method=PUT`.
        Route::controller(WorkController::class)->group(function () {
            Route::get('works', 'index');
            Route::post('works', 'store');
            Route::get('works/{work}', 'show')->where('work', '[0-9]{1,18}');
            Route::put('works/{work}', 'update')->where('work', '[0-9]{1,18}');
            Route::delete('works/{work}', 'destroy')->where('work', '[0-9]{1,18}');
            Route::put('works/{work}/featured', 'feature')->where('work', '[0-9]{1,18}');
            Route::get('works/{work}/file', 'file')->where('work', '[0-9]{1,18}');
        });

        // The signed-in user's tasks for today. Listing them also deletes the expired ones.
        Route::controller(DailyTaskController::class)->group(function () {
            Route::get('daily-tasks', 'index');
            Route::post('daily-tasks', 'store');
            Route::put('daily-tasks/{task}', 'update')->where('task', '[0-9]{1,18}');
            Route::delete('daily-tasks/{task}', 'destroy')->where('task', '[0-9]{1,18}');
        });

        // Likes and comments, the same for the user's own works, posts and projects. Visitors'
        // come when pages are public.
        foreach (['work', 'post', 'project'] as $thing) {
            Route::prefix("{$thing}s/{{$thing}}")->where([$thing => '[0-9]{1,18}', 'comment' => '[0-9]{1,18}'])->group(function () {
                Route::get('likes', [LikeController::class, 'show']);
                Route::post('likes', [LikeController::class, 'store']);
                Route::delete('likes', [LikeController::class, 'destroy']);
                Route::get('comments', [CommentController::class, 'index']);
                Route::post('comments', [CommentController::class, 'store']);
                Route::delete('comments/{comment}', [CommentController::class, 'destroy']);
            });
        }

        // The header bell: the signed-in user's notifications, and marking them all read.
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::post('notifications/read', [NotificationController::class, 'markRead']);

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
