<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Comments and replies on Library works and blog posts. One is the owner's (`user_id`,
     * whose name comes from the profile) or, once pages are public, a visitor's without an
     * account (`visitor_hash` and a typed `name`); Laravel must fill one of the two. A
     * visitor's comment waits for approval. No foreign key can point at two tables, so
     * deleting a work or post must delete its comments in code.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('visitor_hash', 64)->nullable();
            $table->string('name', 50)->nullable(); // a visitor's
            $table->string('commentable_type'); // which kind of thing
            $table->unsignedBigInteger('commentable_id'); // which one
            // The comment replied to; its replies go with it.
            $table->foreignId('parent_id')->nullable()->constrained('comments')->cascadeOnDelete();
            $table->string('body', 500);
            $table->boolean('is_approved')->default(false);
            $table->timestamps();

            // "This work's comments, newest first".
            $table->index(['commentable_type', 'commentable_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
