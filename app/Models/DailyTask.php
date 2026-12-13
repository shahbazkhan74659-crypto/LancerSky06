<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One task of a user for one day. `user_id` and `task_date` are not fillable on purpose: the
 * owner is set by creating the row through the user, and the server decides which day it is,
 * so a request cannot put a task on another day.
 */
#[Fillable(['text', 'is_done'])]
class DailyTask extends Model
{
    public const MAX_TEXT = 200;

    // A task's day is the day in India; the app itself runs on UTC.
    public const TIMEZONE = 'Asia/Kolkata';

    /** The day it is in India now, as YYYY-MM-DD. */
    public static function today(): string
    {
        return now(self::TIMEZONE)->toDateString();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'task_date' => 'date',
            'is_done' => 'boolean',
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
