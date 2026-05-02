<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Combo extends Model
{
    protected $fillable = [
        'name_ar', 'name_en', 'description_ar', 'description_en',
        'image', 'product_ids', 'combo_price', 'regular_total', 'is_active'
    ];

    protected $casts = [
        'product_ids' => 'array',
        'combo_price' => 'decimal:2',
        'regular_total' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
