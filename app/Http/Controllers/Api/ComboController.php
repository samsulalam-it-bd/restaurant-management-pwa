<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Combo;
use Illuminate\Http\Request;

class ComboController extends Controller
{
    public function index()
    {
        return \Illuminate\Support\Facades\Cache::remember('combos_index', 3600, function () {
            return Combo::all();
        });
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image')) {
            $data['image'] = $this->saveImage($data['image'], 'combos');
        }
        
        $combo = Combo::create($data);
        \Illuminate\Support\Facades\Cache::forget('combos_index');
        return response()->json($combo, 201);
    }

    public function show($id)
    {
        return \Illuminate\Support\Facades\Cache::remember("combo_{$id}", 600, function () use ($id) {
            return Combo::findOrFail($id);
        });
    }

    public function update(Request $request, $id)
    {
        $combo = Combo::findOrFail($id);
        $data = $request->all();
        
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image')) {
            $data['image'] = $this->saveImage($data['image'], 'combos');
        }

        $combo->update($data);
        \Illuminate\Support\Facades\Cache::forget('combos_index');
        \Illuminate\Support\Facades\Cache::forget("combo_{$id}");
        return response()->json($combo);
    }

    public function destroy($id)
    {
        Combo::findOrFail($id)->delete();
        \Illuminate\Support\Facades\Cache::forget('combos_index');
        \Illuminate\Support\Facades\Cache::forget("combo_{$id}");
        return response()->json(['message' => 'Combo deleted']);
    }

    private function saveImage($base64, $folder)
    {
        try {
            $extension = explode('/', explode(':', substr($base64, 0, strpos($base64, ';')))[1])[1];
            if ($extension === 'jpeg') $extension = 'jpg';
            
            $replace = substr($base64, 0, strpos($base64, ',') + 1);
            $image = str_replace($replace, '', $base64);
            $image = str_replace(' ', '+', $image);
            $imageName = $folder . '/' . \Illuminate\Support\Str::random(20) . '.' . $extension;

            \Illuminate\Support\Facades\Storage::disk('public')->put($imageName, base64_decode($image));
            
            return asset('storage/' . $imageName);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Combo image upload failed: ' . $e->getMessage());
            return null;
        }
    }
}
