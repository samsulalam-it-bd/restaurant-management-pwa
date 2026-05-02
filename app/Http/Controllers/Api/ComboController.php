<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Combo;
use Illuminate\Http\Request;

class ComboController extends Controller
{
    public function index()
    {
        return response()->json(Combo::all());
    }

    public function store(Request $request)
    {
        $combo = Combo::create($request->all());
        return response()->json($combo, 201);
    }

    public function show($id)
    {
        return response()->json(Combo::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $combo = Combo::findOrFail($id);
        $combo->update($request->all());
        return response()->json($combo);
    }

    public function destroy($id)
    {
        Combo::findOrFail($id)->delete();
        return response()->json(['message' => 'Combo deleted']);
    }
}
