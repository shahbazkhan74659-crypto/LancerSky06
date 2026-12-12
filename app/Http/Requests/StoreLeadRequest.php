<?php

namespace App\Http\Requests;

use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Adding a lead. The input has the names of the lead form; `columns()` gives the validated
 * values back named like the table's columns.
 */
class StoreLeadRequest extends FormRequest
{
    // The choices the screens offer (`resources/js/data/constants.js`). Change both together.
    public const CATEGORIES = [
        'Food & Hospitality',
        'Manufacturing',
        'Logistics',
        'Textiles',
        'Tourism',
        'Retail',
        'Local Services',
    ];

    public const CITIES = [
        'Silvassa', 'Naroli', 'Khanvel', 'Dadra', 'Bhilad', 'Masat', 'Rakholi', 'Dudhni',
    ];

    public const NEEDS = [
        'No website',
        'Needs a logo',
        'Needs SEO',
        'Social media',
        'E-commerce / billing',
        'Maps listing',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /** The form allows "₹24,500"; only the number is kept. */
    protected function prepareForValidation(): void
    {
        $value = $this->input('value');

        if (is_string($value)) {
            $this->merge(['value' => preg_replace('/[₹,\s]/u', '', $value)]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $text = fn (int $max) => ['nullable', 'string', 'max:'.$max];

        return [
            'name' => ['required', 'string', 'max:'.Lead::MAX_NAME],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'city' => ['required', Rule::in(self::CITIES)],
            'address' => $text(Lead::MAX_ADDRESS),

            'contact' => $text(Lead::MAX_CONTACT),
            'role' => $text(Lead::MAX_ROLE),
            'phone' => $this->phoneRules(),
            'whatsapp' => $this->phoneRules(),
            'email' => ['nullable', 'string', 'email', 'max:254'],
            // Only http and https, so a stored address is safe to use as a link.
            'website' => ['nullable', 'string', 'url:http,https', 'max:255'],
            'social' => $text(Lead::MAX_SOCIAL),

            'needs' => ['present', 'array'],
            'needs.*' => ['distinct', Rule::in(self::NEEDS)],
            'description' => $text(Lead::MAX_DESCRIPTION),
            'value' => ['nullable', 'integer', 'min:0', 'max:999999999'],

            'persona' => $text(40),
            'personaNote' => $text(100),
            'scope' => $text(40),
            'scopeNote' => $text(100),
            'score' => ['nullable', 'integer', 'between:0,100'],
            'scoreNote' => $text(100),

            'status' => ['required', Rule::in(Lead::STATUSES)],
            'priority' => ['required', 'boolean'],
            // A past date is fine (an overdue follow-up is saved again on edit), but the database
            // cannot hold the year 0000, which `date_format` alone lets through.
            'followUp' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:2000-01-01'],
            'followUpNote' => $text(Lead::MAX_FOLLOW_UP_NOTE),
        ];
    }

    /**
     * Digits, spaces, + ( ) and -, with 10 to 13 digits in all.
     *
     * @return array<int, string>
     */
    private function phoneRules(): array
    {
        return ['nullable', 'string', 'max:20', 'regex:/^(?=(?:\D*\d){10,13}\D*$)[+0-9 ()\-]+$/'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Enter the business name.',
            'category.required' => 'Choose an industry.',
            'category.in' => 'Choose an industry from the list.',
            'city.required' => 'Choose a town.',
            'city.in' => 'Choose a town from the list.',
            'needs.*.in' => 'Choose needs from the list.',
            'phone.regex' => 'Enter a 10-digit phone number.',
            'whatsapp.regex' => 'Enter a 10-digit phone number.',
            'website.url' => 'Enter a full web address starting with https://',
            'value.integer' => 'Enter a number in rupees.',
            'score.between' => 'Enter a number from 0 to 100.',
            'followUp.after_or_equal' => 'Choose a date from the year 2000 onwards.',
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

        // The six assessment answers share one column; with none filled in it stays empty.
        $assessment = [];

        foreach (['persona', 'personaNote', 'scope', 'scopeNote', 'score', 'scoreNote'] as $key) {
            $assessment[$key] = $data[$key] ?? null;
        }

        $answered = array_filter($assessment, fn (mixed $answer) => $answer !== null);

        return [
            'name' => $data['name'],
            'category' => $data['category'],
            'city' => $data['city'],
            'address' => $data['address'] ?? null,
            'contact' => $data['contact'] ?? null,
            'role' => $data['role'] ?? null,
            'phone' => $data['phone'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'email' => $data['email'] ?? null,
            'website' => $data['website'] ?? null,
            'social' => $data['social'] ?? null,
            'needs' => array_values($data['needs']),
            'description' => $data['description'] ?? null,
            'value' => (int) ($data['value'] ?? 0),
            'assessment' => $answered === [] ? null : $assessment,
            'status' => $data['status'],
            'priority' => (bool) $data['priority'],
            'follow_up_on' => $data['followUp'] ?? null,
            'follow_up_note' => $data['followUpNote'] ?? null,
        ];
    }
}
