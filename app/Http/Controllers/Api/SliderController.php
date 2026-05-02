<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        return response()->json(Slider::orderBy('sort_order')->get());
    }

    public function store(Request $request)
    {
        $slider = Slider::create($request->all());
        return response()->json($slider, 201);
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);
        $slider->update($request->all());
        return response()->json($slider);
    }

    public function destroy($id)
    {
        Slider::findOrFail($id)->delete();
        return response()->json(['message' => 'Slider deleted']);
    }
}
