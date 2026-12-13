<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The owner's tasks for one day, one row each. A task is valid only on its `task_date`,
     * the day in India (the app runs on UTC): from the next day it has expired and is to be
     * deleted. That rule, and the message about it, belong to Laravel; nothing expires here.
     */
    public function up(): void
    {
        Schema::create('daily_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('task_date');
            $table->string('text', 200);
            $table->boolean('is_done')->default(false);
            $table->timestamps();

            // "My tasks for this day", and "my older ones" to delete.
            $table->index(['user_id', 'task_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_tasks');
    }
};
