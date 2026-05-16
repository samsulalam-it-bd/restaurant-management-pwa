<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index()
    {
        return Cache::remember('categories_index', 3600, function () {
            return Category::orderBy('sort_order', 'asc')->get();
        });
    }

    public function store(Request $request)
    {
        // ✅ ১. প্রপার ভ্যালিডেশন
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|string', // ✅ Base64 Image Validation
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        // ✅ ফ্রন্টএন্ড থেকে 'order' আসলে সেটাকে 'sort_order' এ ম্যাপ করা
        if ($request->has('order') && !$request->has('sort_order')) {
            $data['sort_order'] = $request->order;
        }

        try {
            // ✅ Base64 ইমেজ হ্যান্ডলিং
            if (!empty($data['image']) && str_starts_with($data['image'], 'data:image')) {
                $data['image'] = $this->saveImage($data['image'], 'categories');
            }

            $category = Category::create($data);
            
            // ✅ Log Admin Notification
            \App\Models\AdminNotification::log(
                'category',
                'New Category Created',
                'Category: ' . ($category->name_en ?: $category->name_ar) . ' was added.',
                '/admin/categories'
            );

            Cache::forget('categories_index'); // ✅ PERF-01 FIX: Clear only category cache
            return response()->json($category, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create category', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        // ✅ আপডেটের ভ্যালিডেশন
        $data = $request->validate([
            'name_ar' => 'sometimes|required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|string', // ✅ Image Validation
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        if ($request->has('order') && !$request->has('sort_order')) {
            $data['sort_order'] = $request->order;
        }

        try {
            // ✅ Base64 ইমেজ হ্যান্ডলিং
            if (!empty($data['image']) && str_starts_with($data['image'], 'data:image')) {
                $data['image'] = $this->saveImage($data['image'], 'categories');
            }

            $category->update($data);

            // ✅ Log Admin Notification
            \App\Models\AdminNotification::log(
                'category',
                'Category Updated',
                'Category: ' . ($category->name_en ?: $category->name_ar) . ' was modified.',
                '/admin/categories'
            );

            Cache::forget('categories_index'); // ✅ PERF-01 FIX: Clear only category cache
            return response()->json($category);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update category'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            Category::findOrFail($id)->delete();
            Cache::forget('categories_index'); // ✅ PERF-01 FIX: Clear only category cache
            return response()->json(['message' => 'Category deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete category'], 500);
        }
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
            \Log::error('Category image upload failed: ' . $e->getMessage());
            return null;
        }
    }
}