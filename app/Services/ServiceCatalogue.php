<?php

namespace App\Services;

use App\Models\Service;
use App\Models\User;

/**
 * The work behind saving, deleting and counting services. It takes values named like the
 * columns and does not check them: that is the job of the request that calls it.
 */
class ServiceCatalogue
{
    /**
     * Create a service for the user.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, array $data): Service
    {
        $service = $user->services()->create($data);

        // `uses` has its database default (0); load it so the answer shows it.
        return $service->refresh();
    }

    /**
     * Change a service. Its copy count and owner are not part of the data.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Service $service, array $data): Service
    {
        $service->update($data);

        return $service;
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }

    /**
     * One more copy of the pitch. The database adds the 1 itself, so two copies at the same
     * moment both count; reading the number and saving it back would lose one.
     */
    public function markUsed(Service $service): Service
    {
        $service->increment('uses');

        return $service;
    }
}
