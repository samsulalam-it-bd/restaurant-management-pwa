<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TestOrderSeeder extends Seeder
{
    public function run(): void
    {
        // Create test customer
        $customerId = DB::table('customers')->insertGetId([
            'name' => 'Ahmed Test Customer',
            'phone' => '966501234567',
            'total_orders' => 3,
            'total_spent' => 210,
            'loyalty_points' => 20,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $orders = [
            ['status' => 'delivered', 'total' => 75, 'ago' => 1, 'item' => 'Crispy Burger', 'product_id' => 1],
            ['status' => 'delivered', 'total' => 95, 'ago' => 3, 'item' => 'Grilled Chicken', 'product_id' => 2],
            ['status' => 'pending',   'total' => 40, 'ago' => 0, 'item' => 'French Fries',    'product_id' => 3],
        ];

        foreach ($orders as $i => $o) {
            $orderId = DB::table('orders')->insertGetId([
                'order_number'    => 'ORD-DEMO-00' . ($i + 1),
                'customer_id'     => $customerId,
                'customer_name'   => 'Ahmed Test Customer',
                'customer_phone'  => '966501234567',
                'delivery_address'=> 'King Fahd Road, Al Olaya, Riyadh',
                'subtotal'        => $o['total'] - 9,
                'discount_amount' => 0,
                'vat_amount'      => 9,
                'delivery_fee'    => 0,
                'total_amount'    => $o['total'],
                'status'          => $o['status'],
                'payment_method'  => 'cod',
                'created_at'      => Carbon::now()->subHours($o['ago']),
                'updated_at'      => Carbon::now()->subHours($o['ago']),
            ]);

            DB::table('order_items')->insert([
                [
                    'order_id'     => $orderId,
                    'product_id'   => $o['product_id'],
                    'product_name' => $o['item'],
                    'quantity'     => 2,
                    'price'        => round(($o['total'] - 9) / 2, 2),
                    'subtotal'     => $o['total'] - 9,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
            ]);
        }

        $this->command->info('✅ Test orders seeded: 3 orders created');
    }
}
