<?php

namespace App\Http\Resources;

use App\Models\DailyTask;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A daily task in the shape the Home card uses. `user_id` and the day are not included: only
 * the owner's tasks of today are ever sent.
 *
 * @mixin DailyTask
 */
class DailyTaskResource extends JsonResource
{
    /**
     * @return array{id: int, text: string, done: bool}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'done' => $this->is_done,
        ];
    }
}
