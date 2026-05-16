<?php
 
namespace App\Services;
 
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
 
class FirebaseService
{
    public static function sendNotification($token, $title, $body, $data = [])
    {
        $setting = \App\Models\Setting::where('key_name', 'firebase_server_key')->first();
        $serverKey = $setting ? $setting->value_json : config('services.firebase.server_key');
 
        if (!$serverKey || !$token) {
            Log::warning("Firebase notification skipped: Missing server key or token.");
            return false;
        }
 
        try {
            // This is using the Legacy FCM API for simplicity in this setup.
            // For FCM v1, it requires OAuth2 tokens.
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                'to' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                    'sound' => 'default',
                ],
                'data' => $data,
                'priority' => 'high'
            ]);
 
            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Firebase notification error: " . $e->getMessage());
            return false;
        }
    }
 
    public static function sendToAdmins($title, $body, $data = [])
    {
        $adminTokens = \DB::table('staff')->whereIn('role', ['Mother Admin', 'Manager'])->whereNotNull('fcm_token')->pluck('fcm_token');
        
        foreach ($adminTokens as $token) {
            self::sendNotification($token, $title, $body, $data);
        }
    }

    public static function broadcastToCustomers($title, $body, $target = 'all', $data = [])
    {
        $query = \App\Models\Customer::whereNotNull('fcm_token');
        
        if ($target === 'last7') {
            $query->whereHas('orders', function($q) {
                $q->where('created_at', '>=', now()->subDays(7));
            });
        }

        $tokens = $query->pluck('fcm_token');
        $successCount = 0;
        
        foreach ($tokens as $token) {
            if (self::sendNotification($token, $title, $body, $data)) {
                $successCount++;
            }
        }
        
        return $successCount;
    }
}
