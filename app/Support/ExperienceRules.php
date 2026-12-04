<?php

namespace App\Support;

use App\Enums\ExperienceType;
use App\Enums\FreelanceKind;
use Closure;
use Illuminate\Validation\Rule;

/**
 * What an experience of each type may hold. It repeats the forms
 * (`resources/js/utils/experienceValidation.js`, the `*Form.js` limits, the inputs'
 * maxlength and `data/experienceOptions.js`), because a check in the browser can always be
 * bypassed. Change both together.
 *
 * The type's own fields arrive under the type's name, for example `job.skills`. Only what
 * has a rule here is kept.
 */
class ExperienceRules
{
    /** The server's cap for the tag lists the form leaves unlimited. */
    public const MAX_TAGS = 30;

    public const MAX_JOB_SKILLS = 10;

    public const EMPLOYMENT_TYPES = ['Full-time', 'Part-time', 'Contract'];

    public const MODES = ['On-site', 'Remote', 'Hybrid'];

    public const PROJECT_STATUSES = ['In progress', 'Live / Shipped', 'Archived'];

    public const SERVICES = [
        'logo' => [
            'Logo design',
            'Thumbnail design',
            'Video editing',
            'Logo and thumbnail design',
            'Logo design and video editing',
            'Thumbnail design and video editing',
            'Logo, thumbnail and video editing (all)',
            'Other',
        ],
        'website' => [
            'Frontend design',
            'Full website creation',
            'Frontend design and full website creation (all)',
            'Other',
        ],
        'seo' => [
            'SEO',
            "Client's small project",
            'Micro-sites',
            "SEO and client's small project",
            'SEO and micro-sites',
            "Client's small project and micro-sites",
            "SEO, client's small project and micro-sites (all)",
            'Other',
        ],
    ];

    /**
     * The fields every type has.
     *
     * @return array<string, mixed>
     */
    public static function shared(?ExperienceType $type): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            // A personal project has no company.
            'company' => $type === ExperienceType::Projects
                ? ['exclude']
                : ['required', 'string', 'max:80'],
            'link' => self::url(),
            'location' => self::text(40),
            'start' => ['required', 'date_format:Y-m-d'],
            'end' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start'],
            'description' => ['required', 'string', 'max:200'],
            'about' => self::text(2000),
        ];
    }

    /**
     * The fields of one type, and for freelance of one layout.
     *
     * @return array<string, mixed>
     */
    public static function details(ExperienceType $type, ?FreelanceKind $kind): array
    {
        $rules = match ($type) {
            ExperienceType::Job => [
                'speciality' => self::text(60),
                'employmentType' => ['nullable', Rule::in(self::EMPLOYMENT_TYPES)],
                ...self::rows('responsibilities', 8, [
                    'role' => self::text(40),
                    'text' => self::needed(160),
                ]),
                'focus' => self::text(280),
                ...self::tags('skills', self::MAX_JOB_SKILLS),
                ...self::rows('achievements', 3, [
                    'label' => self::needed(40),
                    'value' => self::needed(12),
                    'note' => self::text(120),
                ]),
                ...self::rows('milestones', 6, [
                    'title' => self::needed(80),
                    'date' => ['nullable', 'date_format:Y-m-d'],
                    'note' => self::text(160),
                ]),
            ],
            ExperienceType::Internship => [
                'mode' => ['nullable', Rule::in(self::MODES)],
                'department' => self::text(60),
                ...self::rows('work', 8, ['text' => self::needed(160)]),
                ...self::rows('projects', 6, [
                    'name' => self::needed(80),
                    'category' => self::text(40),
                    'description' => self::text(160),
                    'url' => self::url(),
                ]),
                ...self::tags('projects.*.tools'),
            ],
            ExperienceType::Projects => [
                'subtitle' => self::text(80),
                'status' => ['required', Rule::in(self::PROJECT_STATUSES)],
                'team' => self::text(40),
                'platform' => self::text(40),
                'version' => self::text(20),
                'problem' => self::text(600),
                ...self::tags('frontend'),
                ...self::tags('backend'),
                ...self::tags('database'),
                ...self::rows('features', 6, [
                    'title' => self::needed(60),
                    'note' => self::text(160),
                ]),
            ],
            ExperienceType::Freelance => $kind === null ? [] : self::freelance($kind),
        };

        $name = $type->value;
        $prefixed = [$name => ['sometimes', 'array']];

        foreach ($rules as $field => $rule) {
            $prefixed["{$name}.{$field}"] = $rule;
        }

        return $prefixed;
    }

    /** The row lists of a type's fields; a completely empty row in them is dropped. */
    public const ROW_LISTS = [
        'responsibilities', 'achievements', 'milestones', 'work', 'projects',
        'features', 'deliverables', 'websiteMetrics', 'seoMetrics', 'clients',
        'seoDeliverables',
    ];

    /** @return array<string, mixed> */
    private static function freelance(FreelanceKind $kind): array
    {
        $shared = [
            'serviceType' => ['nullable', Rule::in(self::SERVICES[$kind->value])],
            'revisions' => self::text(20),
            'brief' => self::text(400),
            ...self::rows('deliverables', 8, [
                'title' => self::needed(80),
                'note' => self::text(160),
            ]),
            'outcome' => self::text(300),
        ];

        return [...$shared, ...match ($kind) {
            FreelanceKind::Logo => self::tags('services'),
            FreelanceKind::Website => [
                'liveUrl' => self::url(),
                ...self::tags('stack'),
                ...self::rows('websiteMetrics', 2, [
                    'label' => self::needed(40),
                    'value' => self::needed(12),
                ]),
            ],
            FreelanceKind::Seo => [
                ...self::rows('seoMetrics', 3, [
                    'label' => self::needed(40),
                    'value' => self::needed(12),
                    'note' => self::text(120),
                ]),
                ...self::rows('clients', 8, [
                    'name' => self::needed(80),
                    'result' => self::text(20),
                    'description' => self::text(160),
                ]),
                ...self::rows('seoDeliverables', 8, ['text' => self::needed(160)]),
                ...self::tags('seoTags'),
            ],
        }];
    }

    /** An optional text. */
    private static function text(int $max): array
    {
        return ['nullable', 'string', "max:{$max}"];
    }

    /** The main field of a row: a row that has anything in it needs this. */
    private static function needed(int $max): array
    {
        return ['required', 'string', "max:{$max}"];
    }

    private static function url(): array
    {
        return ['nullable', 'url:http,https', 'max:2048'];
    }

    /** @param  array<string, mixed>  $fields */
    private static function rows(string $list, int $max, array $fields): array
    {
        $rules = [$list => ['sometimes', 'array', "max:{$max}"], "{$list}.*" => ['array']];

        foreach ($fields as $field => $rule) {
            $rules["{$list}.*.{$field}"] = $rule;
        }

        return $rules;
    }

    private static function tags(string $list, int $max = self::MAX_TAGS): array
    {
        $each = ['required', 'string', 'max:40'];
        $whole = ['sometimes', 'array', "max:{$max}"];

        // `distinct` compares across every row of a wildcard, so tags inside rows are
        // checked one list at a time instead: two projects may both use "Figma".
        if (str_contains($list, '*')) {
            $whole[] = self::noRepeats(...);
        } else {
            $each[] = 'distinct:ignore_case';
        }

        return [$list => $whole, "{$list}.*" => $each];
    }

    private static function noRepeats(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value)) {
            return;
        }

        $tags = array_map(mb_strtolower(...), array_filter($value, is_string(...)));

        if (count($tags) !== count(array_unique($tags))) {
            $fail('The same tag is listed twice.');
        }
    }
}
