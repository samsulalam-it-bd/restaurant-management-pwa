<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        return response()->json(Staff::all());
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (isset($data['password'])) {
            $data['password_hash'] = \Illuminate\Support\Facades\Hash::make($data['password']);
        }
        $staff = Staff::create($data);
        return response()->json($staff, 201);
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);
        $staff->update($request->all());
        return response()->json($staff);
    }

    public function destroy($id)
    {
        Staff::findOrFail($id)->delete();
        return response()->json(['message' => 'Staff deleted']);
    }
}
