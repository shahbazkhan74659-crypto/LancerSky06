<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A freelancer's leads and clients (a client is a lead whose status is "won"). `needs` is a
     * list and `assessment` holds the optional target customer, technical scope and score with
     * their notes; both are read and written as a whole, so they are jsonb. The allowed
     * categories, towns, needs and statuses are to be enforced in Laravel.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('number'); // shown as LD-001, counted per user

            // The business
            $table->string('name', 80);
            $table->string('category', 40);
            $table->string('city', 40);
            $table->string('address', 120)->nullable();

            // How to reach it (business contacts only)
            $table->string('contact', 60)->nullable(); // contact person
            $table->string('role', 60)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email', 254)->nullable();
            $table->string('website', 255)->nullable();
            $table->string('social', 120)->nullable();

            // What it needs
            $table->jsonb('needs')->default('[]');
            $table->text('description')->nullable();
            $table->unsignedInteger('value')->default(0); // estimated first pitch, in whole rupees
            $table->jsonb('assessment')->nullable();

            // Tracking
            $table->string('status', 20)->default('new');
            $table->boolean('priority')->default(false);
            $table->date('follow_up_on')->nullable();
            $table->string('follow_up_note', 200)->nullable();

            $table->timestamps();

            // One LD number per user. This index also serves "my leads".
            $table->unique(['user_id', 'number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
