<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A project in the shape the Projects pages use. Empty text and dates are '' as the form
 * expects, and dates are plain days. `user_id` and the screenshot's file path are not included:
 * the image is reached through `cover`, an address only its owner can read ('' when there is
 * none). `likes`, `liked` and `comments` come from counts the controller loads with the project.
 *
 * @mixin Project
 */
class ProjectResource extends JsonResource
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
            'body' => $this->body ?? '',
            'type' => $this->type,
            'status' => $this->status,
            'tags' => $this->tags ?? [],
            'started' => $this->started_on->format('Y-m-d'),
            'ended' => $this->ended_on?->format('Y-m-d') ?? '',
            // `v` changes with the file, so a new screenshot is never served from a stale cache.
            'cover' => $this->cover_path === null
                ? ''
                : '/api/projects/'.$this->id.'/cover?v='.substr(md5($this->cover_path), 0, 8),
            'liveUrl' => $this->live_url ?? '',
            'sourceUrl' => $this->source_url ?? '',
            'featured' => (bool) $this->is_featured,
            'likes' => (int) ($this->likes_count ?? 0),
            'liked' => (bool) ($this->liked ?? false),
            'comments' => (int) ($this->comments_count ?? 0),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
