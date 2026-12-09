<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Which experiences the Profile page shows, and in what order: 1, 2 or 3, or null for "not
     * shown". The unique index stops two experiences of one user taking the same place;
     * PostgreSQL allows any number of nulls in a unique index. That at most 3 are chosen is
     * enforced in Laravel.
     */
    public function up(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->unsignedSmallInteger('profile_position')->nullable()->after('details');
            $table->unique(['user_id', 'profile_position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'profile_position']);
            $table->dropColumn('profile_position');
        });
    }
};
