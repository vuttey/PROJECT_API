<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Users extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'staff_id',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}