<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Creating a service. The input has the names of the Services form; `columns()` gives the
 * validated values back named like the table's columns.
 */
class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Blank key points and tags are what an empty form row sends; they are dropped (and the
     * lists renumbered, so they are saved as lists) before the rules count what is left.
     */
    protected function prepareForValidation(): void
    {
        foreach (['tags', 'points'] as $list) {
            $items = $this->input($list);

            if (! is_array($items)) {
                continue;
            }

            $this->merge([$list => array_values(array_filter(
                array_map(fn (mixed $item) => is_string($item) ? trim($item) : $item, $items),
                fn (mixed $item) => $item !== '' && $item !== null,
            ))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:'.Service::MAX_TITLE],
            'summary' => ['required', 'string', 'max:'.Service::MAX_SUMMARY],
            'tags' => ['required', 'array', 'min:1', 'max:'.Service::MAX_TAGS],
            'tags.*' => ['string', 'max:'.Service::MAX_TAG, 'distinct:ignore_case'],
            'description' => ['required', 'string', 'max:'.Service::MAX_DESCRIPTION],
            'points' => ['required', 'array', 'min:'.Service::MIN_POINTS, 'max:'.Service::MAX_POINTS],
            'points.*' => ['string', 'max:'.Service::MAX_POINT],
            'solution' => ['nullable', 'string', 'max:'.Service::MAX_SOLUTION],
            'hook' => ['nullable', 'string', 'max:'.Service::MAX_HOOK],
            'pitch' => ['required', 'string', 'max:'.Service::MAX_PITCH],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Enter a title.',
            'summary.required' => 'Write a short summary.',
            'tags.required' => 'Add at least one tag.',
            'tags.min' => 'Add at least one tag.',
            'tags.max' => 'Too many tags. Remove some.',
            'tags.*.distinct' => 'The same tag is listed twice.',
            'description.required' => 'Write a short explanation.',
            'points.required' => 'Add at least '.Service::MIN_POINTS.' key points.',
            'points.min' => 'Add at least '.Service::MIN_POINTS.' key points.',
            'points.max' => 'Too many key points. Remove some.',
            'pitch.required' => 'Write the pitch message.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'points.*' => 'key point',
            'tags.*' => 'tag',
            'solution' => 'deliverable',
        ];
    }

    /**
     * The validated input named like the columns. Every column is listed, so a field that was
     * not sent (or sent empty) is saved as empty, not left as it was.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $data = $this->validated();

        return [
            'title' => $data['title'],
            'summary' => $data['summary'],
            'tags' => $data['tags'],
            'description' => $data['description'],
            'points' => $data['points'],
            'solution' => $data['solution'] ?? null,
            'hook' => $data['hook'] ?? null,
            'pitch' => $data['pitch'],
        ];
    }
}
