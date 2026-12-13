<?php

namespace App\Models;

use App\Models\Concerns\HasLikesAndComments;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One Library work of a user: a logo, thumbnail or video with its one file. `user_id`, the file
 * columns and `featured_position` are not fillable on purpose: the owner is set by creating the
 * row through `$user->works()`, only the server's upload sets the file, and featuring has its
 * own limit, so a request cannot reach any of them.
 */
#[Fillable([
    'scope',
    'type',
    'title',
    'tagline',
    'duration',
])]
class Work extends Model
{
    use HasLikesAndComments;

    // The Library screens (`WorkFormView.vue`, `constants.js`) have the same lists and limits.
    public const SCOPES = ['client', 'personal'];

    public const TYPES = ['logo', 'thumbnail', 'video'];

    public const MAX_TITLE = 80;

    public const MAX_TAGLINE = 120;

    // File sizes in kilobytes, the unit of Laravel's `max` rule for files.
    public const MAX_IMAGE_KB = 10 * 1024;

    public const MAX_VIDEO_KB = 100 * 1024;

    public const MAX_FEATURED = 3;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'duration' => 'integer',
            'featured_position' => 'integer',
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
