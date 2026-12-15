<?php

namespace App\Http\Requests;

use App\Http\Controllers\Concerns\FindsOwnThing;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Project;
use App\Models\Work;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A comment or reply by the owner on their own work, post or project. A reply goes under a top-level
 * comment of the same thing, so there is only one level of replies.
 */
class StoreCommentRequest extends FormRequest
{
    use FindsOwnThing;

    private Work|Post|Project|null $thing = null;

    public function authorize(): bool
    {
        return true;
    }

    /** Look the thing up first, so a stranger's id is a 404 whatever the body holds. */
    protected function prepareForValidation(): void
    {
        $this->thing();
    }

    /** The work, post or project being commented on. */
    public function thing(): Work|Post|Project
    {
        return $this->thing ??= $this->ownThing($this);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:'.Comment::MAX_BODY],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('comments', 'id')
                    ->where('commentable_type', $this->thing()->getMorphClass())
                    ->where('commentable_id', $this->thing()->getKey())
                    ->whereNull('parent_id'),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Write a comment first.',
            'parent_id.exists' => 'That comment can no longer be replied to.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['body' => 'comment'];
    }
}
