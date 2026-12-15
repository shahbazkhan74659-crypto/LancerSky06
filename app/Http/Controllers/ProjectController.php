<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Requests\UpdateProjectStatusRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Models\User;
use App\Services\PostCoverService;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
 * The signed-in user's projects. An id is only ever looked up among that user's own rows, so
 * someone else's id is answered like a missing one: 404. The screenshot is redrawn and stored
 * like a blog cover.
 */
class ProjectController extends Controller
{
    public function __construct(private readonly PostCoverService $covers) {}

    /** All of them, newest start date first. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return ProjectResource::collection($this->query($request)->get());
    }

    public function show(Request $request, int $project): ProjectResource
    {
        return new ProjectResource($this->own($request, $project));
    }

    /** Laravel answers 201 for a resource that was just created. */
    public function store(StoreProjectRequest $request): ProjectResource
    {
        return $this->present($this->save($request->user()->projects()->make(), $request), $request);
    }

    /** The request looks the project up itself, so a stranger's id fails before validation. */
    public function update(UpdateProjectRequest $request): ProjectResource
    {
        return $this->present($this->save($request->ownProject(), $request), $request);
    }

    /** An unfinished project has no end date; a finished one gets today's when it has none. */
    public function updateStatus(UpdateProjectStatusRequest $request): ProjectResource
    {
        $project = $request->ownProject();
        $project->status = $request->validated('status');

        if ($project->status === 'progress') {
            $project->ended_on = null;
        } elseif ($project->ended_on === null) {
            // Today in India, but never before a start date that is still to come.
            $project->ended_on = max(
                now('Asia/Kolkata')->toDateString(),
                $project->started_on->toDateString(),
            );
        }

        $project->save();

        return $this->present($project, $request);
    }

    /** Feature this project in place of any other, or unfeature it. */
    public function feature(Request $request, int $project): ProjectResource
    {
        $row = $this->own($request, $project);
        $featured = $request->validate(['featured' => ['required', 'boolean']])['featured'];

        $row = DB::transaction(function () use ($request, $row, $featured) {
            $this->lock($request->user());

            if ($featured) {
                $this->unfeatureAll($request->user());
            }

            $row->is_featured = $featured ? true : null;
            $row->save();

            return $row;
        });

        return new ProjectResource($row);
    }

    public function destroy(Request $request, int $project): Response
    {
        // Locked, so a save at the same moment cannot add a screenshot nothing would delete.
        $cover = DB::transaction(function () use ($request, $project) {
            $row = $request->user()->projects()->lockForUpdate()->findOrFail($project);
            $row->delete();

            return $row->cover_path;
        });

        $this->covers->delete($cover);

        return response()->noContent();
    }

    /** The project's screenshot, to its owner only. */
    public function cover(Request $request, int $project): StreamedResponse
    {
        $path = $this->own($request, $project)->cover_path;
        $disk = Storage::disk('local');

        abort_if($path === null || ! $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Fill and save the project with its new or removed screenshot. The user's row is locked
     * first, so saves at the same moment take turns: only one can end up featured, and each
     * deletes the screenshot the one before it left. The old file is deleted only after the row
     * is saved, and a new one is deleted again if saving fails.
     */
    private function save(Project $project, StoreProjectRequest $request): Project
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
            [$project, $oldCover] = DB::transaction(function () use ($project, $request, $newCover) {
                $this->lock($request->user());

                if ($project->exists) {
                    $project = $request->user()->projects()->findOrFail($project->id);
                }

                $oldCover = $project->cover_path;
                $project->fill($request->columns());

                if ($newCover !== null) {
                    $project->cover_path = $newCover;
                } elseif ($request->boolean('remove_cover')) {
                    $project->cover_path = null;
                }

                // Null, never false: the unique index lets only one row per user hold true.
                if ($request->boolean('featured')) {
                    $this->unfeatureAll($request->user());
                    $project->is_featured = true;
                } else {
                    $project->is_featured = null;
                }

                $project->save();

                return [$project, $oldCover];
            });
        } catch (Throwable $failure) {
            $this->covers->delete($newCover);

            throw $failure;
        }

        if ($oldCover !== $project->cover_path) {
            $this->covers->delete($oldCover);
        }

        return $project;
    }

    /** Make other changes to this user's projects wait until the transaction ends. */
    private function lock(User $user): void
    {
        User::whereKey($user->id)->lockForUpdate()->first();
    }

    private function unfeatureAll(User $user): void
    {
        $user->projects()->reorder()->where('is_featured', true)->update(['is_featured' => null]);
    }

    /**
     * The user's projects with their likes and comments counted in the same query, and whether
     * the user has liked each, so a list does not ask the database once per project.
     *
     * @return HasMany<Project, User>
     */
    private function query(Request $request): HasMany
    {
        return $request->user()->projects()
            ->withCount(['likes', 'comments'])
            ->withExists(['likes as liked' => fn ($likes) => $likes->where('user_id', $request->user()->id)]);
    }

    /** The answer for a project that was just saved: its counts are loaded if it has none yet. */
    private function present(Project $project, Request $request): ProjectResource
    {
        if (! array_key_exists('likes_count', $project->getAttributes())) {
            $project->loadCount(['likes', 'comments'])
                ->loadExists(['likes as liked' => fn ($likes) => $likes->where('user_id', $request->user()->id)]);
        }

        return new ProjectResource($project);
    }

    /** One of the signed-in user's projects, or 404. */
    private function own(Request $request, int $id): Project
    {
        return $this->query($request)->findOrFail($id);
    }
}
