<?php

namespace App\Models\Concerns;

use App\Models\Comment;
use App\Models\Like;
use App\Notifications\CommentAdded;
use App\Notifications\ThingLiked;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\DatabaseNotification;

/**
 * For a model people can like and comment on. No foreign key can point at two tables, so the
 * likes and comments are deleted here when the model is deleted (through the model: a delete
 * made straight on a query does not come through here).
 */
trait HasLikesAndComments
{
    public static function bootHasLikesAndComments(): void
    {
        static::deleted(function (Model $model) {
            $model->likes()->delete();
            $model->comments()->delete();
            DatabaseNotification::query()
                ->whereIn('type', [ThingLiked::class, CommentAdded::class])
                ->where('data->thing_type', $model->getMorphClass())
                ->where('data->thing_id', $model->getKey())
                ->delete();
        });
    }

    /**
     * @return MorphMany<Like, $this>
     */
    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    /**
     * Comments and replies, newest first.
     *
     * @return MorphMany<Comment, $this>
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')->latest()->latest('id');
    }
}
