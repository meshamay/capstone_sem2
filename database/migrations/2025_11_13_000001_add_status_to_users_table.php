<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // This line is correct
            $table->string('resident_id', 15)->nullable()->unique()->after('id');

            // This line is correct
            $table->enum('status', ['pending', 'accepted', 'archived'])
                  ->default('accepted')
                  ->after('user_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // FIX: You must drop both columns here
            $table->dropColumn(['resident_id', 'status']);
        });
    }
};