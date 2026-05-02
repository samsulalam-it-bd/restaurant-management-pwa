<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\SliderController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\PromoCodeController;
use App\Http\Controllers\Api\WhatsAppMarketingController;
use App\Http\Controllers\Api\ComboController;
use App\Http\Controllers\Api\CustomerController;

// Public API Routes
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/sliders', [SliderController::class, 'index']);
Route::get('/combos', [ComboController::class, 'index']);
Route::get('/settings', [SettingController::class, 'index']);
Route::post('/validate-coupon', [PromoCodeController::class, 'validateCode']);
Route::post('/update-fcm-token', [OrderController::class, 'updateFcmToken']);

// Order Routes
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{order_number}', [OrderController::class, 'show']);

// Admin Protected Routes (Should be wrapped in auth middleware later)
Route::prefix('admin')->group(function () {
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('sliders', SliderController::class);
    Route::apiResource('staff', StaffController::class);
    Route::apiResource('promo-codes', PromoCodeController::class);
    Route::apiResource('combos', ComboController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::get('settings', [SettingController::class, 'index']);
    Route::post('settings', [SettingController::class, 'update']);
    Route::get('orders', [OrderController::class, 'index']);
    Route::put('orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::post('whatsapp/send-bulk', [WhatsAppMarketingController::class, 'sendBulk']);
});