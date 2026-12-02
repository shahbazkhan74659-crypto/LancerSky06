<?php

namespace App\Http\Resources;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * What the Profile page may see. Not included on purpose: `id`, `user_id` and `photo_path`
 * (photos cannot be served until the upload exists).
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
        ];
    }
}
