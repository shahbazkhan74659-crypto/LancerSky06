<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Post;
use App\Models\Work;
use Illuminate\Http\Request;

/**
 * For addresses that hang under a work or a post (`{work}` or `{post}`): the signed-in user's
 * own one, so someone else's id is answered like a missing one: 404.
 */
trait FindsOwnThing
{
    protected function ownThing(Request $request): Work|Post
    {
        $work = $request->route('work');

        return $work !== null
            ? $request->user()->works()->findOrFail((int) $work)
            : $request->user()->posts()->findOrFail((int) $request->route('post'));
    }
}
