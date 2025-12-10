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
        Schema::create('document_requests', function (Blueprint $table) {
            $table->id();
            
            // 1. Foreign Key: Who requested the document?
            // 'cascade' means if the user is deleted, their requests are also deleted.
            $table->foreignId('resident_id')->constrained('users')->onDelete('cascade');

            // 2. Tracking Number (Added this!)
            // Unique identifier for the request (e.g., DOC-ABC12345)
            $table->string('tracking_number')->unique()->nullable();

            // 3. Request Details
            $table->string('document_type'); // e.g., Barangay Clearance
            $table->string('purpose');       // e.g., Employment
            
            // 4. Status & Timestamps
            // Default status is 'pending' when first created.
            $table->enum('status', ['pending', 'in progress', 'completed', 'rejected'])->default('pending');
            $table->timestamp('date_requested')->useCurrent(); // Auto-fills with current time

            // 5. Admin Handling
            // Who processed this request? If the admin is deleted, set this column to NULL (don't delete the request).
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');

            // 6. System Fields
            $table->softDeletes(); // Allows "archiving" without permanent deletion
            $table->timestamps();  // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_requests');
    }
};