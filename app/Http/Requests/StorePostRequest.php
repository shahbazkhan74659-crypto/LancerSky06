<?php

namespace App\Http\Requests;

use App\Models\Post;
use App\Services\ImageRedrawer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Creating a blog post. The input has the names of the post form; `columns()` gives the
 * validated values back named like the table's columns. A draft needs only a title, a
 * category, a status and a date; publishing also needs the body and the excerpt. The cover is
 * optional: a new file replaces it, `remove_cover` deletes it, and neither leaves it alone.
 */
class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * NUL characters are removed: PostgreSQL would silently drop everything after one. A
     * multipart form sends line breaks as CR LF; they are kept as LF, as typed, so the length
     * limits count them once. Tags are trimmed and blank ones dropped before the rules count
     * what is left.
     */
    protected function prepareForValidation(): void
    {
        foreach (['title', 'subtitle', 'excerpt', 'body', 'metric'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => str_replace(["\0", "\r\n"], ['', "\n"], $this->input($field))]);
            }
        }

        $tags = $this->input('tags');

        if (! is_array($tags)) {
            return;
        }

        $this->merge(['tags' => array_values(array_filter(
            array_map(fn (mixed $tag) => is_string($tag) ? trim(str_replace("\0", '', $tag)) : $tag, $tags),
            fn (mixed $tag) => $tag !== '' && $tag !== null,
        ))]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $side = ImageRedrawer::MAX_SOURCE_SIDE;

        return [
            'title' => ['required', 'string', 'max:'.Post::MAX_TITLE],
            'subtitle' => ['nullable', 'string', 'max:'.Post::MAX_SUBTITLE],
            'excerpt' => ['nullable', 'required_if:status,published', 'string', 'max:'.Post::MAX_EXCERPT],
            'body' => ['nullable', 'required_if:status,published', 'string', 'max:'.Post::MAX_BODY],
            'section' => ['required', Rule::in(Post::SECTIONS)],
            'status' => ['required', Rule::in(Post::STATUSES)],
            // The lower limit keeps out years PostgreSQL refuses, such as 0000.
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01'],
            'tags' => ['nullable', 'array', 'max:'.Post::MAX_TAGS],
            'tags.*' => ['string', 'max:'.Post::MAX_TAG, 'distinct:ignore_case'],
            'metric' => ['nullable', 'string', 'max:'.Post::MAX_METRIC],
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
            'date.required' => 'Date is required.',
            'date.date_format' => 'Enter a valid date.',
            'date.after_or_equal' => 'Enter a valid date.',
            'excerpt.required_if' => 'Excerpt is required.',
            'body.required_if' => 'Body is required.',
            'section.in' => 'Choose a category from the list.',
            'tags.max' => 'Too many tags. Remove some.',
            'tags.*.distinct' => 'The same tag is listed twice.',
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
            'tags.*' => 'tag',
            'section' => 'category',
            'metric' => 'key result',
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
            'subtitle' => $data['subtitle'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'] ?? null,
            'section' => $data['section'],
            'status' => $data['status'],
            'posted_on' => $data['date'],
            'tags' => $data['tags'] ?? [],
            'metric' => $data['metric'] ?? null,
        ];
    }
}
