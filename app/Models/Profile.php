<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\Rule;

/**
 * The public side of an account: name, place, availability, skills and bio. One row per
 * user (`user_id` is unique). Saving it from the Edit profile page is not built yet.
 * `user_id` and `photo_path` are not fillable on purpose: the owner of the row is set by
 * the relation, and the photo path only by the upload code.
 */
#[Fillable([
    'name',
    'city',
    'state',
    'availability',
    'work_type',
    'portfolio_url',
    'bio',
    'territory_focus',
    'primary_stack',
    'billing',
    'response_time',
    'skills',
    'primary_skills',
])]
class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    public const AVAILABILITIES = ['available', 'busy', 'unavailable'];

    /** Characters, not words; the column is `text`, so the database itself has no limit. */
    public const MAX_BIO = 100000;

    public const MAX_SKILLS = 15;

    public const MAX_PRIMARY_SKILLS = 3;

    /** How many experiences the Profile page may show. */
    public const MAX_SHOWN_EXPERIENCES = 3;

    /**
     * What a profile must satisfy, for the Artisan command now and the save endpoint later.
     * `$skills` is the skill list being saved, because a primary skill must be one of them.
     *
     * @param  array<int, string>  $skills
     * @return array<string, mixed>
     */
    public static function rules(array $skills = []): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'city' => ['required', 'string', 'max:60'],
            'state' => ['required', 'string', 'max:60'],
            'availability' => ['sometimes', Rule::in(self::AVAILABILITIES)],
            'work_type' => ['nullable', 'string', 'max:40'],
            'portfolio_url' => ['nullable', 'url:http,https', 'max:2048'],
            'bio' => ['nullable', 'string', 'max:'.self::MAX_BIO],
            'territory_focus' => ['nullable', 'string', 'max:40'],
            'primary_stack' => ['nullable', 'string', 'max:40'],
            'billing' => ['nullable', 'string', 'max:40'],
            'response_time' => ['nullable', 'string', 'max:40'],
            'skills' => ['sometimes', 'array', 'max:'.self::MAX_SKILLS],
            'skills.*' => ['string', 'max:40', 'distinct:ignore_case'],
            'primary_skills' => ['sometimes', 'array', 'max:'.self::MAX_PRIMARY_SKILLS],
            'primary_skills.*' => ['string', 'distinct:ignore_case', Rule::in($skills)],
        ];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'primary_skills' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
