<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A dated note a user wrote on a lead. `lead_id` is not fillable on purpose: it is set by
 * creating the note through `$lead->notes()`.
 */
#[Fillable(['kind', 'body'])]
class LeadNote extends Model
{
    public const MAX_KIND = 20;

    public const MAX_BODY = 500;

    /**
     * @return BelongsTo<Lead, $this>
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
