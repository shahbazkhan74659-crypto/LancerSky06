<?php

namespace App\Http\Resources;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A lead in the shape the Clients screens use. Empty text is '' as the form expects, and the
 * assessment answers are sent flat. `user_id` is not included.
 *
 * @mixin Lead
 */
class LeadResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $assessment = $this->assessment ?? [];

        return [
            'id' => $this->id,
            'code' => sprintf('LD-%03d', $this->number),
            'name' => $this->name,
            'category' => $this->category,
            'city' => $this->city,
            'address' => $this->address ?? '',
            'contact' => $this->contact ?? '',
            'role' => $this->role ?? '',
            'phone' => $this->phone ?? '',
            'whatsapp' => $this->whatsapp ?? '',
            'email' => $this->email ?? '',
            'website' => $this->website ?? '',
            'social' => $this->social ?? '',
            'needs' => $this->needs ?? [],
            'description' => $this->description ?? '',
            'value' => $this->value,
            'persona' => $assessment['persona'] ?? '',
            'personaNote' => $assessment['personaNote'] ?? '',
            'scope' => $assessment['scope'] ?? '',
            'scopeNote' => $assessment['scopeNote'] ?? '',
            'score' => $assessment['score'] ?? null,
            'scoreNote' => $assessment['scoreNote'] ?? '',
            'status' => $this->status,
            'priority' => $this->priority,
            'followUp' => $this->follow_up_on?->format('Y-m-d'),
            'followUpNote' => $this->follow_up_note ?? '',
            'createdAt' => $this->created_at->toIso8601String(),
            'updatedAt' => $this->updated_at->toIso8601String(),
            'notes' => LeadNoteResource::collection($this->whenLoaded('notes')),
            'activity' => LeadActivityResource::collection($this->whenLoaded('activities')),
        ];
    }
}
