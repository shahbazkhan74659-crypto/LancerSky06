<?php

namespace App\Http\Requests;

use App\Models\DailyTask;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Ticking or unticking a task of today.
 */
class UpdateDailyTaskRequest extends FormRequest
{
    private ?DailyTask $ownTask = null;

    public function authorize(): bool
    {
        return true;
    }

    /** Look the task up first, so a stranger's or an expired id is a 404 whatever is sent. */
    protected function prepareForValidation(): void
    {
        $this->ownTask();
    }

    /** The signed-in user's task of today named by the address, or 404. */
    public function ownTask(): DailyTask
    {
        return $this->ownTask ??= $this->user()->dailyTasks()
            ->whereDate('task_date', DailyTask::today())
            ->findOrFail((int) $this->route('task'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'done' => ['required', 'boolean'],
        ];
    }
}
