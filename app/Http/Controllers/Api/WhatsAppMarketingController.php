<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppMarketingController extends Controller
{
    public function sendBulk(Request $request)
    {
        $request->validate([
            'customer_ids' => 'required|array',
            'message' => 'required|string'
        ]);

        $customers = Customer::whereIn('id', $request->customer_ids)->get();
        $successCount = 0;

        foreach ($customers as $customer) {
            $personalizedMsg = str_replace('{name}', $customer->name, $request->message);
            $phone = $customer->phone;
            
            if (WhatsAppService::sendMessage($phone, $personalizedMsg)) {
                $successCount++;
            }
        }

        return response()->json([
            'message' => "Bulk sending complete. Sent {$successCount} of " . count($customers) . " messages."
        ]);
    }
}
