<?php

namespace App\Models;

use App\Models\Concerns\HasLikesAndComments;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One coding or web project of a user. `user_id`, `cover_path` and `is_featured` are not
 * fillable on purpose: the owner is set by creating the row through the user, only the server's
 * upload sets the screenshot, and featuring must clear the old featured project first (and
 * store null, never false), so a request cannot reach any of them.
 */
#[Fillable([
    'title',
    'summary',
    'body',
    'type',
    'status',
    'tags',
    'started_on',
    'ended_on',
    'live_url',
    'source_url',
])]
class Project extends Model
{
    use HasLikesAndComments;

    // The Projects screens (`ProjectFormView.vue`, `constants.js`) have the same lists and limits.
    public const TYPES = ['website', 'app', 'seo', 'design'];

    public const STATUSES = ['progress', 'live', 'archived'];

    public const MAX_TITLE = 80;

    public const MAX_SUMMARY = 300;

    public const MAX_BODY = 20000;

    public const MAX_TAGS = 8;

    public const MAX_TAG = 40;

    public const MAX_URL = 2048;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'started_on' => 'date',
            'ended_on' => 'date',
            'is_featured' => 'boolean',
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
