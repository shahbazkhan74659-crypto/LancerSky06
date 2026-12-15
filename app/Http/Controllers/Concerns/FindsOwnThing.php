<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Post;
use App\Models\Project;
use App\Models\Work;
use Illuminate\Http\Request;

/**
 * For addresses that hang under a work, a post or a project (`{work}`, `{post}` or `{project}`):
 * the signed-in user's own one, so someone else's id is answered like a missing one: 404.
 */
trait FindsOwnThing
{
    protected function ownThing(Request $request): Work|Post|Project
    {
        if ($request->route('work') !== null) {
            return $request->user()->works()->findOrFail((int) $request->route('work'));
        }

        if ($request->route('project') !== null) {
            return $request->user()->projects()->findOrFail((int) $request->route('project'));
        }

        return $request->user()->posts()->findOrFail((int) $request->route('post'));
    }
}
