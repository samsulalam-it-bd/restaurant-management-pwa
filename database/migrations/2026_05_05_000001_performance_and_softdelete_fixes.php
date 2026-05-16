<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MED-03 FIX: Add missing indexes for performance
     * LOW-03 FIX: Add soft deletes to admin_notifications
     */
    public function up(): void
    {
        // ✅ Index on customer_phone for fast order lookups
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasIndex('orders', 'orders_customer_phone_index')) {
                $table->index('customer_phone', 'orders_customer_phone_index');
            }
            if (!Schema::hasIndex('orders', 'orders_customer_id_status_index')) {
                $table->index(['customer_id', 'status'], 'orders_customer_id_status_index');
            }
        });

        // ✅ Soft deletes for admin_notifications so history can be recovered
        Schema::table('admin_notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_notifications', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndexIfExists('orders_customer_phone_index');
            $table->dropIndexIfExists('orders_customer_id_status_index');
        });

        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
