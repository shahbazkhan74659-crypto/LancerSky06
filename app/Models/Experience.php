<?php

namespace App\Models;

use App\Enums\ExperienceType;
use App\Enums\FreelanceKind;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One experience of a user. What every type shares has its own column; what belongs to one
 * type only is in `details`. `user_id` is not fillable on purpose: the owner is set by
 * creating the row through `$user->experiences()`.
 */
#[Fillable([
    'type',
    'kind',
    'title',
    'company',
    'link',
    'location',
    'start_date',
    'end_date',
    'description',
    'about',
    'details',
])]
class Experience extends Model
{
    /** The most one user may have. */
    public const MAX_PER_USER = 15;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ExperienceType::class,
            'kind' => FreelanceKind::class,
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'details' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The pictures, in slot order. Only the gallery uses more than one slot.
     *
     * @return HasMany<ExperienceImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ExperienceImage::class)->orderBy('position');
    }
}
