<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A lead's timeline, written by the app: created, updated, status, note, followup and
     * followup-done. History is never edited, so there is no updated_at. The "last follow-up"
     * date is the newest followup-done entry.
     */
    public function up(): void
    {
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('text', 200);
            $table->timestamp('created_at')->useCurrent();

            // "This lead's timeline, newest first".
            $table->index(['lead_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_activities');
    }
};
