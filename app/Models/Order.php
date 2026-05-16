<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected static function booted()
    {
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8));
        });
    }

    protected $fillable = [
        'order_number', 'customer_id', 'customer_name', 'customer_phone',
        'delivery_address', 'delivery_lat', 'delivery_lng', 'delivery_zone',
        'subtotal', 'discount_amount', 'vat_amount', 'delivery_fee', 'total_amount',
        'payment_method', 'payment_status', 'status', 'coupon_code', 'special_notes',
        'whatsapp_sent', 'whatsapp_message_id', 'estimated_delivery_time', 'actual_delivery_time',
        'points_earned', 'points_redeemed', 'points_discount', 'user_id', 'rider_id',
        'map_link', // ✅ Fixed: was missing, causing silent data loss
    ];
    
    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'points_discount' => 'decimal:2',
        'whatsapp_sent' => 'boolean',
        'estimated_delivery_time' => 'datetime',
        'actual_delivery_time' => 'datetime',
    ];
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}