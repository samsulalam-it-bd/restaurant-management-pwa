<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    public static function sendNotification($token, $title, $body, $data = [])
    {
        $serverKey = config('services.firebase.server_key'); // Should be stored in .env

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
}
