<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The pictures of an experience: certificate, screenshot or gallery. The file itself is
     * on the private disk; a row only describes it. Deleting a row (also by cascade) does
     * not delete the file, so the code that deletes must do that.
     */
    public function up(): void
    {
        Schema::create('experience_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained()->cascadeOnDelete();
            $table->string('purpose', 20);
            $table->string('path');
            $table->string('original_name');
            $table->unsignedInteger('size'); // bytes
            $table->string('caption', 80)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            // One picture per slot. It also serves as the index on experience_id.
            $table->unique(['experience_id', 'purpose', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experience_images');
    }
};
