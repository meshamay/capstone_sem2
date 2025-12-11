<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'transaction_no',
        'incident_date',
        'incident_time',
        'defendant_name',
        'defendant_address',
        'level_urgency',
        'complaint_type',
        'complaint_statement',
        'status',
        'date_completed',
    ];

    /**
     * Get the user who filed the complaint.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // NOTE: The model definition ends here.
}