<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\FindsOwnLead;
use App\Models\LeadNote;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Writing a note on a lead.
 */
class StoreLeadNoteRequest extends FormRequest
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
            'body' => ['required', 'string', 'max:'.LeadNote::MAX_BODY],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Write the note first.',
        ];
    }
}
