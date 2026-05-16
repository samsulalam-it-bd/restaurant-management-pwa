<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // ✅ MED-06 FIX: Sanitize cache key inputs to prevent cache poisoning
        $categoryId = (int)$request->get('category_id', 0);
        $isFeatured = $request->has('is_featured') ? '1' : '0';
        $cacheKey   = "products_idx_{$categoryId}_{$isFeatured}";

        return Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Product::where('is_active', true);
            if ($request->has('category_id')) {
                $query->where('category_id', (int)$request->category_id);
            }
            if ($request->has('is_featured')) {
                $query->where('is_featured', true);
            }
            return $query->get();
        });
    }

    public function show($id)
    {
        // ✅ Cache product data
        $product = Cache::remember("product_{$id}", 600, fn() =>
            Product::with('reviews')->findOrFail($id)
        );

        // ✅ HIGH-08 FIX: Defer view_count update after response (no write bottleneck)
        dispatch(function() use ($id) {
            Product::where('id', $id)->increment('view_count');
        })->afterResponse();

        return response()->json($product);
    }

    public function store(Request $request)
    {
        // ✅ প্রপার ভ্যালিডেশন
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'video_url' => 'nullable|url',
            'category_id' => 'required|exists:categories,id',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'calories' => 'nullable|integer',
            'prep_time' => 'nullable|integer',
            'prep_time_minutes' => 'nullable|integer',
            'servings' => 'nullable|string',
            'spice_level' => 'nullable|integer',
            'stock_quantity' => 'nullable|integer',
            'low_stock_threshold' => 'nullable|integer',
            'is_active' => 'boolean',
            'in_stock' => 'boolean',
            'is_featured' => 'boolean',
            'images' => 'nullable|array',
            'primary_image' => 'nullable|string',
            'suggested_products' => 'nullable|array',
            'suggested_drinks' => 'nullable|array',
            'sizes' => 'nullable|array',  // ✅ সাইজ জেসন হিসেবে আসবে
            'addons' => 'nullable|array', // ✅ অ্যাডঅন জেসন হিসেবে আসবে
        ]);

        try {
            // ✅ Base64 ইমেজগুলোকে ফাইলে কনভার্ট করা
            if (!empty($validated['images'])) {
                $savedImages = [];
                foreach ($validated['images'] as $img) {
                    if (str_starts_with($img, 'data:image')) {
                        $savedImages[] = $this->saveImage($img, 'products');
                    } else {
                        $savedImages[] = $img;
                    }
                }
                $validated['images'] = $savedImages;
                
                // primary_image আপডেট করা যদি সেটা Base64 হয়
                if (!empty($validated['primary_image']) && str_starts_with($validated['primary_image'], 'data:image')) {
                    $validated['primary_image'] = $this->saveImage($validated['primary_image'], 'products');
                } elseif (empty($validated['primary_image']) && !empty($savedImages)) {
                    $validated['primary_image'] = $savedImages[0];
                }
            }

            $product = Product::create($validated);
            
            // ✅ Log Admin Notification
            \App\Models\AdminNotification::log(
                'product',
                'New Product Added',
                'Product: ' . $product->name_en . ' was added to the menu.',
                '/admin/products'
            );

            // ✅ PERF-01 FIX: Clear only product caches, not all caches
            Cache::forget('products_idx_0_0');
            Cache::forget('products_idx_0_1');
            if (isset($validated['category_id'])) {
                Cache::forget('products_idx_' . $validated['category_id'] . '_0');
                Cache::forget('products_idx_' . $validated['category_id'] . '_1');
            }
            return response()->json($product, 201);
        } catch (\Exception $e) {
            \Log::error('Product creation failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to save product', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // ✅ আপডেটের ভ্যালিডেশন
            $validated = $request->validate([
                'name_ar' => 'sometimes|required|string|max:255',
                'name_en' => 'sometimes|required|string|max:255',
                'category_id' => 'sometimes|exists:categories,id',
                'regular_price' => 'sometimes|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'images' => 'nullable|array',
                'primary_image' => 'nullable|string',
                'sizes' => 'nullable|array',
                'addons' => 'nullable|array',
                'suggested_products' => 'nullable|array',
                'suggested_drinks' => 'nullable|array',
                'is_active' => 'boolean',
                'in_stock' => 'boolean',
                'is_featured' => 'boolean',
            ]);

            // ✅ Base64 ইমেজ হ্যান্ডলিং
            if (!empty($validated['images'])) {
                $savedImages = [];
                foreach ($validated['images'] as $img) {
                    if (str_starts_with($img, 'data:image')) {
                        $savedImages[] = $this->saveImage($img, 'products');
                    } else {
                        $savedImages[] = $img;
                    }
                }
                $validated['images'] = $savedImages;

                if (!empty($validated['primary_image']) && str_starts_with($validated['primary_image'], 'data:image')) {
                    $validated['primary_image'] = $this->saveImage($validated['primary_image'], 'products');
                }
            }

            $product->update($validated);

            // ✅ Log Admin Notification
            \App\Models\AdminNotification::log(
                'product',
                'Product Updated',
                'Product: ' . $product->name_en . ' was modified.',
                '/admin/products'
            );

            // ✅ PERF-01 FIX: Clear only relevant product caches
            Cache::forget('products_idx_0_0');
            Cache::forget('products_idx_0_1');
            Cache::forget("product_{$id}");
            if (isset($validated['category_id'])) {
                Cache::forget('products_idx_' . $validated['category_id'] . '_0');
                Cache::forget('products_idx_' . $validated['category_id'] . '_1');
            }
            return response()->json($product);
        } catch (\Exception $e) {
            \Log::error('Product update failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update product'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            \Log::info("Deleting product ID: " . $id);
            Product::findOrFail($id)->delete();
            Cache::forget('products_idx_0_0');
            Cache::forget('products_idx_0_1');
            Cache::forget("product_{$id}");
            return response()->json(['message' => 'Product deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete product'], 500);
        }
    }

    private function saveImage($base64, $folder): ?string
    {
        // ✅ HIGH-05 FIX: Strict whitelist — prevents PHP/SVG/script file uploads
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        try {
            $extension = explode('/', explode(':', substr($base64, 0, strpos($base64, ';')))[1])[1];
            if ($extension === 'jpeg') $extension = 'jpg';

            // Block any non-image extension
            if (!in_array(strtolower($extension), $allowedExtensions)) {
                \Log::warning("Blocked upload of disallowed file type: {$extension}");
                return null;
            }

            $imageData = base64_decode(explode(',', $base64)[1]);

            // Verify it is actually a valid image binary
            if (@getimagesizefromstring($imageData) === false) {
                \Log::warning('Blocked non-image binary upload attempt.');
                return null;
            }

            $imageName = $folder . '/' . Str::random(20) . '.' . $extension;
            Storage::disk('public')->put($imageName, $imageData);
            return asset('storage/' . $imageName);
        } catch (\Exception $e) {
            \Log::error('Image upload failed: ' . $e->getMessage());
            return null;
        }
    }
}