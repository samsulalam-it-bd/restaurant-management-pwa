<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['images', 'sizes', 'modifiers'])
                        ->where('is_active', true);

        // যদি ক্যাটাগরি ফিল্টার থাকে
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        // যদি ফিচার্ড প্রোডাক্ট চাওয়া হয়
        if ($request->has('featured')) {
            $query->where('is_featured', true);
        }

        $products = $query->get();
        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with(['images', 'sizes', 'modifiers', 'reviews'])
                          ->findOrFail($id);
        
        // ভিউ কাউন্ট বাড়ানো
        $product->increment('view_count');
        
        return response()->json($product);
    }

    public function related($id)
    {
        $product = Product::find($id);
        
        $related = Product::with('images')
                          ->where('category_id', $product->category_id)
                          ->where('id', '!=', $id)
                          ->where('is_active', true)
                          ->limit(5)
                          ->get();
                          
        return response()->json($related);
    }

    public function search(Request $request)
    {
        $keyword = $request->input('q');
        
        $products = Product::where(function($q) use ($keyword) {
                $q->where('name_ar', 'like', "%{$keyword}%")
                  ->orWhere('name_en', 'like', "%{$keyword}%");
            })
            ->where('is_active', true)
            ->limit(10)
            ->get();
            
        return response()->json($products);
    }
}