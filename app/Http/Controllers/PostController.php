<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostCoverService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * The signed-in user's blog posts. An id is only ever looked up among that user's own rows,
 * so someone else's id is answered like a missing one: 404.
 */
class PostController extends Controller
{
    public function __construct(private readonly PostCoverService $covers) {}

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
        return new PostResource($this->save($request->user()->posts()->make(), $request));
    }

    /** The request looks the post up itself, so a stranger's id fails before validation. */
    public function update(UpdatePostRequest $request): PostResource
    {
        return new PostResource($this->save($request->ownPost(), $request));
    }

    public function destroy(Request $request, int $post): Response
    {
        // Locked, so a save at the same moment cannot add a cover that nothing would delete.
        $cover = DB::transaction(function () use ($request, $post) {
            $row = $request->user()->posts()->lockForUpdate()->findOrFail($post);
            $row->delete();

            return $row->cover_path;
        });

        $this->covers->delete($cover);

        return response()->noContent();
    }

    /** The post's cover, to its owner only. */
    public function cover(Request $request, int $post): StreamedResponse
    {
        $path = $this->own($request, $post)->cover_path;
        $disk = Storage::disk('local');

        abort_if($path === null || ! $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Fill and save the post with its new or removed cover. The row of an existing post is
     * locked and read again first, so saves at the same moment take turns and each deletes the
     * cover the one before it left. The old file is deleted only after the row is saved, and a
     * new one is deleted again if saving fails.
     */
    private function save(Post $post, StorePostRequest $request): Post
    {
        $newCover = null;

        if ($request->hasFile('cover')) {
            try {
                $newCover = $this->covers->store($request->file('cover'), $request->user()->id);
            } catch (RuntimeException) {
                throw ValidationException::withMessages([
                    'cover' => 'That image could not be read. Use a JPG or PNG file.',
                ]);
            }
        }

        try {
            [$post, $oldCover] = DB::transaction(function () use ($post, $request, $newCover) {
                if ($post->exists) {
                    $post = $request->user()->posts()->lockForUpdate()->findOrFail($post->id);
                }

                $oldCover = $post->cover_path;
                $post->fill($request->columns());

                if ($newCover !== null) {
                    $post->cover_path = $newCover;
                } elseif ($request->boolean('remove_cover')) {
                    $post->cover_path = null;
                }

                $post->save();

                return [$post, $oldCover];
            });
        } catch (Throwable $failure) {
            $this->covers->delete($newCover);

            throw $failure;
        }

        if ($oldCover !== $post->cover_path) {
            $this->covers->delete($oldCover);
        }

        return $post;
    }

    /** One of the signed-in user's posts, or 404. */
    private function own(Request $request, int $id): Post
    {
        return $request->user()->posts()->findOrFail($id);
    }
}
