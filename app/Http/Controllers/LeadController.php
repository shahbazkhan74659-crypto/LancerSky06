<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleFollowUpRequest;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Http\Requests\UpdateLeadStatusRequest;
use App\Http\Resources\LeadResource;
use App\Models\Lead;
use App\Models\User;
use App\Notifications\FollowUpDue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

/**
 * The signed-in user's leads and clients. An id is only ever looked up among that user's own
 * rows, so someone else's id is answered like a missing one: 404. Every change adds an entry
 * to the lead's timeline.
 */
class LeadController extends Controller
{
    // The stage names written in the timeline.
    private const STATUS_LABELS = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'replied' => 'Replied',
        'talks' => 'In Talks',
        'won' => 'Won',
        'lost' => 'Lost',
        'not-interested' => 'Not Interested',
    ];

    /** All of them, newest first, each with its notes and timeline. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return LeadResource::collection(
            $request->user()->leads()->with(['notes', 'activities'])->get()
        );
    }

    public function show(Request $request, int $lead): LeadResource
    {
        return $this->withHistory($this->own($request, $lead));
    }

    /** Laravel answers 201 for a model that was just created. */
    public function store(StoreLeadRequest $request): LeadResource
    {
        $lead = DB::transaction(function () use ($request) {
            // Locking the user's row makes two saves at once take turns, so they cannot
            // both get the same LD number.
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();

            $lead = $user->leads()->make($request->columns());
            $lead->number = (int) $user->leads()->reorder()->max('number') + 1;
            $lead->save();

            $this->log($lead, 'created', 'Lead added to your register.');

            return $lead;
        });

        return $this->withHistory($lead);
    }

    public function update(UpdateLeadRequest $request): LeadResource
    {
        $lead = $request->lead();

        DB::transaction(function () use ($request, $lead) {
            $lead->fill($request->columns());
            $statusChanged = $lead->isDirty('status');
            $lead->save();

            if ($statusChanged) {
                $this->logStatus($lead);
            } else {
                $this->log($lead, 'updated', 'Details updated.');
            }
        });

        return $this->withHistory($lead);
    }

    /** The stage buttons of the case file and the dropdown on the board. */
    public function updateStatus(UpdateLeadStatusRequest $request): LeadResource
    {
        $lead = $request->lead();
        $status = $request->validated('status');

        // Choosing the stage it is already in changes nothing.
        if ($lead->status !== $status) {
            DB::transaction(function () use ($lead, $status) {
                $lead->update(['status' => $status]);
                $this->logStatus($lead);
            });
        }

        return $this->withHistory($lead);
    }

    public function scheduleFollowUp(ScheduleFollowUpRequest $request): LeadResource
    {
        $lead = $request->lead();

        DB::transaction(function () use ($request, $lead) {
            $lead->update([
                'follow_up_on' => $request->validated('date'),
                'follow_up_note' => $request->validated('note'),
            ]);
            $this->log($lead, 'followup', 'Follow-up scheduled.');
            $this->clearReminders($lead);
        });

        return $this->withHistory($lead);
    }

    /** "Mark done": clears the follow-up. With none scheduled there is nothing to do. */
    public function completeFollowUp(Request $request, int $lead): LeadResource
    {
        $lead = $this->own($request, $lead);

        if ($lead->follow_up_on !== null) {
            DB::transaction(function () use ($lead) {
                $lead->update(['follow_up_on' => null, 'follow_up_note' => null]);
                $this->log($lead, 'followup-done', 'Follow-up completed.');
                $this->clearReminders($lead);
            });
        }

        return $this->withHistory($lead);
    }

    /** The notes and timeline go with it (cascade delete in the database). */
    public function destroy(Request $request, int $lead): Response
    {
        $lead = $this->own($request, $lead);
        $this->clearReminders($lead);
        $lead->delete();

        return response()->noContent();
    }

    /** A follow-up that was moved, done or deleted no longer needs its "due" notifications. */
    private function clearReminders(Lead $lead): void
    {
        DatabaseNotification::query()->where('type', FollowUpDue::class)->where('data->lead_id', $lead->id)->delete();
    }

    /** One of the signed-in user's leads, or 404. */
    private function own(Request $request, int $id): Lead
    {
        return $request->user()->leads()->findOrFail($id);
    }

    /** The answer to every request about one lead: the lead with its notes and timeline. */
    private function withHistory(Lead $lead): LeadResource
    {
        return new LeadResource($lead->load(['notes', 'activities']));
    }

    private function log(Lead $lead, string $type, string $text): void
    {
        $lead->activities()->create(['type' => $type, 'text' => $text]);
    }

    private function logStatus(Lead $lead): void
    {
        $this->log($lead, 'status', 'Marked “'.self::STATUS_LABELS[$lead->status].'”.');
    }
}
