<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    // Display the complete notifications page.
    public function index()
    {
        $notifications = AdminNotification::latest()
            ->paginate(10);

        $unreadCount = AdminNotification::where('is_read', false)
            ->count();

        return view('admin.notification', compact(
            'notifications',
            'unreadCount'
        ));
    }

    // Return notifications as JSON for the dashboard.
    public function latest()
    {
        $notifications = AdminNotification::latest()
            ->take(10)
            ->get();

        $unreadCount = AdminNotification::where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    // Mark one notification as read.
    public function markAsRead($id)
    {
        $notification = AdminNotification::findOrFail($id);

        $notification->update([
            'is_read' => true,
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read.',
            ]);
        }

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Notification marked as read.');
    }

    // Mark all notifications as read.
    public function markAllAsRead()
    {
        AdminNotification::where('is_read', false)
            ->update(['is_read' => true]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read.',
            ]);
        }

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'All notifications marked as read.');
    }
}
