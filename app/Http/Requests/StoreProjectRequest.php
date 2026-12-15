<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Services\ImageRedrawer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Creating a project. The input has the names of the project form; `columns()` gives the
 * validated values back named like the table's columns. An unfinished project has no end date
 * and any other must have one. The screenshot (`cover`) is optional: a new file replaces it,
 * `remove_cover` deletes it, and neither leaves it alone. `featured` says whether this is the
 * one featured project.
 */
class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * A multipart form sends line breaks as CR LF; they are kept as LF, as typed, so the
     * length limits count them once. Tags are trimmed and blank ones dropped before the rules
     * count what is left.
     */
    protected function prepareForValidation(): void
    {
        foreach (['summary', 'body'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => str_replace("\r\n", "\n", $this->input($field))]);
            }
        }

        $tags = $this->input('tags');

        if (! is_array($tags)) {
            return;
        }

        $this->merge(['tags' => array_values(array_filter(
            array_map(fn (mixed $tag) => is_string($tag) ? trim($tag) : $tag, $tags),
            fn (mixed $tag) => $tag !== '' && $tag !== null,
        ))]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $side = ImageRedrawer::MAX_SOURCE_SIDE;
        $link = ['nullable', 'string', 'url:http,https', 'max:'.Project::MAX_URL];

        return [
            'title' => ['required', 'string', 'max:'.Project::MAX_TITLE],
            'summary' => ['required', 'string', 'max:'.Project::MAX_SUMMARY],
            'body' => ['nullable', 'string', 'max:'.Project::MAX_BODY],
            'type' => ['required', Rule::in(Project::TYPES)],
            'status' => ['required', Rule::in(Project::STATUSES)],
            'tags' => ['nullable', 'array', 'max:'.Project::MAX_TAGS],
            'tags.*' => ['string', 'max:'.Project::MAX_TAG, 'distinct:ignore_case'],
            // The lower limit keeps out years PostgreSQL refuses, such as 0000.
            'started' => ['required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01'],
            'ended' => [
                'nullable',
                'required_unless:status,progress',
                'prohibited_if:status,progress',
                'date_format:Y-m-d',
                'after_or_equal:started',
            ],
            'liveUrl' => $link,
            'sourceUrl' => $link,
            'featured' => ['sometimes', 'boolean'],
            'cover' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png',
                'mimetypes:image/jpeg,image/png',
                'max:2048',
                "dimensions:max_width={$side},max_height={$side}",
            ],
            'remove_cover' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Title is required.',
            'summary.required' => 'Brief is required.',
            'type.in' => 'Choose a category from the list.',
            'status.in' => 'Choose a status from the list.',
            'started.required' => 'Start date is required.',
            'started.date_format' => 'Enter a valid date.',
            'started.after_or_equal' => 'Enter a valid date.',
            'ended.required_unless' => 'End date is required.',
            'ended.prohibited_if' => 'A project in progress has no end date.',
            'ended.date_format' => 'Enter a valid date.',
            'ended.after_or_equal' => 'End date is before the start.',
            'tags.max' => 'Too many technologies. Remove some.',
            'tags.*.distinct' => 'The same technology is listed twice.',
            'liveUrl.url' => 'Enter a link that starts with http or https.',
            'sourceUrl.url' => 'Enter a link that starts with http or https.',
            'cover.uploaded' => 'The image could not be uploaded. Use a JPG or PNG up to 2 MB.',
            'cover.mimes' => 'Use a JPG or PNG image.',
            'cover.mimetypes' => 'Use a JPG or PNG image.',
            'cover.max' => 'The image must be 2 MB or smaller.',
            'cover.dimensions' => 'The image is too large in pixels (4096 x 4096 at most).',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'summary' => 'brief',
            'type' => 'category',
            'tags.*' => 'technology',
            'liveUrl' => 'live site link',
            'sourceUrl' => 'source code link',
            'cover' => 'screenshot',
        ];
    }

    /**
     * The validated input named like the columns. Every column the form edits is listed, so a
     * field that was not sent (or sent empty) is saved as empty, not left as it was.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $data = $this->validated();

        return [
            'title' => $data['title'],
            'summary' => $data['summary'],
            'body' => $data['body'] ?? null,
            'type' => $data['type'],
            'status' => $data['status'],
            'tags' => $data['tags'] ?? [],
            'started_on' => $data['started'],
            'ended_on' => $data['ended'] ?? null,
            'live_url' => $data['liveUrl'] ?? null,
            'source_url' => $data['sourceUrl'] ?? null,
        ];
    }
}
