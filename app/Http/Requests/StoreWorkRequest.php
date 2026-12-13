<?php

namespace App\Http\Requests;

use App\Models\Work;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Adding a Library work. The input has the names of the form; `columns()` gives the validated
 * values back named like the table's columns. What the file may be depends on the type: logos
 * and thumbnails take a JPG or PNG, a video takes an MP4. The file itself is checked here and
 * stored by the controller.
 */
class StoreWorkRequest extends FormRequest
{
    // `duration` is a signed smallint in PostgreSQL, whatever the migration calls it.
    private const MAX_DURATION = 32767;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $video = $this->input('type') === 'video';

        return [
            'scope' => ['required', Rule::in(Work::SCOPES)],
            'type' => ['required', Rule::in(Work::TYPES)],
            'title' => ['required', 'string', 'max:'.Work::MAX_TITLE],
            'tagline' => ['required', 'string', 'max:'.Work::MAX_TAGLINE],
            // `extensions` checks the name, `mimetypes` what the content really is.
            'file' => [
                $this->fileIsRequired() ? 'required' : 'nullable',
                'file',
                'extensions:'.($video ? 'mp4' : 'jpg,jpeg,png'),
                'mimetypes:'.($video ? 'video/mp4' : 'image/jpeg,image/png'),
                'max:'.($video ? Work::MAX_VIDEO_KB : Work::MAX_IMAGE_KB),
            ],
            'duration' => ['nullable', 'integer', 'min:0', 'max:'.self::MAX_DURATION],
        ];
    }

    protected function fileIsRequired(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $video = $this->input('type') === 'video';
        $kind = $video ? 'Use an MP4 file.' : 'Use a JPG, JPEG or PNG file.';
        $size = $video ? 'Videos can be at most 100 MB.' : 'Images can be at most 10 MB.';

        return [
            'scope.in' => 'Choose a category from the list.',
            'type.in' => 'Choose a type from the list.',
            'title.required' => 'Give the work a title.',
            'tagline.required' => 'Add a tagline.',
            'file.required' => 'Add a file.',
            'file.uploaded' => 'The file could not be uploaded. '.$size,
            'file.extensions' => $kind,
            'file.mimetypes' => $kind,
            'file.max' => $size,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['scope' => 'category'];
    }

    /**
     * The validated input named like the columns. The duration belongs to the file, so it is
     * only set when a file is sent, and only a video has one.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $data = $this->validated();

        $columns = [
            'scope' => $data['scope'],
            'type' => $data['type'],
            'title' => $data['title'],
            'tagline' => $data['tagline'],
        ];

        if ($this->hasFile('file')) {
            $columns['duration'] = $data['type'] === 'video' ? ($data['duration'] ?? null) : null;
        }

        return $columns;
    }
}
