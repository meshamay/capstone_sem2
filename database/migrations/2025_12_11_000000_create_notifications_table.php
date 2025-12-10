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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary(); // Laravel uses UUIDs for notifications
            $table->string('type');        // Stores class name (e.g. 'App\Notifications\DocumentRequested')
            $table->morphs('notifiable');  // Creates 'notifiable_id' and 'notifiable_type' automatically
            $table->text('data');          // Stores your message and link as JSON
            $table->timestamp('read_at')->nullable(); // Handles 'read' status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};