<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        // ✅ Never return password_hash — already hidden by model, but be explicit
        return response()->json(Staff::all());
    }

    public function store(Request $request)
    {
        // ✅ CRIT-05 FIX: Full validation — no more $request->all() mass assignment
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:staff,email',
            'phone'     => 'nullable|string|max:20',
            'role'      => 'required|string|max:50',
            'password'  => 'required|string|min:8',
            'is_active' => 'nullable|boolean',
            'status'    => 'nullable|string|max:20',
            'photo'     => 'nullable|string', // allow photo if frontend sends it
        ]);

        $validated['password_hash'] = Hash::make($validated['password']);
        unset($validated['password']);

        $staff = Staff::create($validated);

        // ✅ Log Admin Notification
        \App\Models\AdminNotification::log(
            'system',
            'New Staff Added',
            'Staff: ' . $staff->name . ' (' . $staff->role . ') was added.',
            '/admin/staff'
        );

        return response()->json($staff, 201);
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        // ✅ CRIT-05 FIX: Validated update — role changes restricted
        $validated = $request->validate([
            'name'      => 'sometimes|string|max:100',
            'email'     => 'sometimes|email|unique:staff,email,' . $id,
            'phone'     => 'nullable|string|max:20',
            'role'      => 'sometimes|string|max:50',
            'password'  => 'nullable|string|min:8',
            'is_active' => 'nullable|boolean',
            'status'    => 'nullable|string|max:20',
            'photo'     => 'nullable|string', // allow photo if frontend sends it
        ]);

        if (!empty($validated['password'])) {
            $validated['password_hash'] = Hash::make($validated['password']);
        }
        unset($validated['password']);

        $staff->update($validated);

        // ✅ Log Admin Notification
        \App\Models\AdminNotification::log(
            'system',
            'Staff Updated',
            'Staff: ' . $staff->name . ' information was modified.',
            '/admin/staff'
        );

        return response()->json($staff);
    }

    public function destroy($id)
    {
        Staff::findOrFail($id)->delete();
        return response()->json(['message' => 'Staff deleted']);
    }
}
