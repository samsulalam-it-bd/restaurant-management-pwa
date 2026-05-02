<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['images', 'sizes', 'modifiers']);

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('is_featured')) {
            $query->where('is_featured', true);
        }

        return response()->json($query->get());
    }

    public function show($id)
    {
        $product = Product::with(['images', 'sizes', 'modifiers', 'reviews'])->findOrFail($id);
        $product->increment('view_count');
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $product = Product::create($data);

        // Handle Sizes
        if ($request->has('sizes')) {
            foreach ($request->sizes as $size) {
                $product->sizes()->create([
                    'name_ar' => $size['name_ar'] ?? '',
                    'name_en' => $size['name_en'] ?? '',
                    'price' => $size['price_modifier'] ?? 0,
                    'sort_order' => 0
                ]);
            }
        }

        // Handle Modifiers / Addons
        if ($request->has('modifiers') || $request->has('addons')) {
            $items = $request->modifiers ?? $request->addons;
            foreach ($items as $item) {
                $product->modifiers()->create([
                    'name_ar' => $item['name_ar'] ?? '',
                    'name_en' => $item['name_en'] ?? '',
                    'price' => $item['price_modifier'] ?? 0,
                    'sort_order' => 0
                ]);
            }
        }

        return response()->json($product->load(['images', 'sizes', 'modifiers']), 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());

        // Sync Sizes
        if ($request->has('sizes')) {
            $product->sizes()->delete();
            foreach ($request->sizes as $size) {
                $product->sizes()->create([
                    'name_ar' => $size['name_ar'] ?? '',
                    'name_en' => $size['name_en'] ?? '',
                    'price' => $size['price_modifier'] ?? 0,
                    'sort_order' => 0
                ]);
            }
        }

        // Sync Modifiers / Addons
        if ($request->has('modifiers') || $request->has('addons')) {
            $product->modifiers()->delete();
            $items = $request->modifiers ?? $request->addons;
            foreach ($items as $item) {
                $product->modifiers()->create([
                    'name_ar' => $item['name_ar'] ?? '',
                    'name_en' => $item['name_en'] ?? '',
                    'price' => $item['price_modifier'] ?? 0,
                    'sort_order' => 0
                ]);
            }
        }

        return response()->json($product->load(['images', 'sizes', 'modifiers']));
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return response()->json(['message' => 'Product deleted']);
    }
}
