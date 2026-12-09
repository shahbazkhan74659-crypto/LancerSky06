<?php

namespace App\Http\Resources;

use App\Enums\ExperienceType;
use App\Enums\ImagePurpose;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * An experience in the shape of the Add / Edit form: the shared fields, then the type's own
 * fields under the type's name (`job`, `freelance`, `internship` or `projects`). An empty
 * value is '' as the form expects. `user_id` is not included. Pictures sit with the type's
 * fields: `certificate` or `screenshot` (null without one), or `gallery`, a list of the
 * filled slots.
 *
 * @mixin Experience
 */
class ExperienceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $details = $this->details ?? [];

        // The form keeps one service per freelance layout; a row stores only its own.
        if ($this->type === ExperienceType::Freelance && isset($details['serviceType'])) {
            $details['serviceType'] = [$this->kind->value => $details['serviceType']];
        }

        foreach (ImagePurpose::allowedFor($this->type, $this->kind) as $purpose) {
            $pictures = ExperienceImageResource::collection(
                $this->images->where('purpose', $purpose)->values()
            )->resolve($request);

            $details[$purpose->value] = $purpose === ImagePurpose::Gallery
                ? $pictures
                : ($pictures[0] ?? null);
        }

        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'kind' => $this->kind?->value,
            'title' => $this->title,
            'company' => $this->company ?? '',
            'link' => $this->link ?? '',
            'location' => $this->location ?? '',
            'start' => $this->start_date->format('Y-m-d'),
            'end' => $this->end_date?->format('Y-m-d') ?? '',
            'description' => $this->description,
            'about' => $this->about ?? '',
            // 1 to 3 when Profile shows this entry (the order there), otherwise null.
            'profile_position' => $this->profile_position,
            // An object even when empty, so the browser never receives a list here.
            $this->type->value => (object) $details,
        ];
    }
}
