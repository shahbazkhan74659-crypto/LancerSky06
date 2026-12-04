<?php

namespace App\Http\Resources;

use App\Models\ExperienceImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * What the browser may know about a picture. Never the path on the disk.
 *
 * @mixin ExperienceImage
 */
class ExperienceImageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'purpose' => $this->purpose->value,
            'position' => $this->position,
            'caption' => $this->caption ?? '',
            'name' => $this->original_name,
            'size' => $this->size,
            // Readable only by its owner. `v` changes with the file, so a replaced picture
            // is never served from a stale cache.
            'url' => "/api/experiences/{$this->experience_id}/images/{$this->id}?v=".substr(md5($this->path), 0, 8),
        ];
    }
}
