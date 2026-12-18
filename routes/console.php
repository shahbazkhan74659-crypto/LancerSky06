<?php

use Illuminate\Foundation\Inspiring;
use App\Models\DailyTask;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Follow-up reminders: often, because a follow-up can be set for today at any hour. Safe to repeat.
Schedule::command('followups:remind')->everyFifteenMinutes()->withoutOverlapping();

// A task's day ends at midnight in India.
Schedule::command('tasks:expire')->dailyAt('00:05')->timezone(DailyTask::TIMEZONE)->withoutOverlapping();
