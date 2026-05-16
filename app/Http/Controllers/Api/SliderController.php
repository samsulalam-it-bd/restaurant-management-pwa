<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    public function index()
    {
        return \Illuminate\Support\Facades\Cache::remember('sliders_index', 3600, function () {
            return Slider::orderBy('sort_order')->get();
        });
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image')) {
            $data['image'] = $this->saveImage($data['image'], 'sliders');
        }
        $slider = Slider::create($data);
        \Illuminate\Support\Facades\Cache::flush();
        return response()->json($slider, 201);
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);
        $data = $request->all();
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image')) {
            $data['image'] = $this->saveImage($data['image'], 'sliders');
        }
        $slider->update($data);
        \Illuminate\Support\Facades\Cache::flush();
        return response()->json($slider);
    }

    public function destroy($id)
    {
        Slider::findOrFail($id)->delete();
        \Illuminate\Support\Facades\Cache::flush();
        return response()->json(['message' => 'Slider deleted']);
    }

    private function saveImage($base64, $folder)
    {
        try {
            $extension = explode('/', explode(':', substr($base64, 0, strpos($base64, ';')))[1])[1];
            if ($extension === 'jpeg') $extension = 'jpg';
            
            $replace = substr($base64, 0, strpos($base64, ',') + 1);
            $image = str_replace($replace, '', $base64);
            $image = str_replace(' ', '+', $image);
            $imageName = $folder . '/' . Str::random(20) . '.' . $extension;

            Storage::disk('public')->put($imageName, base64_decode($image));
            
            return asset('storage/' . $imageName);
        } catch (\Exception $e) {
            \Log::error('Slider image upload failed: ' . $e->getMessage());
            return null;
        }
    }
}
