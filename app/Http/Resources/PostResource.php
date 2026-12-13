<?php

namespace App\Http\Resources;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A blog post in the shape the Blog pages use. Empty text is '' as the form expects, and the
 * post date is a plain day. `user_id` and the cover's file path are not included; `cover`
 * stays '' until images can be uploaded.
 *
 * @mixin Post
 */
class PostResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle ?? '',
            'excerpt' => $this->excerpt ?? '',
            'body' => $this->body ?? '',
            'section' => $this->section,
            'status' => $this->status,
            'date' => $this->posted_on->format('Y-m-d'),
            'tags' => $this->tags ?? [],
            'cover' => '',
            'metric' => $this->metric ?? '',
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
