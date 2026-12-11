<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\FindsOwnLead;
use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Setting the next follow-up of a lead.
 */
class ScheduleFollowUpRequest extends FormRequest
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
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'note' => ['nullable', 'string', 'max:'.Lead::MAX_FOLLOW_UP_NOTE],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.required' => 'Choose a date.',
            'date.after_or_equal' => 'Choose today or a later date.',
        ];
    }
}
