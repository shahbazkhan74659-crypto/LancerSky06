<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Marking notifications as read: some by their ids, or all of them when no ids are sent.
 */
class MarkNotificationsReadRequest extends FormRequest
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
            'ids' => ['nullable', 'array', 'max:200'],
            'ids.*' => ['uuid'],
        ];
    }
}
