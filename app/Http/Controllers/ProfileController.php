<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Services\AvatarService;
use App\Services\ExperienceService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Every method works on `$request->user()` only and never takes an id from the address, so
 * nobody can read or change another user's profile or photo.
 */
class ProfileController extends Controller
{
    /**
     * The signed-in user's own profile, or 204 No Content when none has been made yet (the app
     * sends resources without a `data` wrapper, see AppServiceProvider).
     */
    public function show(Request $request): ProfileResource|Response
    {
        $profile = $request->user()->profile;

        return $profile === null
            ? response()->noContent()
            : new ProfileResource($profile);
    }

    /**
     * Create or update the signed-in user's profile, and replace or remove its photo.
     */
    public function update(
        UpdateProfileRequest $request,
        AvatarService $avatars,
        ExperienceService $experiences,
    ): ProfileResource
    {
        $user = $request->user();
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            try {
                $newPhoto = $avatars->store($request->file('photo'), $user->id);
            } catch (RuntimeException) {
                throw ValidationException::withMessages([
                    'photo' => 'That photo could not be read. Use a JPG or PNG file.',
                ]);
            }
        }

        $profile = $user->profile()->first() ?? $user->profile()->make();
        $oldPhoto = $profile->photo_path;

        $profile->fill($request->safe()->except(['photo', 'remove_photo', 'shown_experiences']));

        if ($newPhoto !== null) {
            $profile->photo_path = $newPhoto;
        } elseif ($request->boolean('remove_photo')) {
            $profile->photo_path = null;
        }

        try {
            $profile->save();
        } catch (Throwable $failure) {
            $avatars->delete($newPhoto); // the new file would be left unused

            throw $failure;
        }

        $experiences->showOnProfile($user, $request->validated('shown_experiences', []));

        // Only now is the old file unused.
        if ($oldPhoto !== null && $oldPhoto !== $profile->photo_path) {
            $avatars->delete($oldPhoto);
        }

        return new ProfileResource($profile);
    }

    /**
     * The signed-in user's own photo. The file is on the private disk, so it can only be
     * read through this route.
     */
    public function photo(Request $request): StreamedResponse
    {
        $path = $request->user()->profile()->value('photo_path');
        $disk = Storage::disk('local');

        abort_if($path === null || ! $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
