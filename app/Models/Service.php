<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One service proposition of a user: what is offered, its key points and the message to copy
 * when contacting a client. `user_id` and `uses` are not fillable on purpose: the owner is set
 * by creating the row through `$user->services()`, and the copy count only changes through
 * the "copied" action.
 */
#[Fillable([
    'title',
    'summary',
    'tags',
    'description',
    'points',
    'solution',
    'hook',
    'pitch',
])]
class Service extends Model
{
    // The most each text may hold. The Services form (`serviceForm.js`) has the same limits.
    public const MAX_TITLE = 80;

    public const MAX_SUMMARY = 140;

    public const MAX_TAGS = 8;

    public const MAX_TAG = 40;

    public const MAX_DESCRIPTION = 300;

    public const MIN_POINTS = 4;

    public const MAX_POINTS = 6;

    public const MAX_POINT = 70;

    public const MAX_SOLUTION = 400;

    public const MAX_HOOK = 140;

    public const MAX_PITCH = 1000;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'points' => 'array',
            'uses' => 'integer',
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
