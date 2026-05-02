<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'customer_id', 'rating',
        'comment', 'photos', 'is_approved', 'is_featured', 'admin_response'
    ];
    
    protected $casts = [
        'rating' => 'integer',
        'photos' => 'array',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
    ];
    
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}