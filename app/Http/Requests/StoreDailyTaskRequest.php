<?php

namespace App\Http\Requests;

use App\Models\DailyTask;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Adding a task for today. Only its text comes from the request; the server sets the day.
 */
class StoreDailyTaskRequest extends FormRequest
{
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
            'text' => ['required', 'string', 'max:'.DailyTask::MAX_TEXT],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['text.required' => 'Write the task first.'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['text' => 'task'];
    }
}
