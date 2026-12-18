<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FindsOwnThing;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Notifications\CommentAdded;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * Comments on the owner's own works and posts, written by the owner. A comment is only looked
 * up among those of the thing in the address. Visitors' comments come when pages are public.
 */
class CommentController extends Controller
{
    use FindsOwnThing;

    /** The top-level comments, newest first, each with its replies. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return CommentResource::collection(
            $this->ownThing($request)->comments()->whereNull('parent_id')->with('replies')->get(),
        );
    }

    /** Laravel answers 201 for a resource that was just created. */
    public function store(StoreCommentRequest $request): CommentResource
    {
        $data = $request->validated();

        $comment = $request->thing()->comments()->make(['body' => $data['body']]);
        $comment->user_id = $request->user()->id;
        $comment->parent_id = $data['parent_id'] ?? null;
        // The owner's own needs no approval.
        $comment->is_approved = true;
        $comment->save();
        // TEMP: the owner is the only one who can comment today, so their own comments notify
        // them. With visitors, skip the owner's own.
        $request->user()->notify(new CommentAdded($request->thing(), $comment));

        return new CommentResource($comment);
    }

    /** Its replies are deleted with it by the database. */
    public function destroy(Request $request): Response
    {
        $comment = $this->ownThing($request)->comments()->findOrFail((int) $request->route('comment'));
        $ids = $comment->replies()->pluck('id')->push($comment->id)->all();
        $comment->delete();

        // Taking a comment back takes its notification, and its replies' ones, back too.
        DatabaseNotification::query()->where('type', CommentAdded::class)->whereIn('data->comment_id', $ids)->delete();

        return response()->noContent();
    }
}
