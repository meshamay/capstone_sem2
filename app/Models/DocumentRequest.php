<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class DocumentRequest extends Model
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     * (Optional if table name follows convention, but good for safety)
     */
    protected $table = 'document_requests';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'resident_id',      // Links to the User who requested it
        'document_type',    // Clearance, Certificate, etc.
        'purpose',          // Reason for request
        'date_requested',   // When they clicked submit
        'status',           // pending, in progress, completed
        'processed_by',     // Admin who touched it
        'tracking_number' // <--- Add this if you added it to your migration!
    ];

    /**
     * Relationship: A request belongs to ONE Resident (User).
     */
    public function resident()
    {
        return $this->belongsTo(User::class, 'resident_id');
    }

    /**
     * Relationship: A request is processed by ONE Admin (User).
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}