<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // ✅ এখানে 'image' যোগ করা হয়েছে
    protected $fillable = ['name_ar', 'name_en', 'icon', 'image', 'sort_order', 'is_active'];

    protected $appends = ['name'];

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $locale === 'en' ? ($this->name_en ?: $this->name_ar) : $this->name_ar;
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}