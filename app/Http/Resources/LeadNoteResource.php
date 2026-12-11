<?php

namespace App\Http\Resources;

use App\Models\LeadNote;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A dated note on a lead.
 *
 * @mixin LeadNote
 */
class LeadNoteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'at' => $this->created_at->toIso8601String(),
            'kind' => $this->kind,
            'text' => $this->body,
        ];
    }
}
