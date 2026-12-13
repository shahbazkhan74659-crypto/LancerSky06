<?php

namespace App\Http\Requests;

use App\Models\Post;

/**
 * Changing a post: the same rules as creating one, and every field is sent again.
 */
class UpdatePostRequest extends StorePostRequest
{
    private ?Post $ownPost = null;

    /** Look the post up first, so a stranger's id is a 404 whatever the body holds. */
    protected function prepareForValidation(): void
    {
        $this->ownPost();

        parent::prepareForValidation();
    }

    /**
     * The signed-in user's post named by the address, or 404. (Not called `post()`: the
     * request class already has a method of that name.)
     */
    public function ownPost(): Post
    {
        return $this->ownPost ??= $this->user()->posts()
            ->findOrFail((int) $this->route('post'));
    }
}
