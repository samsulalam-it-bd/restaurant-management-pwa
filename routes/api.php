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
use App\Http\Controllers\Api\AdminNotificationController;

use App\Http\Controllers\Api\AuthController;

// Auth Routes — strict throttle to prevent brute-force (HIGH-01 FIX)
Route::middleware('throttle:20,1')->post('/login', [AuthController::class, 'login']);

// Public API Routes (Throttled)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::get('/sliders', [SliderController::class, 'index']);
    Route::get('/combos', [ComboController::class, 'index']);
    Route::get('/settings', [SettingController::class, 'index']);
    Route::post('/validate-coupon', [PromoCodeController::class, 'validateCode']);
    Route::post('/update-fcm-token', [OrderController::class, 'updateFcmToken']);
    
    // Order Routes
    // ✅ RATE LIMIT FIX: 5/min was too low even for normal use (testing would exhaust it)
    // 20/min allows normal usage while still preventing spam bots
    Route::middleware('throttle:20,1')->post('/orders', [OrderController::class, 'store']);
    Route::middleware('throttle:30,1')->get('/orders/by-phone', [OrderController::class, 'getByPhone']);
    Route::get('/orders/{order_number}', [OrderController::class, 'show']);
});

// Protected Admin Routes
Route::middleware(['auth:sanctum', 'throttle:100,1'])->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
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
    Route::put('orders/{id}', [OrderController::class, 'update']); // ✅ FIX: Full order update (rider, payment, etc.)
    Route::put('orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::post('whatsapp/send-bulk', [WhatsAppMarketingController::class, 'sendBulk']);

    // Admin Notifications — specific routes MUST come before {id} params
    Route::get('notifications', [AdminNotificationController::class, 'index']);
    Route::post('notifications/send-custom', [AdminNotificationController::class, 'sendCustom']); // ✅ New
    Route::put('notifications/read-all', [AdminNotificationController::class, 'markAllAsRead']);  // ✅ Before {id}
    Route::put('notifications/{id}/read', [AdminNotificationController::class, 'markAsRead']);
    Route::delete('notifications/clear-all', [AdminNotificationController::class, 'clearAll']);   // ✅ Before {id}
    Route::delete('notifications/{id}', [AdminNotificationController::class, 'destroy']);
});