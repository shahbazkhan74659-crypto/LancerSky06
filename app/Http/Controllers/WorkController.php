<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkRequest;
use App\Http\Requests\UpdateWorkRequest;
use App\Http\Resources\WorkResource;
use App\Models\User;
use App\Models\Work;
use App\Services\WorkFileService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

/**
 * The signed-in user's Library works. An id is only ever looked up among that user's own rows,
 * so someone else's id is answered like a missing one: 404. Featured places are kept as 1, 2,
 * 3 with no gap, in the order the works were marked.
 */
class WorkController extends Controller
{
    public function __construct(private readonly WorkFileService $files) {}

    /** All of them, newest first. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return WorkResource::collection($request->user()->works()->get());
    }

    public function show(Request $request, int $work): WorkResource
    {
        return new WorkResource($this->own($request, $work));
    }

    /** Laravel answers 201 for a resource that was just created. */
    public function store(StoreWorkRequest $request): WorkResource
    {
        return new WorkResource($this->save($request->user()->works()->make(), $request));
    }

    /** The request looks the work up itself, so a stranger's id fails before validation. */
    public function update(UpdateWorkRequest $request): WorkResource
    {
        return new WorkResource($this->save($request->ownWork(), $request));
    }

    public function destroy(Request $request, int $work): Response
    {
        $path = DB::transaction(function () use ($request, $work) {
            $this->lockUser($request);
            $row = $request->user()->works()->lockForUpdate()->findOrFail($work);
            $row->delete();
            $this->closeGap($request, $row->featured_position);

            return $row->file_path;
        });

        $this->files->delete($path);

        return response()->noContent();
    }

    /** Mark or unmark a work as featured. The user's row is locked, so the limit holds. */
    public function feature(Request $request, int $work): WorkResource
    {
        $featured = $request->validate(['featured' => ['required', 'boolean']]);

        $row = DB::transaction(function () use ($request, $work, $featured) {
            $this->lockUser($request);
            $row = $request->user()->works()->lockForUpdate()->findOrFail($work);
            $place = $row->featured_position;

            if (filter_var($featured['featured'], FILTER_VALIDATE_BOOLEAN)) {
                if ($place === null) {
                    $taken = $request->user()->works()->whereNotNull('featured_position')->count();
                    abort_if($taken >= Work::MAX_FEATURED, 409, 'Only '.Work::MAX_FEATURED.' works can be featured. Unfeature one first.');

                    $row->featured_position = $taken + 1;
                    $row->save();
                }
            } elseif ($place !== null) {
                $row->featured_position = null;
                $row->save();
                $this->closeGap($request, $place);
            }

            return $row;
        });

        return new WorkResource($row);
    }

    /** The work's file, to its owner only. It answers byte ranges, so a video can be scrubbed. */
    public function file(Request $request, int $work): BinaryFileResponse
    {
        $path = $this->own($request, $work)->file_path;
        $disk = Storage::disk('local');

        abort_unless($disk->exists($path), 404);

        $response = response()->file($disk->path($path), ['X-Content-Type-Options' => 'nosniff']);

        // A file response is public unless told otherwise.
        return $response->setPrivate()->setMaxAge(86400);
    }

    /**
     * Fill and save the work with its new file, if one was sent. The row of an existing work is
     * locked and read again first, so saves at the same moment take turns and each deletes the
     * file the one before it left. The old file is deleted only after the row is saved, and a
     * new one is deleted again if saving fails.
     */
    private function save(Work $work, StoreWorkRequest $request): Work
    {
        $file = $request->file('file');
        $newPath = $file ? $this->files->store($file, $request->user()->id) : null;

        try {
            [$work, $oldPath] = DB::transaction(function () use ($work, $request, $file, $newPath) {
                if ($work->exists) {
                    $work = $request->user()->works()->lockForUpdate()->findOrFail($work->id);
                }

                $oldPath = $work->file_path;
                $work->fill($request->columns());

                if ($newPath !== null) {
                    $work->file_path = $newPath;
                    $work->file_name = mb_substr($file->getClientOriginalName(), 0, 255);
                    $work->file_size = $file->getSize();
                }

                $work->save();

                return [$work, $oldPath];
            });
        } catch (Throwable $failure) {
            $this->files->delete($newPath);

            throw $failure;
        }

        if ($oldPath !== $work->file_path) {
            $this->files->delete($oldPath);
        }

        return $work;
    }

    /** Move the places after a freed one down by one, lowest first so none collide. */
    private function closeGap(Request $request, ?int $freed): void
    {
        if ($freed === null) {
            return;
        }

        $request->user()->works()->where('featured_position', '>', $freed)
            ->reorder('featured_position')->get()
            ->each(function (Work $later) {
                $later->featured_position--;
                $later->save();
            });
    }

    /** One featured change at a time for this user. */
    private function lockUser(Request $request): void
    {
        User::query()->whereKey($request->user()->id)->lockForUpdate()->first();
    }

    /** One of the signed-in user's works, or 404. */
    private function own(Request $request, int $id): Work
    {
        return $request->user()->works()->findOrFail($id);
    }
}
