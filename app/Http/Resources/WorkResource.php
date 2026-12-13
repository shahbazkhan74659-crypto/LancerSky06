<?php

namespace App\Http\Resources;

use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A Library work in the shape the Library pages use. `user_id` and the file's path are not
 * included: the file is reached through `image` or `video` (the other one is ''), an address
 * only its owner can read.
 *
 * @mixin Work
 */
class WorkResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // `v` changes with the file, so a replaced file is never served from a stale cache.
        $address = '/api/works/'.$this->id.'/file?v='.substr(md5($this->file_path), 0, 8);
        $video = $this->type === 'video';

        return [
            'id' => $this->id,
            'scope' => $this->scope,
            'type' => $this->type,
            'title' => $this->title,
            'tagline' => $this->tagline,
            // The day it was added, as the owner saw it in India (the app runs on UTC).
            'date' => $this->created_at->timezone('Asia/Kolkata')->format('Y-m-d'),
            'image' => $video ? '' : $address,
            'video' => $video ? $address : '',
            'fileName' => $this->file_name,
            'fileSize' => $this->file_size,
            'duration' => $this->duration === null
                ? ''
                : sprintf('%d:%02d', intdiv($this->duration, 60), $this->duration % 60),
            'featuredPosition' => $this->featured_position,
        ];
    }
}
