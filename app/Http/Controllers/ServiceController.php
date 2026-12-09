<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Services\ServiceCatalogue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * The signed-in user's services. An id is only ever looked up among that user's own rows,
 * so someone else's id is answered like a missing one: 404.
 */
class ServiceController extends Controller
{
    public function __construct(private readonly ServiceCatalogue $services) {}

    /** All of them, oldest first (the order of the page). */
    public function index(Request $request): AnonymousResourceCollection
    {
        return ServiceResource::collection($request->user()->services()->get());
    }

    public function show(Request $request, int $service): ServiceResource
    {
        return new ServiceResource($this->own($request, $service));
    }

    /** Laravel answers 201 for a resource that was just created. */
    public function store(StoreServiceRequest $request): ServiceResource
    {
        return new ServiceResource(
            $this->services->create($request->user(), $request->columns())
        );
    }

    /** The request looks the service up itself, so a stranger's id fails before validation. */
    public function update(UpdateServiceRequest $request): ServiceResource
    {
        return new ServiceResource(
            $this->services->update($request->service(), $request->columns())
        );
    }

    public function destroy(Request $request, int $service): Response
    {
        $this->services->delete($this->own($request, $service));

        return response()->noContent();
    }

    /** The pitch was copied: add one to the count and answer with the service. */
    public function use(Request $request, int $service): ServiceResource
    {
        return new ServiceResource($this->services->markUsed($this->own($request, $service)));
    }

    /** One of the signed-in user's services, or 404. */
    private function own(Request $request, int $id): Service
    {
        return $request->user()->services()->findOrFail($id);
    }
}
