<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'resident_id',    // <-- Your auto-generated ID
        'last_name',
        'first_name',
        'middle_name',
        'suffix',
        'photo_path',     // <-- CORRECTED: Matches migration
        'gender',
        'age',            // <-- ADDED: Matches migration
        'civil_status',
        'birthdate',            // <-- CORRECTED: Matches migration (date of birth)
        'citizenship',
        'place_of_birth',
        'contact_number',
        'email',
        'id_front_path',  // <-- CORRECTED: Matches migration
        'id_back_path',   // <-- CORRECTED: Matches migration
        'address',
        'username',
        'password',
        'user_type',      // <-- ADDED: For roles
        'status',         // <-- CORRECTED: from 'registration_status' to 'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'birthdate' => 'date', // <-- CORRECTED: Casts the 'birthdate' column to a Carbon date object
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function boot()
    {
        parent::boot();

        // This event runs every time a new user is being created.
        static::creating(function ($user) {
            // Check for the highest existing user ID (including archived ones) to prevent duplicates.
            $maxId = self::withTrashed()->max('id') ?? 0;
            $nextId = $maxId + 1;
            
            // Generate the resident ID in the 'RS-00001' format.
            $user->resident_id = 'RS-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Accessor to get the user's full name.
     */
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}