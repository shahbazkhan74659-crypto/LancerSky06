<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\FindsOwnLead;
use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Moving a lead to another pipeline stage.
 */
class UpdateLeadStatusRequest extends FormRequest
{
    use FindsOwnLead;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Lead::STATUSES)],
        ];
    }
}
