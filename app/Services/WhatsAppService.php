<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public static function sendMessage($phone, $message)
    {
        $settings = Setting::all()->pluck('value_json', 'key_name');
        $provider = $settings['whatsapp_provider'] ?? 'manual';

        if ($provider === 'twilio') {
            return self::sendViaTwilio($phone, $message, $settings);
        } elseif ($provider === 'meta') {
            return self::sendViaMeta($phone, $message, $settings);
        }

        return false;
    }

    private static function sendViaTwilio($phone, $message, $settings)
    {
        $sid = $settings['twilio_sid'] ?? null;
        $token = $settings['twilio_token'] ?? null;
        $from = $settings['twilio_from'] ?? null;

        if (!$sid || !$token || !$from) return false;

        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'To' => "whatsapp:{$phone}",
                'From' => "whatsapp:{$from}",
                'Body' => $message
            ]);

        return $response->successful();
    }

    private static function sendViaMeta($phone, $message, $settings)
    {
        $token = $settings['meta_token'] ?? null;
        $phoneId = $settings['meta_phone_id'] ?? null;

        if (!$token || !$phoneId) return false;

        $response = Http::withToken($token)
            ->post("https://graph.facebook.com/v17.0/{$phoneId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'text',
                'text' => ['body' => $message]
            ]);

        return $response->successful();
    }
}
