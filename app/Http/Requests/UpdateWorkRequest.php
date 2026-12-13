<?php

namespace App\Http\Requests;

use App\Models\Work;

/**
 * Changing a work: the same rules as adding one and every text field is sent again, but the
 * file may be left out to keep the stored one.
 */
class UpdateWorkRequest extends StoreWorkRequest
{
    private ?Work $ownWork = null;

    /** Look the work up first, so a stranger's id is a 404 whatever the body holds. */
    protected function prepareForValidation(): void
    {
        $this->ownWork();
    }

    /** The signed-in user's work named by the address, or 404. */
    public function ownWork(): Work
    {
        return $this->ownWork ??= $this->user()->works()
            ->findOrFail((int) $this->route('work'));
    }

    /** A stored video cannot serve a logo or thumbnail, nor an image a video. */
    protected function fileIsRequired(): bool
    {
        return ($this->input('type') === 'video') !== ($this->ownWork()->type === 'video');
    }
}
