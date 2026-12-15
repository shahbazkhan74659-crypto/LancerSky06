<?php

namespace App\Http\Requests;

use App\Models\Project;

/**
 * Changing a project: the same rules as creating one, and every field is sent again.
 */
class UpdateProjectRequest extends StoreProjectRequest
{
    private ?Project $ownProject = null;

    /** Look the project up first, so a stranger's id is a 404 whatever the body holds. */
    protected function prepareForValidation(): void
    {
        $this->ownProject();

        parent::prepareForValidation();
    }

    /** The signed-in user's project named by the address, or 404. */
    public function ownProject(): Project
    {
        return $this->ownProject ??= $this->user()->projects()
            ->findOrFail((int) $this->route('project'));
    }
}
