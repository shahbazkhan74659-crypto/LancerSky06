<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One entry of a lead's timeline, written by the app. History is never edited, so there is no
 * `updated_at`. `lead_id` is set by creating the entry through `$lead->activities()`.
 */
#[Fillable(['type', 'text'])]
class LeadActivity extends Model
{
    // The table has only `created_at`.
    public const UPDATED_AT = null;

    public const TYPES = ['created', 'updated', 'status', 'note', 'followup', 'followup-done'];

    /**
     * @return BelongsTo<Lead, $this>
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
