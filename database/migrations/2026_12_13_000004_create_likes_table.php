<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Likes on Library works and blog posts. A like is the owner's (`user_id`) or, once pages
     * are public, a visitor's without an account (`visitor_hash`, a hash of their browser's
     * cookie); Laravel must fill exactly one of the two. It is never edited, so there is no
     * `updated_at`. No foreign key can point at two tables, so deleting a work or post must
     * delete its likes in code.
     */
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('visitor_hash', 64)->nullable();
            $table->string('likeable_type'); // which kind of thing
            $table->unsignedBigInteger('likeable_id'); // which one
            $table->timestamp('created_at')->useCurrent();

            // One like each. Nulls never clash, so each rule covers only its own kind of liker.
            // Both start with the liked thing, which also serves counting its likes.
            $table->unique(['likeable_type', 'likeable_id', 'user_id']);
            $table->unique(['likeable_type', 'likeable_id', 'visitor_hash']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
