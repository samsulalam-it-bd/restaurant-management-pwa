<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // JSON columns for frontend compatibility
            if (!Schema::hasColumn('products', 'images')) {
                $table->json('images')->nullable()->after('video_url');
            }
            if (!Schema::hasColumn('products', 'primary_image')) {
                $table->string('primary_image', 500)->nullable()->after('images');
            }
            if (!Schema::hasColumn('products', 'suggested_products')) {
                $table->json('suggested_products')->nullable()->after('primary_image');
            }
            if (!Schema::hasColumn('products', 'suggested_drinks')) {
                $table->json('suggested_drinks')->nullable()->after('suggested_products');
            }
            if (!Schema::hasColumn('products', 'addons')) {
                $table->json('addons')->nullable()->after('suggested_drinks');
            }
            if (!Schema::hasColumn('products', 'sizes')) {
                $table->json('sizes')->nullable()->after('addons');
            }
            if (!Schema::hasColumn('products', 'prep_time')) {
                $table->integer('prep_time')->nullable()->after('calories');
            }
            if (!Schema::hasColumn('products', 'rating')) {
                $table->decimal('rating', 3, 1)->default(0)->after('rating_avg');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['images', 'primary_image', 'suggested_products', 'suggested_drinks', 'addons', 'prep_time', 'rating']);
        });
    }
};
