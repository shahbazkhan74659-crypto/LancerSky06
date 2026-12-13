<?php

namespace App\Http\Resources;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A comment as the screens use it. `user_id` and `visitor_hash` are not included: `mine` says
 * the signed-in user wrote it, and the screen then shows their profile name and photo.
 *
 * @mixin Comment
 */
class CommentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'mine' => $this->user_id !== null && $this->user_id === $request->user()?->id,
            'name' => $this->name ?? '', // a visitor's
            // The day in India (the app runs on UTC).
            'date' => $this->created_at->timezone('Asia/Kolkata')->format('Y-m-d'),
            // Only where they were loaded: on the top-level comments of the list.
            'replies' => self::collection($this->whenLoaded('replies')),
        ];
    }
}
