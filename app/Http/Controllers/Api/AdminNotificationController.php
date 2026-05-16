<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index()
    {
        // ✅ LOW-09 FIX: Return unread_count for badge display
        $notifications = AdminNotification::orderBy('created_at', 'desc')->limit(50)->get();
        $unreadCount   = AdminNotification::where('is_read', false)->count();
        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    public function markAsRead($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->update(['is_read' => true]);
        return response()->json(['message' => 'Marked as read']);
    }

    public function markAllAsRead()
    {
        AdminNotification::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['message' => 'All marked as read']);
    }

    public function destroy($id)
    {
        AdminNotification::findOrFail($id)->delete(); // ✅ Respects SoftDeletes
        return response()->json(['message' => 'Notification deleted']);
    }

    public function clearAll()
    {
        // ✅ REG-02 FIX: Use Eloquent delete() — respects SoftDeletes, NOT truncate()
        AdminNotification::query()->delete();
        return response()->json(['message' => 'All notifications archived']);
    }

    public function sendCustom(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
            'target' => 'required|in:all,last7'
        ]);

        $successCount = \App\Services\FirebaseService::broadcastToCustomers(
            $request->title,
            $request->body,
            $request->target
        );

        return response()->json([
            'message' => "Notification broadcasted successfully to $successCount customers.",
            'success_count' => $successCount
        ]);
    }
}
