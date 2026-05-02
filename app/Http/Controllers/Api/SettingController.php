<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value_json', 'key_name');
        return response()->json($settings);
    }

    public function update(Request $request)
    {
        $data = $request->all();
        
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key_name' => $key],
                ['value_json' => $value]
            );
        }

        return response()->json(['message' => 'Settings updated successfully']);
    }

    public function show($key)
    {
        $setting = Setting::where('key_name', $key)->first();
        return response()->json($setting ? $setting->value_json : null);
    }
}
