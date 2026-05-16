<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    // Keys that must NEVER be exposed to the public
    private const PRIVATE_KEYS = [
        'firebase_server_key', 'firebase_api_key', 'firebase_project_id', 'firebase_sender_id', 'firebase_app_id',
        'whatsapp_api_key', 'whatsapp_token', 'whatsapp_verify_token',
        'db_password', 'smtp_password', 'app_secret',
    ];

    public function index(Request $request)
    {
        // Admin: return ALL settings (protected route)
        if ($request->bearerToken() && auth('sanctum')->check()) {
            return Cache::remember('app_settings_admin', 300, fn() =>
                Setting::all()->pluck('value_json', 'key_name')
            );
        }

        // Public: exclude sensitive keys
        return Cache::remember('app_settings_public', 3600, fn() =>
            Setting::whereNotIn('key_name', self::PRIVATE_KEYS)
                ->pluck('value_json', 'key_name')
        );
    }

    public function update(Request $request)
    {
        $data = $request->all();
        
        foreach ($data as $key => $value) {
            // ✅ Handle Base64 Images for specific keys
            if (in_array($key, ['logo', 'favicon', 'og_image']) && is_string($value) && str_starts_with($value, 'data:image')) {
                $value = $this->saveImage($value, 'settings');
            }
            
            Setting::updateOrCreate(
                ['key_name' => $key],
                ['value_json' => $value]
            );
        }
        
        Cache::flush(); // ক্লিয়ার অল ক্যাশ
        
        return response()->json([
            'message' => 'Settings updated successfully',
            'settings' => Setting::all()->pluck('value_json', 'key_name')
        ]);
    }

    public function show($key)
    {
        $setting = Setting::where('key_name', $key)->first();
        return response()->json($setting ? $setting->value_json : null);
    }

    private function saveImage($base64, $folder): ?string
    {
        // ✅ HIGH-05 FIX: Strict whitelist — same as ProductController
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        try {
            $extension = explode('/', explode(':', substr($base64, 0, strpos($base64, ';')))[1])[1];
            if ($extension === 'jpeg') $extension = 'jpg';

            if (!in_array(strtolower($extension), $allowedExtensions)) {
                \Log::warning("Blocked setting upload of disallowed type: {$extension}");
                return null;
            }

            $imageData = base64_decode(explode(',', $base64)[1]);

            if (@getimagesizefromstring($imageData) === false) {
                \Log::warning('Blocked non-image binary upload in settings.');
                return null;
            }

            $imageName = $folder . '/' . Str::random(20) . '.' . $extension;
            Storage::disk('public')->put($imageName, $imageData);
            return asset('storage/' . $imageName);
        } catch (\Exception $e) {
            \Log::error('Setting image upload failed: ' . $e->getMessage());
            return null;
        }
    }
}