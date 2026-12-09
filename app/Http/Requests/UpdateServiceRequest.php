<?php

namespace App\Http\Requests;

use App\Models\Service;

/**
 * Changing a service: the same rules as creating one, and every field is sent again.
 */
class UpdateServiceRequest extends StoreServiceRequest
{
    private ?Service $service = null;

    /** Look the service up first, so a stranger's id is a 404 whatever the body holds. */
    protected function prepareForValidation(): void
    {
        $this->service();

        parent::prepareForValidation();
    }

    /** The signed-in user's service named by the address, or 404. */
    public function service(): Service
    {
        return $this->service ??= $this->user()->services()
            ->findOrFail((int) $this->route('service'));
    }
}
