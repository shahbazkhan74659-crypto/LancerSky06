<?php

namespace App\Http\Requests\Concerns;

use App\Models\Lead;

/**
 * For requests about one lead. The lead is looked up before the rules run, and only among the
 * signed-in user's own, so someone else's id is a 404 whatever the body holds.
 */
trait FindsOwnLead
{
    private ?Lead $ownLead = null;

    protected function prepareForValidation(): void
    {
        $this->lead();
    }

    /** The signed-in user's lead named by the address, or 404. */
    public function lead(): Lead
    {
        return $this->ownLead ??= $this->user()->leads()
            ->findOrFail((int) $this->route('lead'));
    }
}
