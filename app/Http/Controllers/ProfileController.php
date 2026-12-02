<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProfileResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProfileController extends Controller
{
    /**
     * The signed-in user's own profile, or 204 No Content when none has been made yet (the app
     * sends resources without a `data` wrapper, see AppServiceProvider). It never takes an
     * id from the address, so nobody can read another user's profile.
     */
    public function show(Request $request): ProfileResource|Response
    {
        $profile = $request->user()->profile;

        return $profile === null
            ? response()->noContent()
            : new ProfileResource($profile);
    }
}
