<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\FindsOwnLead;

/**
 * Changing a lead: the same rules as adding one, and every field is sent again.
 */
class UpdateLeadRequest extends StoreLeadRequest
{
    use FindsOwnLead;

    /** Look the lead up first, then tidy the input as for a new lead. */
    protected function prepareForValidation(): void
    {
        $this->lead();

        parent::prepareForValidation();
    }
}
