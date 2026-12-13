<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * The signed-in user's blog posts. An id is only ever looked up among that user's own rows,
 * so someone else's id is answered like a missing one: 404.
 */
class PostController extends Controller
{
    /**
     * All of them, newest post date first.
     *
     * @return Collection<int, Post>
     */
    public function index(Request $request): Collection
    {
        return $request->user()->posts()->get();
    }

    public function show(Request $request, int $post): Post
    {
        return $this->own($request, $post);
    }

    /** Laravel answers 201 for a model that was just created. */
    public function store(StorePostRequest $request): Post
    {
        // `refresh` loads the columns the database filled in, such as an empty cover path.
        return $request->user()->posts()->create($request->columns())->refresh();
    }

    /** The request looks the post up itself, so a stranger's id fails before validation. */
    public function update(UpdatePostRequest $request): Post
    {
        $post = $request->ownPost();
        $post->update($request->columns());

        return $post;
    }

    public function destroy(Request $request, int $post): Response
    {
        $this->own($request, $post)->delete();

        return response()->noContent();
    }

    /** One of the signed-in user's posts, or 404. */
    private function own(Request $request, int $id): Post
    {
        return $request->user()->posts()->findOrFail($id);
    }
}
