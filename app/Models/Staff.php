<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'password_hash', 'role', 
        'status', 'permissions', 'is_active', 'last_login', 'fcm_token'
    ];
    
    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
    ];
}