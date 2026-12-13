<?php

namespace App\Http\Resources;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A blog post in the shape the Blog pages use. Empty text is '' as the form expects, and the
 * post date is a plain day. `user_id` and the cover's file path are not included: the image
 * is reached through `cover`, an address only its owner can read ('' when there is none).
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
            // `v` changes with the file, so a new cover is never served from a stale cache.
            'cover' => $this->cover_path === null
                ? ''
                : '/api/posts/'.$this->id.'/cover?v='.substr(md5($this->cover_path), 0, 8),
            'metric' => $this->metric ?? '',
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
