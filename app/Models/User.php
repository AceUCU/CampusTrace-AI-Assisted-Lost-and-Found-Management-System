<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'middle_initial',
        'last_name',
        'student_id',
        'email',
        'contact_number',
        'password',
        'role',
        'profile_picture',
        'is_active',
        'last_seen_at',

        // Administrator details saved when an account is disabled.
        'disabled_by_name',
        'disabled_by_email',
        'disabled_by_contact_number',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    /**
     * Administrator who disabled this account.
     */
    public function disablingAdmin()
    {
        return $this->belongsTo(
            User::class,
            'disabled_by_email',
            'email'
        );
    }
}