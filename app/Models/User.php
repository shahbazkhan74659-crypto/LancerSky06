<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['email'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * What a new password must satisfy. 72 is the most bcrypt reads, and it cannot take a NUL
     * character at all.
     *
     * @var array<int, string>
     */
    public const PASSWORD_RULES = ['required', 'string', 'min:10', 'max:72', 'not_regex:/\x00/'];

    /**
     * @return HasOne<Profile, $this>
     */
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * @return HasMany<Experience, $this>
     */
    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class);
    }

    /**
     * The user's services, oldest first (the order the Services page shows).
     *
     * @return HasMany<Service, $this>
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->oldest()->oldest('id');
    }

    /**
     * The user's leads and clients, newest first (the order the Clients page shows).
     *
     * @return HasMany<Lead, $this>
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class)->latest()->latest('id');
    }

    /**
     * The user's blog posts, newest post date first (the order the Blog page shows).
     *
     * @return HasMany<Post, $this>
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class)->latest('posted_on')->latest('id');
    }

    /**
     * The user's coding and web projects, newest start date first.
     *
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class)->latest('started_on')->latest('id');
    }

    /**
     * The user's Library works, newest first (the order the Library page shows).
     *
     * @return HasMany<Work, $this>
     */
    public function works(): HasMany
    {
        return $this->hasMany(Work::class)->latest()->latest('id');
    }

    /**
     * The user's daily tasks, in the order they were written.
     *
     * @return HasMany<DailyTask, $this>
     */
    public function dailyTasks(): HasMany
    {
        return $this->hasMany(DailyTask::class)->oldest()->oldest('id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
