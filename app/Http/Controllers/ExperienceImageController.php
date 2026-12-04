<?php

namespace App\Http\Controllers;

use App\Enums\ImagePurpose;
use App\Http\Requests\StoreExperienceImageRequest;
use App\Http\Resources\ExperienceImageResource;
use App\Models\ExperienceImage;
use App\Services\ExperienceImageService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The pictures of the signed-in user's experiences. A picture is found only through that
 * user's experience, and only if it belongs to the one in the address; otherwise 404.
 */
class ExperienceImageController extends Controller
{
    public function __construct(private readonly ExperienceImageService $images) {}

    /** 201 for a new picture, 200 when the slot already had one. */
    public function store(StoreExperienceImageRequest $request): ExperienceImageResource
    {
        try {
            $image = $this->images->save(
                $request->experience(),
                ImagePurpose::from($request->validated('purpose')),
                (int) $request->validated('position'),
                $request->file('image'),
                $request->validated('caption'),
            );
        } catch (RuntimeException $failure) {
            report($failure);

            throw ValidationException::withMessages([
                'image' => 'That image could not be read. Use a JPG or PNG file.',
            ]);
        }

        return new ExperienceImageResource($image);
    }

    /** The picture itself; `?download=1` saves it as a file. */
    public function show(Request $request, int $experience, int $image): StreamedResponse
    {
        $picture = $this->own($request, $experience, $image);
        $disk = Storage::disk('local');

        abort_unless($disk->exists($picture->path), 404);

        $headers = [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ];

        // The stored file is always a JPEG, whatever the upload was called.
        $name = pathinfo($picture->original_name, PATHINFO_FILENAME).'.jpg';

        return $request->boolean('download')
            ? $disk->download($picture->path, $name, $headers)
            : $disk->response($picture->path, $name, $headers);
    }

    public function destroy(Request $request, int $experience, int $image): Response
    {
        $this->images->delete($this->own($request, $experience, $image));

        return response()->noContent();
    }

    private function own(Request $request, int $experience, int $image): ExperienceImage
    {
        return $request->user()->experiences()->findOrFail($experience)
            ->images()->findOrFail($image);
    }
}
