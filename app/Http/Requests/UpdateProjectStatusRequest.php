<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Changing only a project's status, from its menu.
 */
class UpdateProjectStatusRequest extends FormRequest
{
    private ?Project $ownProject = null;

    public function authorize(): bool
    {
        return true;
    }

    /** Look the project up first, so a stranger's id is a 404 whatever the body holds. */
    protected function prepareForValidation(): void
    {
        $this->ownProject();
    }

    /** The signed-in user's project named by the address, or 404. */
    public function ownProject(): Project
    {
        return $this->ownProject ??= $this->user()->projects()
            ->findOrFail((int) $this->route('project'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Project::STATUSES)],
        ];
    }
}
