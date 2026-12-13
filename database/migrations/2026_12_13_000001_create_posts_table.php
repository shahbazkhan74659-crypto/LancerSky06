<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The owner's blog posts, written in Markdown. A draft needs only a title and a date, so
     * `excerpt` and `body` may be empty; publishing requires them, and that rule, the body limit
     * (20,000 characters), the 6 tags and the allowed `section` and `status` values are to be
     * enforced in Laravel. Reading time is worked out from `body`, so it is not stored.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->string('subtitle', 180)->nullable();
            $table->string('excerpt', 160)->nullable();
            $table->text('body')->nullable(); // Markdown
            $table->string('section', 20)->default('case'); // case, tech, ops
            $table->string('status', 20)->default('draft'); // draft, published
            $table->date('posted_on');
            $table->jsonb('tags')->default('[]');
            $table->string('cover_path')->nullable(); // the file's path, not the image
            $table->string('metric', 40)->nullable(); // "Key result"
            $table->timestamps();

            // "My posts, newest first". PostgreSQL does not index a foreign key itself.
            $table->index(['user_id', 'posted_on']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
