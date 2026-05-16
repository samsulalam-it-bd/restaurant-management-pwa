<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'phone', 'name', 'email', 'fcm_token', 'default_address', 
        'default_lat', 'default_lng', 'total_orders', 
        'total_spent', 'loyalty_points'
    ];
    
    protected $casts = [
        'total_orders' => 'integer',
        'loyalty_points' => 'integer',
    ];
    
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
    
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}