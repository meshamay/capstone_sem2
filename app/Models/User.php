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
        'resident_id',
        'last_name',
        'first_name',
        'middle_name',
        'suffix',
        'photo_path',
        'gender',
        'age',
        'civil_status',
        'birthdate',
        'citizenship',
        'place_of_birth',
        'contact_number',
        'email',
        'id_front_path',
        'id_back_path',
        'address',
        'username',
        'password',
        'user_type',
        'role',
        'status',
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
        'birthdate' => 'date',
    ];

    /**
     * Define the relationship: A User (Resident) can have many Document Requests.
     */
    public function documentRequests()
    {
        // Links to the DocumentRequest model using the foreign key 'resident_id'
        return $this->hasMany(DocumentRequest::class, 'resident_id');
    }

    /**
     * The "booted" method of the model.
     * This hook ensures the resident_id is unique and sequential.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Only generate a Resident ID if one wasn't provided (e.g., for Admins/Staff)
            if (empty($user->resident_id)) {
                
                // 1. Find the user with the highest existing resident_id string
                $latestUserWithResidentId = self::where('resident_id', 'like', 'RS-%')
                    ->orderBy('resident_id', 'desc')
                    ->withTrashed() // Crucial: Check soft-deleted records to prevent reuse
                    ->first();

                if ($latestUserWithResidentId) {
                    // Extract the numeric part (e.g., '00012') and convert to integer (12)
                    $latestNumber = (int) substr($latestUserWithResidentId->resident_id, 3);
                    $nextNumber = $latestNumber + 1;
                } else {
                    // If no RS- prefix exists yet, start from 1
                    $nextNumber = 1;
                }

                // Format the ID back to the 'RS-000XX' structure
                $user->resident_id = 'RS-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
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