<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 20)->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name', 100);
            $table->string('customer_phone', 20);
            $table->text('delivery_address');
            $table->decimal('delivery_lat', 10, 8)->nullable();
            $table->decimal('delivery_lng', 11, 8)->nullable();
            $table->string('delivery_zone', 100)->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('vat_amount', 10, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_method', 50)->default('cod'); // Changed from enum to string for flexibility
            $table->string('payment_status', 20)->default('pending'); // Changed from enum to string
            $table->string('map_link', 255)->nullable(); // ✅ Added map link column
            $table->enum('status', ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled'])->default('pending');
            $table->string('coupon_code', 50)->nullable();
            $table->text('special_notes')->nullable();
            $table->boolean('whatsapp_sent')->default(false);
            $table->string('whatsapp_message_id', 100)->nullable();
            $table->timestamp('estimated_delivery_time')->nullable();
            $table->foreignId('rider_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->integer('points_earned')->default(0);
            $table->integer('points_redeemed')->default(0);
            $table->decimal('points_discount', 10, 2)->default(0);
            $table->timestamp('actual_delivery_time')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};