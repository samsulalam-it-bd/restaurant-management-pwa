<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'discount', 'min_order',
        'max_usage', 'used_count', 'expiry', 'is_active'
    ];
    
    protected $casts = [
        'discount' => 'decimal:2',
        'min_order' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}