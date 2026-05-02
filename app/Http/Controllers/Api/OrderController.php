<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\FirebaseService;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->latest()->get();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'customer_phone' => 'nullable|string',
            'delivery_address' => 'required|string',
            'items' => 'required|array|min:1',
            'subtotal' => 'required|numeric',
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Find or create customer
            $phone = $request->customer_phone ?: 'guest_' . Str::random(8);
            $customer = Customer::firstOrCreate(
                ['phone' => $phone],
                ['name' => $request->customer_name]
            );
            // Update name if already exists but name changed
            if ($customer->name !== $request->customer_name && $request->customer_name) {
                $customer->update(['name' => $request->customer_name]);
            }

            // 2. Loyalty Points Redemption
            $pointsRedeemed = $request->input('points_redeemed', 0);
            $pointsDiscount = 0;
            
            if ($pointsRedeemed > 0 && $customer->loyalty_points >= $pointsRedeemed) {
                $pointValueSetting = Setting::where('key_name', 'loyalty_point_value')->first();
                $pointValue = $pointValueSetting ? $pointValueSetting->value_json : 0.1; // Default 0.1 per point
                $pointsDiscount = $pointsRedeemed * $pointValue;
                
                $customer->decrement('loyalty_points', $pointsRedeemed);
            }

            // 3. Calculate Final Total
            $discountAmount = $request->input('discount_amount', 0);
            $vatAmount = $request->input('vat_amount', 0);
            $deliveryFee = $request->input('delivery_fee', 0);
            $totalAmount = $request->subtotal - $discountAmount - $pointsDiscount + $vatAmount + $deliveryFee;

            // 4. Create Order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'delivery_address' => $request->delivery_address,
                'delivery_lat' => $request->delivery_lat,
                'delivery_lng' => $request->delivery_lng,
                'map_link' => $request->input('map_link'), // ✅ Added map link capture
                'subtotal' => $request->subtotal,
                'discount_amount' => $discountAmount + $pointsDiscount,
                'vat_amount' => $vatAmount,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $totalAmount,
                'payment_method' => $request->input('payment_method', 'cod'),
                'payment_status' => $request->input('payment_status', 'pending'), // ✅ Added payment status capture
                'special_notes' => $request->input('special_notes') ?: $request->input('notes'),
                'points_redeemed' => $pointsRedeemed,
                'points_discount' => $pointsDiscount,
            ]);

            // 4. Create Order Items
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? 0,
                    'product_name' => $item['name'] ?? ($item['product_name'] ?? 'Unknown Product'),
                    'quantity' => $item['quantity'] ?? 1,
                    'price' => $item['price'] ?? 0,
                    'subtotal' => ($item['quantity'] ?? 1) * ($item['price'] ?? 0),
                    'options' => $item['options'] ?? null,
                ]);
            }

            // 5. Calculate Points Earned
            $pointEarningSetting = Setting::where('key_name', 'loyalty_points_per_currency')->first();
            $pointsPerCurrency = $pointEarningSetting ? $pointEarningSetting->value_json : 1; // Default 1 point per currency unit
            
            $pointsEarned = floor($order->total_amount * $pointsPerCurrency);
            $order->update(['points_earned' => $pointsEarned]);
            
            // 6. Update Customer Loyalty Points
            $customer->increment('loyalty_points', $pointsEarned);
            $customer->increment('total_orders');
            $customer->increment('total_spent', $order->total_amount);

            // 7. Send Notification to Admins (Wrap in try-catch to avoid crash if Firebase not setup)
            try {
                FirebaseService::sendToAdmins(
                    'New Order! 🍔',
                    "Order #{$order->order_number} from {$order->customer_name} for {$order->total_amount} SAR",
                    ['order_id' => $order->id, 'type' => 'new_order']
                );
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Firebase notification failed: " . $e->getMessage());
            }

            return response()->json([
                'message' => 'Order placed successfully',
                'order' => $order->load('items'),
                'points_earned' => $pointsEarned,
                'current_points' => $customer->loyalty_points
            ], 201);
        });
    }

    public function show($order_number)
    {
        $order = Order::with('items')->where('order_number', $order_number)->firstOrFail();
        return response()->json($order);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update($request->only(['status', 'rider_id', 'is_paid', 'payment_status']));

        if ($request->has('status')) {
            // Firebase Notification to Customer
            try {
                $customer = Customer::find($order->customer_id);
                if ($customer && $customer->fcm_token) {
                    FirebaseService::sendNotification(
                        $customer->fcm_token,
                        'Order Update 🛵',
                        "Your order #{$order->order_number} is now: {$request->status}",
                        ['order_id' => $order->id, 'status' => $request->status]
                    );
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Firebase customer notification failed: " . $e->getMessage());
            }
        }
        
        return response()->json(['message' => 'Order updated successfully', 'order' => $order]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        return $this->update($request, $id);
    }

    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'type' => 'required|in:customer,staff',
            'id' => 'required|integer'
        ]);

        if ($request->type === 'staff') {
            DB::table('staff')->where('id', $request->id)->update(['fcm_token' => $request->token]);
        } else {
            DB::table('customers')->where('id', $request->id)->update(['fcm_token' => $request->token]);
        }

        return response()->json(['message' => 'Token updated successfully']);
    }
}
