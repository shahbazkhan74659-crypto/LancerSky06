<?php

namespace App\Http\Requests;

use App\Models\Experience;

/**
 * Changing an experience: the same rules as creating one, and every field is sent again.
 * The type and the freelance layout come from the stored row, whatever the input says,
 * because they cannot change.
 */
class UpdateExperienceRequest extends StoreExperienceRequest
{
    private ?Experience $experience = null;

    /** The signed-in user's experience named by the address, or 404. */
    public function experience(): Experience
    {
        return $this->experience ??= $this->user()->experiences()
            ->findOrFail((int) $this->route('experience'));
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'type' => $this->experience()->type->value,
            'kind' => $this->experience()->kind?->value,
        ]);

        parent::prepareForValidation();
    }
}
