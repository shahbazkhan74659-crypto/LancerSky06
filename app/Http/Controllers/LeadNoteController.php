<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadNoteRequest;
use App\Http\Resources\LeadResource;
use Illuminate\Support\Facades\DB;

/**
 * The notes on one of the signed-in user's leads.
 */
class LeadNoteController extends Controller
{
    /** Adds a note and answers with the lead, its notes and its timeline. */
    public function store(StoreLeadNoteRequest $request): LeadResource
    {
        $lead = $request->lead();

        DB::transaction(function () use ($request, $lead) {
            $lead->notes()->create(['body' => $request->validated('body')]);
            $lead->activities()->create(['type' => 'note', 'text' => 'Note added.']);
            // The lead counts as changed too.
            $lead->touch();
        });

        return new LeadResource($lead->load(['notes', 'activities']));
    }
}
