<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'full_name',
        'email',
        'phone',
        'address',
        'password',
        'settings',
    ];

    protected $casts = [
        'email_verified_at' =>'datetime',
        'settings'=>'array',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
