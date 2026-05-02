<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_modifiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['sauce', 'addon', 'temperature', 'cutlery']);
            $table->string('name_ar', 100);
            $table->string('name_en', 100);
            $table->decimal('price_modifier', 10, 2)->default(0);
            $table->boolean('is_required')->default(false);
            $table->boolean('allow_multiple')->default(false);
            $table->integer('max_selection')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_modifiers');
    }
};