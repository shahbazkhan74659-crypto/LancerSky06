<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The owner's Library works: logos, thumbnails and videos, one file each. The allowed
     * `scope` and `type` values, the file types and sizes (image 10 MB, MP4 100 MB) and the
     * limit of 3 featured works are to be enforced in Laravel. The "Added" date is `created_at`.
     */
    public function up(): void
    {
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('scope', 10); // client, personal
            $table->string('type', 10); // logo, thumbnail, video
            $table->string('title', 80);
            $table->string('tagline', 120);
            $table->string('file_path'); // the file's path, not the file
            $table->string('file_name'); // as it was uploaded
            $table->unsignedInteger('file_size'); // bytes
            $table->unsignedSmallInteger('duration')->nullable(); // seconds, videos only
            $table->unsignedSmallInteger('featured_position')->nullable(); // 1 to 3
            $table->timestamps();

            // "My works, newest first". PostgreSQL does not index a foreign key itself.
            $table->index(['user_id', 'created_at']);
            // Two works cannot share a featured place; any number may have none (null).
            $table->unique(['user_id', 'featured_position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};
