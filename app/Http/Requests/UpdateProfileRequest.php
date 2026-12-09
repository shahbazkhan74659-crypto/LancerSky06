<?php

namespace App\Http\Requests;

use App\Models\Profile;
use App\Services\AvatarService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Saving the signed-in user's own profile (create or update) from Edit profile. The form
 * always sends every field, so a missing `skills` means "no skills". The photo is optional:
 * a new file replaces it, `remove_photo` deletes it, and sending neither leaves it alone.
 */
class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // A form with no skills sends no `skills` field at all.
        $this->merge([
            'skills' => $this->input('skills', []),
            'primary_skills' => $this->input('primary_skills', []),
            'shown_experiences' => $this->input('shown_experiences', []),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $skills = $this->input('skills');
        $side = AvatarService::MAX_SOURCE_SIDE;

        return [
            ...Profile::rules(is_array($skills) ? $skills : []),
            'photo' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png',
                'mimetypes:image/jpeg,image/png',
                'max:2048',
                "dimensions:max_width={$side},max_height={$side}",
            ],
            'remove_photo' => ['sometimes', 'boolean'],
            // The experiences Profile shows, in order. Only the user's own rows are accepted.
            'shown_experiences' => ['array', 'max:'.Profile::MAX_SHOWN_EXPERIENCES],
            'shown_experiences.*' => [
                'integer',
                'distinct',
                Rule::exists('experiences', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.uploaded' => 'The photo could not be uploaded. Use a JPG or PNG up to 2 MB.',
            'photo.mimes' => 'Use a JPG or PNG photo.',
            'photo.mimetypes' => 'Use a JPG or PNG photo.',
            'photo.max' => 'The photo must be 2 MB or smaller.',
            'photo.dimensions' => 'The photo is too large in pixels (4096 x 4096 at most).',
        ];
    }
}
