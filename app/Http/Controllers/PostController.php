<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * The signed-in user's blog posts. An id is only ever looked up among that user's own rows,
 * so someone else's id is answered like a missing one: 404.
 */
class PostController extends Controller
{
    /** All of them, newest post date first. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return PostResource::collection($request->user()->posts()->get());
    }

    public function show(Request $request, int $post): PostResource
    {
        return new PostResource($this->own($request, $post));
    }

    /** Laravel answers 201 for a resource that was just created. */
    public function store(StorePostRequest $request): PostResource
    {
        return new PostResource($request->user()->posts()->create($request->columns()));
    }

    /** The request looks the post up itself, so a stranger's id fails before validation. */
    public function update(UpdatePostRequest $request): PostResource
    {
        $post = $request->ownPost();
        $post->update($request->columns());

        return new PostResource($post);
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
