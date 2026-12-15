<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The owner's coding and web projects. The allowed `type` and `status` values, the limit of
     * 8 tags and 20,000 characters of `body`, and the end date rule (none while in progress,
     * required otherwise) are to be enforced in Laravel.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 80);
            $table->string('summary', 300); // the brief
            $table->text('body')->nullable(); // Markdown
            $table->string('type', 10); // website, app, seo, design
            $table->string('status', 10); // progress, live, archived
            $table->jsonb('tags')->default('[]'); // technologies
            $table->date('started_on');
            $table->date('ended_on')->nullable(); // empty while in progress
            $table->string('cover_path')->nullable(); // the screenshot's path, not the file
            $table->string('live_url', 2048)->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->boolean('is_featured')->nullable(); // true or null, never false
            $table->timestamps();

            // "My projects, newest start first". PostgreSQL does not index a foreign key itself.
            $table->index(['user_id', 'started_on']);
            // One featured project per user; any number may hold null.
            $table->unique(['user_id', 'is_featured']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
