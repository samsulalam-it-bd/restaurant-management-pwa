<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function index()
    {
        return \Illuminate\Support\Facades\Cache::remember('coupons_index', 3600, function () {
            return Coupon::all();
        });
    }
    public function show($id)
    {
        return \Illuminate\Support\Facades\Cache::remember("coupon_{$id}", 600, function () use ($id) {
            return Coupon::findOrFail($id);
        });
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update($request->all());

        // ✅ Log Admin Notification
        \App\Models\AdminNotification::log(
            'system',
            'Promo Code Updated',
            'Promo Code: ' . $coupon->code . ' was modified.',
            '/admin/promo-codes'
        );

        \Illuminate\Support\Facades\Cache::flush();
        return response()->json($coupon);
    }

    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();
        \Illuminate\Support\Facades\Cache::flush();
        return response()->json(['message' => 'Coupon deleted']);
    }

    public function validateCode(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        
        $coupon = Coupon::where('code', $request->code)
                        ->where('is_active', true)
                        ->where(function($query) {
                            $query->whereNull('expiry')
                                  ->orWhere('expiry', '>=', now()->toDateString());
                        })
                        ->first();
        
        if (!$coupon) {
            return response()->json(['message' => 'Invalid or expired coupon'], 404);
        }

        if ($coupon->max_usage && $coupon->used_count >= $coupon->max_usage) {
            return response()->json(['message' => 'Coupon usage limit reached'], 400);
        }

        return response()->json($coupon);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'      => 'required|string|max:50|unique:coupons,code',
            'type'      => 'required|in:percent,fixed',
            'discount'  => 'required|numeric|min:0',
            'min_order' => 'nullable|numeric|min:0',
            'max_usage' => 'nullable|integer|min:0',
            'expiry'    => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        $coupon = Coupon::create([
            ...$validated,
            'is_active'  => $request->boolean('is_active', true),
            'used_count' => 0,
        ]);

        // ✅ Log Admin Notification
        \App\Models\AdminNotification::log(
            'system',
            'New Promo Code Created',
            'Promo Code: ' . $coupon->code . ' was added.',
            '/admin/promo-codes'
        );

        \Illuminate\Support\Facades\Cache::flush();
        return response()->json($coupon, 201);
    }
}
