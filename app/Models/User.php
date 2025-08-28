<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     * (Keep this **single** $fillable to avoid the "Cannot redeclare $fillable" error.)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'specialty',
        'is_admin',
        'birthday',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthday'          => 'date',
        'is_admin'          => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return (bool) ($this->is_admin ?? false);
    }
}
