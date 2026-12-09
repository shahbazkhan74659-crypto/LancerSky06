<?php

namespace App\Http\Requests;

use App\Enums\ExperienceType;
use App\Enums\FreelanceKind;
use App\Support\ExperienceRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Creating an experience. The input has the shape of the form; `columns()` gives it back in
 * the shape of the table.
 */
class StoreExperienceRequest extends FormRequest
{
    /** "Today" for a shipped project. The app is for India; the app itself runs on UTC. */
    private const TIMEZONE = 'Asia/Kolkata';

    /** Lists with a size limit, and what to call their entries in a message. */
    private const LISTS = [
        'job.responsibilities' => 'responsibilities',
        'job.achievements' => 'results',
        'job.milestones' => 'milestones',
        'job.skills' => 'skills',
        'internship.work' => 'work items',
        'internship.projects' => 'projects',
        'projects.features' => 'features',
        'projects.frontend' => 'tags',
        'projects.backend' => 'tags',
        'projects.database' => 'tags',
        'freelance.deliverables' => 'deliverables',
        'freelance.services' => 'tags',
        'freelance.stack' => 'tags',
        'freelance.websiteMetrics' => 'figures',
        'freelance.seoMetrics' => 'figures',
        'freelance.clients' => 'clients',
        'freelance.seoDeliverables' => 'deliverables',
        'freelance.seoTags' => 'tags',
    ];

    /** Tag lists, where the same tag twice is refused. */
    private const TAG_LISTS = [
        'job.skills', 'projects.frontend', 'projects.backend', 'projects.database',
        'freelance.services', 'freelance.stack', 'freelance.seoTags',
    ];

    private const LINK_MESSAGE = 'Enter a full web address, starting with http:// or https://.';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $type = $this->experienceType();

        if ($type === null) {
            return;
        }

        $details = $this->input($type->value);

        if (is_array($details)) {
            $details = $this->withoutEmptyRows($details);

            // The form keeps one service per freelance layout; only this layout's counts.
            if ($type === ExperienceType::Freelance && is_array($details['serviceType'] ?? null)) {
                $kind = $this->freelanceKind()?->value;
                $details['serviceType'] = $kind === null ? null : ($details['serviceType'][$kind] ?? null);
            }

            $this->merge([$type->value => $details]);
        }

        if ($type === ExperienceType::Projects) {
            $this->prepareProject(is_array($details) ? $details : []);
        }
    }

    /**
     * A project in progress has no end date; one that is live and has none gets today's.
     *
     * @param  array<string, mixed>  $details
     */
    private function prepareProject(array $details): void
    {
        $status = $details['status'] ?? ExperienceRules::PROJECT_STATUSES[0];
        $this->merge(['projects' => [...$details, 'status' => $status]]);

        if ($status === 'In progress') {
            $this->merge(['end' => null]);
        } elseif ($status === 'Live / Shipped' && blank($this->input('end'))) {
            $this->merge(['end' => now(self::TIMEZONE)->format('Y-m-d')]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $type = $this->experienceType();
        $kind = $this->freelanceKind();

        return [
            'type' => ['required', Rule::enum(ExperienceType::class)],
            'kind' => $type === ExperienceType::Freelance
                ? ['required', Rule::enum(FreelanceKind::class)]
                : ['exclude'],
            ...ExperienceRules::shared($type),
            ...($type === null ? [] : ExperienceRules::details($type, $kind)),
        ];
    }

    /**
     * The same words as the form uses.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $tooMany = [];

        foreach (self::LISTS as $list => $noun) {
            $tooMany["{$list}.max"] = "Too many {$noun}. Remove some.";
        }

        foreach (self::TAG_LISTS as $list) {
            $tooMany["{$list}.*.distinct"] = 'The same tag is listed twice.';
        }

        return [
            ...$tooMany,
            'title.required' => 'Enter a title.',
            'company.required' => $this->experienceType() === ExperienceType::Freelance
                ? 'Enter the client.'
                : 'Enter the company.',
            'description.required' => 'Write a short description.',
            'start.required' => 'Pick a start date.',
            'end.after_or_equal' => 'The end date cannot be before the start date.',
            'job.responsibilities.*.text.required' => 'Describe the responsibility.',
            'job.achievements.*.label.required' => 'Say what got better.',
            'job.achievements.*.value.required' => 'Say by how much.',
            'job.milestones.*.title.required' => 'Give the milestone a title.',
            'internship.projects.*.name.required' => 'Name the project.',
            'projects.features.*.title.required' => 'Give the feature a title.',
            'freelance.deliverables.*.title.required' => 'Give the deliverable a title.',
            'freelance.websiteMetrics.*.label.required' => 'Add a label.',
            'freelance.websiteMetrics.*.value.required' => 'Add a value.',
            'freelance.seoMetrics.*.label.required' => 'Add a label.',
            'freelance.seoMetrics.*.value.required' => 'Add a value.',
            'freelance.clients.*.name.required' => 'Add the client’s name.',

            'title.max' => 'Keep the title to 100 characters or fewer.',
            'company.max' => 'Keep this to 80 characters or fewer.',
            'location.max' => 'Keep the location to 40 characters or fewer.',
            'description.max' => 'Keep the description to 200 characters or fewer.',
            'about.max' => 'Keep this to 2,000 characters or fewer.',
            'link.url' => self::LINK_MESSAGE,
            'link.max' => 'That link is too long.',
            'internship.projects.*.url.url' => self::LINK_MESSAGE,
            'freelance.liveUrl.url' => self::LINK_MESSAGE,
            'start.date_format' => 'Pick the start date from the calendar.',
            'end.date_format' => 'Pick the end date from the calendar.',
        ];
    }

    /**
     * Friendly names for the rules whose own message names the field.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'start' => 'start date',
            'end' => 'end date',
            'about' => 'about text',
            'job.responsibilities' => 'responsibilities',
            'job.achievements' => 'results',
            'job.milestones' => 'milestones',
            'job.skills' => 'skills',
            'internship.work' => 'work items',
            'internship.projects' => 'projects',
            'projects.features' => 'features',
            'freelance.deliverables' => 'deliverables',
            'freelance.websiteMetrics' => 'figures',
            'freelance.seoMetrics' => 'figures',
            'freelance.clients' => 'clients',
            'freelance.seoDeliverables' => 'deliverables',
        ];
    }

    /**
     * The validated input named like the columns. Every column is listed, so a field that was
     * left out is emptied on update.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $data = $this->validated();

        return [
            'type' => $data['type'],
            'kind' => $data['kind'] ?? null,
            'title' => $data['title'],
            'company' => $data['company'] ?? null,
            'link' => $data['link'] ?? null,
            'location' => $data['location'] ?? null,
            'start_date' => $data['start'],
            'end_date' => $data['end'] ?? null,
            'description' => $data['description'],
            'about' => $data['about'] ?? null,
            'details' => $this->tidy($data[$data['type']] ?? []),
        ];
    }

    protected function experienceType(): ?ExperienceType
    {
        $type = $this->input('type');

        return is_string($type) ? ExperienceType::tryFrom($type) : null;
    }

    protected function freelanceKind(): ?FreelanceKind
    {
        $kind = $this->input('kind');

        return is_string($kind) ? FreelanceKind::tryFrom($kind) : null;
    }

    /**
     * Drop rows with nothing in them. The other rows keep their position, so an error still
     * points at the row the form sent.
     *
     * @param  array<string, mixed>  $details
     * @return array<string, mixed>
     */
    private function withoutEmptyRows(array $details): array
    {
        foreach (ExperienceRules::ROW_LISTS as $list) {
            if (! is_array($details[$list] ?? null)) {
                continue;
            }

            $details[$list] = array_filter($details[$list], function (mixed $row): bool {
                // Something that is not a row stays, so that validation can refuse it.
                if (! is_array($row)) {
                    return true;
                }

                // The row id is the browser's own and does not count.
                unset($row['id']);

                return array_filter($row, fn (mixed $value) => filled($value) && $value !== []) !== [];
            });
        }

        return $details;
    }

    /**
     * Renumber the lists (so they stay lists in JSON) and turn empty values into ''.
     *
     * @param  array<array-key, mixed>  $values
     * @return array<array-key, mixed>
     */
    private function tidy(array $values): array
    {
        $numbered = $values !== [] && array_filter(array_keys($values), 'is_string') === [];

        $values = array_map(
            fn (mixed $value) => is_array($value) ? $this->tidy($value) : ($value ?? ''),
            $values,
        );

        return $numbered ? array_values($values) : $values;
    }
}
