<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $fillable = ['session_id', 'customer_id', 'items_json', 'subtotal', 'expires_at'];
    
    protected $casts = [
        'items_json' => 'array',
        'subtotal' => 'decimal:2',
        'expires_at' => 'datetime',
    ];
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}