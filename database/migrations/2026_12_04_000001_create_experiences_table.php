<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A user's experiences (job, freelance, internship or projects). What every type shares
     * has its own column; what belongs to one type only goes in `details`. The limit of 15,
     * the allowed values and the date order are to be enforced in Laravel.
     */
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('kind', 20)->nullable(); // the freelance layout only
            $table->string('title', 100);
            $table->string('company', 80)->nullable(); // company or client; empty for projects
            $table->string('link', 2048)->nullable();
            $table->string('location', 40)->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('description', 200);
            $table->string('about', 2000)->nullable();
            $table->jsonb('details')->default('{}');
            $table->timestamps();

            // "My experiences, newest first". PostgreSQL does not index a foreign key itself.
            $table->index(['user_id', 'start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
