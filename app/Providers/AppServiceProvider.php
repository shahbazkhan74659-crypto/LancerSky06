<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Work;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\DevCommands;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Return resources as plain objects, not wrapped in {"data": ...}.
        JsonResource::withoutWrapping();

        // The names kept in the `likeable_type` and `commentable_type` columns, so a renamed
        // class does not orphan the rows.
        Relation::morphMap(['work' => Work::class, 'post' => Post::class, 'project' => Project::class]);

        // `composer run dev` also runs the scheduler, so the reminders and the expiry fire locally.
        DevCommands::artisan('schedule:work', 'scheduler');

        // Signing in: 5 a minute per email from one IP, 20 per 15 minutes per IP.
        // The email limit includes the IP, so a stranger guessing from elsewhere
        // does not lock the owner out.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('login-email:'.$this->emailKey($request).'|'.$request->ip()),
            Limit::perMinutes(15, 20)->by('login-ip:'.$request->ip()),
        ]);

        // Asking for reset codes: 5 an hour per email, 20 an hour per IP.
        RateLimiter::for('password-forgot', fn (Request $request) => [
            Limit::perHour(5)->by('password-forgot-email:'.$this->emailKey($request)),
            Limit::perHour(20)->by('password-forgot-ip:'.$request->ip()),
        ]);

        // Trying reset codes: 10 an hour per email, 20 per 15 minutes per IP. Each
        // code also locks itself after 5 wrong tries (see OtpService).
        RateLimiter::for('password-verify', fn (Request $request) => [
            Limit::perHour(10)->by('password-verify-email:'.$this->emailKey($request)),
            Limit::perMinutes(15, 20)->by('password-verify-ip:'.$request->ip()),
        ]);
    }

    private function emailKey(Request $request): string
    {
        $email = $request->input('email');

        return is_string($email) ? strtolower(trim($email)) : '';
    }
}
