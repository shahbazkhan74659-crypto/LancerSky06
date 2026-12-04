<?php

namespace App\Models;

use App\Enums\ImagePurpose;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Describes one stored picture of an experience. `experience_id` is set through the relation,
 * and `path`, `original_name` and `size` only by the upload code, so none are fillable.
 */
#[Fillable(['purpose', 'caption', 'position'])]
class ExperienceImage extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purpose' => ImagePurpose::class,
            'size' => 'integer',
            'position' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Experience, $this>
     */
    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }
}
