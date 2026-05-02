<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSize extends Model
{
    protected $fillable = [
        'product_id', 'name_ar', 'name_en', 'price_modifier',
        'servings', 'calories', 'is_default', 'sort_order'
    ];
    
    protected $casts = [
        'price_modifier' => 'decimal:2',
        'is_default' => 'boolean',
    ];
    
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}