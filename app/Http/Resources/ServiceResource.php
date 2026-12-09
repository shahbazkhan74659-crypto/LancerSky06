<?php

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A service in the shape the Services pages use. An empty deliverable or hook is '' as the
 * form expects. `user_id` is not included.
 *
 * @mixin Service
 */
class ServiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'tags' => $this->tags ?? [],
            'description' => $this->description,
            'points' => $this->points ?? [],
            'solution' => $this->solution ?? '',
            'hook' => $this->hook ?? '',
            'pitch' => $this->pitch,
            'uses' => $this->uses,
        ];
    }
}
