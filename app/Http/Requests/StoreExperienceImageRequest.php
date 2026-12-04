<?php

namespace App\Http\Requests;

use App\Enums\ImagePurpose;
use App\Models\Experience;
use App\Services\ImageRedrawer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Filling one picture slot (multipart): `purpose`, `position` (gallery only, 0 to 3),
 * `image` and, for the gallery, `caption`. The image may be left out only when the slot
 * already has one, to change its caption.
 */
class StoreExperienceImageRequest extends FormRequest
{
    private ?Experience $experience = null;

    public function authorize(): bool
    {
        return true;
    }

    /** The signed-in user's experience named by the address, or 404. */
    public function experience(): Experience
    {
        return $this->experience ??= $this->user()->experiences()
            ->findOrFail((int) $this->route('experience'));
    }

    protected function prepareForValidation(): void
    {
        $this->experience(); // 404 before anything about the input is said

        $this->merge(['position' => $this->input('position', 0)]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $allowed = ImagePurpose::allowedFor($this->experience()->type, $this->experience()->kind);
        $gallery = $this->input('purpose') === ImagePurpose::Gallery->value;
        $side = ImageRedrawer::MAX_SOURCE_SIDE;

        return [
            // `Rule::in`, not `Rule::enum()->only()`: that one allows everything when the
            // list is empty, as it is for a job.
            'purpose' => ['required', Rule::in(array_column($allowed, 'value'))],
            'position' => ['required', 'integer', 'min:0', 'max:'.($gallery ? ImagePurpose::GALLERY_SLOTS - 1 : 0)],
            'caption' => $gallery ? ['nullable', 'string', 'max:80'] : ['exclude'],
            'image' => [
                Rule::requiredIf(fn () => ! $this->slotIsFilled()),
                'file',
                'mimes:jpg,jpeg,png',
                'mimetypes:image/jpeg,image/png',
                'max:2048',
                "dimensions:max_width={$side},max_height={$side}",
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'purpose.in' => 'This experience does not take that kind of picture.',
            'image.required' => 'Add an image, or clear the caption.',
            'image.uploaded' => 'The image could not be uploaded. Use a JPG or PNG up to 2 MB.',
            'image.mimes' => 'Use a JPG or PNG image.',
            'image.mimetypes' => 'Use a JPG or PNG image.',
            'image.max' => 'The image must be 2 MB or smaller.',
            'image.dimensions' => 'The image is too large in pixels (4096 x 4096 at most).',
        ];
    }

    private function slotIsFilled(): bool
    {
        $purpose = $this->input('purpose');
        $position = $this->input('position');

        return is_string($purpose) && is_numeric($position) && $this->experience()->images()
            ->where('purpose', $purpose)->where('position', (int) $position)->exists();
    }
}
