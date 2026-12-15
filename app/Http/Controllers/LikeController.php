<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FindsOwnThing;
use App\Models\Post;
use App\Models\Project;
use App\Models\Work;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

/**
 * The owner's like on their own work, post or project. Every answer is the count and whether the owner
 * has liked it. Visitors' likes come when pages are public.
 */
class LikeController extends Controller
{
    use FindsOwnThing;

    /** @return array{likes: int, liked: bool} */
    public function show(Request $request): array
    {
        return $this->state($request, $this->ownThing($request));
    }

    /** @return array{likes: int, liked: bool} */
    public function store(Request $request): array
    {
        $thing = $this->ownThing($request);

        if (! $thing->likes()->where('user_id', $request->user()->id)->exists()) {
            $like = $thing->likes()->make();
            $like->user_id = $request->user()->id;

            try {
                $like->save();
            } catch (UniqueConstraintViolationException) {
                // Liked at the same moment from somewhere else: it is liked, as asked.
            }
        }

        return $this->state($request, $thing);
    }

    /** @return array{likes: int, liked: bool} */
    public function destroy(Request $request): array
    {
        $thing = $this->ownThing($request);
        $thing->likes()->where('user_id', $request->user()->id)->delete();

        return $this->state($request, $thing);
    }

    /** @return array{likes: int, liked: bool} */
    private function state(Request $request, Work|Post|Project $thing): array
    {
        return [
            'likes' => $thing->likes()->count(),
            'liked' => $thing->likes()->where('user_id', $request->user()->id)->exists(),
        ];
    }
}
