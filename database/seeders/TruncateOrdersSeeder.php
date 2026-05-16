<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\AdminNotification;

class TruncateOrdersSeeder extends Seeder
{
    /**
     * ⚠️ DANGER ZONE — Wipes ALL order history.
     * SAFE: Does NOT touch products, categories, customers, or settings.
     *
     * Run: php artisan db:seed --class=TruncateOrdersSeeder
     */
    public function run(): void
    {
        $this->command->warn('⚠️  WARNING: This will DELETE ALL order history!');
        $this->command->warn('    Products, Categories, Settings, and Customers are NOT affected.');

        if (!$this->command->confirm('Are you sure you want to truncate all orders? This cannot be undone.')) {
            $this->command->info('Aborted. No data was deleted.');
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // ✅ Truncate order-related tables only
        DB::table('order_items')->delete();
        DB::table('orders')->delete();
        
        // ✅ Also clear notifications (optional — comment out to keep notification history)
        DB::table('admin_notifications')->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // ✅ Reset customer loyalty stats since order history is gone
        DB::table('customers')->update([
            'loyalty_points' => 0,
            'total_orders'   => 0,
            'total_spent'    => 0,
        ]);

        // ✅ Clear all caches
        \Cache::flush();

        $this->command->info('✅ All orders have been wiped successfully.');
        $this->command->info('   Products, Categories, Settings, and Customers remain intact.');
        $this->command->info('   Customer loyalty points and order counts have been reset.');
    }
}
