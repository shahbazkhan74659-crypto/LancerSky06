<?php

namespace App\Http\Resources;

use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * What the Profile page may see. Not included on purpose: `id`, `user_id` and `photo_path`
 * (the photo is reached through `photo_url`).
 *
 * @mixin Profile
 */
class ProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'city' => $this->city,
            'state' => $this->state,
            'availability' => $this->availability,
            'work_type' => $this->work_type,
            'portfolio_url' => $this->portfolio_url,
            'bio' => $this->bio,
            'territory_focus' => $this->territory_focus,
            'primary_stack' => $this->primary_stack,
            'billing' => $this->billing,
            'response_time' => $this->response_time,
            'skills' => $this->skills ?? [],
            'primary_skills' => $this->primary_skills ?? [],
            // The photo itself is private; this address is only readable by its owner. The
            // `v` changes on every save, so a new photo is never served from a stale cache.
            'photo_url' => $this->photo_path === null
                ? null
                : '/api/profile/photo?v='.($this->updated_at?->timestamp ?? 0),
        ];
    }

    /**
     * Always answer 200. By default Laravel answers 201 when the wrapped model was created
     * during the same request, which would make a first save look different from the rest.
     */
    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode(200);
    }
}
