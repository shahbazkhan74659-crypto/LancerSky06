<?php

namespace App\Models;

use App\Models\Concerns\HasLikesAndComments;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One blog post of a user, written in Markdown. `user_id` and `cover_path` are not fillable on
 * purpose: the owner is set by creating the row through `$user->posts()`, and only the server's
 * image upload sets the cover's path, so a request cannot point a post at another file.
 */
#[Fillable([
    'title',
    'subtitle',
    'excerpt',
    'body',
    'section',
    'status',
    'posted_on',
    'tags',
    'metric',
])]
class Post extends Model
{
    use HasLikesAndComments;

    // The Blog screens (`constants.js`, `PostFormView.vue`) have the same lists.
    public const SECTIONS = ['case', 'tech', 'ops'];

    public const STATUSES = ['draft', 'published'];

    // The most each text may hold. The post form (`PostFormView.vue`) has the same limits.
    public const MAX_TITLE = 120;

    public const MAX_SUBTITLE = 180;

    public const MAX_EXCERPT = 160;

    public const MAX_BODY = 20000;

    public const MAX_TAGS = 6;

    public const MAX_TAG = 40;

    public const MAX_METRIC = 40;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'posted_on' => 'date',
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
