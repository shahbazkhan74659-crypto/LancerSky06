<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A freelancer's reusable service propositions (title, short pitch text, key points and the
     * message to copy). `tags` and `points` are lists read and written as a whole, so they are
     * jsonb. `uses` counts how many times the pitch was copied. The limits (title 80, summary
     * 140, 1 to 8 tags, 4 to 6 points of 70 characters) are to be enforced in Laravel.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 80);
            $table->string('summary', 140);
            $table->jsonb('tags')->default('[]');
            $table->string('description', 300);
            $table->jsonb('points')->default('[]');
            $table->string('solution', 400)->nullable(); // "What you deliver"
            $table->string('hook', 140)->nullable();
            $table->string('pitch', 1000);
            $table->unsignedInteger('uses')->default(0); // times the pitch was copied
            $table->timestamps();

            // "My services, oldest first". PostgreSQL does not index a foreign key itself.
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
