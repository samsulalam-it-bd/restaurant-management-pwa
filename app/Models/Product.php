<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name_ar', 'name_en', 'description_ar', 'description_en', 'video_url',
        'category_id', 'regular_price', 'sale_price', 'sale_start',
        'sale_end', 'calories', 'prep_time', 'prep_time_minutes', 'servings',
        'spice_level', 'stock_quantity', 'low_stock_threshold',
        'is_active', 'in_stock', 'is_featured', 'view_count', 'order_count',
        'rating_avg', 'rating_count', 'rating',
        // JSON columns for images, extras, suggestions
        'images', 'primary_image',
        'suggested_products', 'suggested_drinks',
        'addons', 'sizes',
    ];

    protected $casts = [
        'sale_start'         => 'datetime',
        'sale_end'           => 'datetime',
        'is_active'          => 'boolean',
        'is_featured'        => 'boolean',
        'spice_level'        => 'integer',
        // JSON fields auto-decoded
        'images'             => 'array',
        'suggested_products' => 'array',
        'suggested_drinks'   => 'array',
        'addons'             => 'array',
        'sizes'              => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class)->orderBy('sort_order');
    }

    public function modifiers(): HasMany
    {
        return $this->hasMany(ProductModifier::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }
}