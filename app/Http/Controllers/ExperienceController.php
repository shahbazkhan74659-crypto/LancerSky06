<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExperienceRequest;
use App\Http\Requests\UpdateExperienceRequest;
use App\Http\Resources\ExperienceResource;
use App\Models\Experience;
use App\Services\ExperienceService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * The signed-in user's experiences. An id is only ever looked up among that user's own rows,
 * so someone else's id is answered like a missing one: 404.
 */
class ExperienceController extends Controller
{
    public function __construct(private readonly ExperienceService $experiences) {}

    /** All of them, newest start date first. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return ExperienceResource::collection(
            $request->user()->experiences()->with('images')
                ->latest('start_date')->latest('id')->get()
        );
    }

    public function show(Request $request, int $experience): ExperienceResource
    {
        return new ExperienceResource($this->own($request, $experience));
    }

    /** Laravel answers 201 for a resource that was just created. */
    public function store(StoreExperienceRequest $request): ExperienceResource
    {
        return new ExperienceResource(
            $this->experiences->create($request->user(), $request->columns())
        );
    }

    /** The request looks the experience up itself, because its rules depend on the type. */
    public function update(UpdateExperienceRequest $request): ExperienceResource
    {
        return new ExperienceResource(
            $this->experiences->update($request->experience(), $request->columns())
        );
    }

    public function destroy(Request $request, int $experience): Response
    {
        $this->experiences->delete($this->own($request, $experience));

        return response()->noContent();
    }

    /** One of the signed-in user's experiences, or 404. */
    private function own(Request $request, int $id): Experience
    {
        return $request->user()->experiences()->findOrFail($id);
    }
}
