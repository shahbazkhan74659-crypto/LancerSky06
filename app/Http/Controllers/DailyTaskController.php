<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDailyTaskRequest;
use App\Http\Requests\UpdateDailyTaskRequest;
use App\Http\Resources\DailyTaskResource;
use App\Models\DailyTask;
use App\Support\DailyTaskExpiry;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * The signed-in user's tasks for today. A task lives for its day in India only: asking for the
 * list first deletes the older ones and says how many there were. An id is only looked up among
 * that user's tasks of today, so anyone else's, or an expired one, is a 404.
 */
class DailyTaskController extends Controller
{
    /**
     * Today's tasks, and what has just expired (null when nothing did).
     *
     * @return array{tasks: mixed, expired: array{done: int, notDone: int}|null}
     */
    public function index(Request $request): array
    {
        $expired = DailyTaskExpiry::run($request->user());

        return [
            'tasks' => DailyTaskResource::collection(
                $request->user()->dailyTasks()->whereDate('task_date', DailyTask::today())->get(),
            ),
            'expired' => $expired,
        ];
    }

    /** Laravel answers 201 for a resource that was just created. */
    public function store(StoreDailyTaskRequest $request): DailyTaskResource
    {
        $task = $request->user()->dailyTasks()->make($request->validated());
        $task->task_date = DailyTask::today();
        $task->is_done = false;
        $task->save();

        return new DailyTaskResource($task);
    }

    /** The request looks the task up itself, before validating. */
    public function update(UpdateDailyTaskRequest $request): DailyTaskResource
    {
        $task = $request->ownTask();
        $task->update(['is_done' => $request->boolean('done')]);

        return new DailyTaskResource($task);
    }

    public function destroy(Request $request, int $task): Response
    {
        $request->user()->dailyTasks()
            ->whereDate('task_date', DailyTask::today())
            ->findOrFail($task)
            ->delete();

        return response()->noContent();
    }
}
