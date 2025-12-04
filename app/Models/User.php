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
        'role',       // <-- ADDED THIS so you can save 'super admin' role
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
     * The "booted" method of the model.
     */
    protected static function boot()
    {
        parent::boot();

        // This event runs every time a new user is being created.
        static::creating(function ($user) {
            // FIX: Only generate a Resident ID if one wasn't provided manually.
            // This allows us to create 'SA-00001' for admins without it getting overwritten.
            if (empty($user->resident_id)) {
                $maxId = self::withTrashed()->max('id') ?? 0;
                $nextId = $maxId + 1;
                $user->resident_id = 'RS-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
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
