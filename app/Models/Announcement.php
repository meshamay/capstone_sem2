<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable; // <--- Kept as requested
use Carbon\Carbon;

class Announcement extends Model
{
    // Added Notifiable back to the traits
    use HasFactory, SoftDeletes, Notifiable; 

    protected $fillable = [
        'title',
        'content',
        'image_path',
        'start_date',
        'end_date',
        'status', 
        'created_by',
    ];

    // We cast these to 'date' or 'datetime' so Carbon functions work
    protected $casts = [
        'start_date' => 'datetime', 
        'end_date' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // --- Helper for the UI ---
    // This calculates the status label dynamically based on today's date
    public function getDisplayStatusAttribute()
    {
        $now = Carbon::today();

        if ($this->end_date < $now) {
            return 'Ended';
        } elseif ($this->status === 'inactive') {
            return 'Inactive';
        } elseif ($this->start_date > $now) {
            return 'Upcoming';
        } else {
            return 'Ongoing';
        }
    }

    // Scopes for filtering
    public function scopeOngoing($query)
    {
        $now = Carbon::today();
        return $query->where('start_date', '<=', $now)
                     ->where(function ($q) use ($now) {
                         $q->where('end_date', '>=', $now)
                           ->orWhereNull('end_date');
                     })
                     ->where('status', '!=', 'inactive');
    }

    public function scopeEnded($query)
    {
        $now = Carbon::today();
        return $query->where('end_date', '<', $now);
    }
}