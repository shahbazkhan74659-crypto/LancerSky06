<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One profile per user. The unique user_id is what makes it one-to-one, and the
     * profile is deleted with its user. Skills stay in two JSON columns for now; the
     * limits (15 skills, 3 primary, primary a subset of skills) are enforced in Laravel.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('city', 60);
            $table->string('state', 60);
            $table->string('availability', 20)->default('available');
            $table->string('work_type', 40)->nullable();
            $table->string('portfolio_url', 2048)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('territory_focus', 40)->nullable();
            $table->string('primary_stack', 40)->nullable();
            $table->string('billing', 40)->nullable();
            $table->string('response_time', 40)->nullable();
            $table->jsonb('skills')->default('[]');
            $table->jsonb('primary_skills')->default('[]');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
