<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class StudentNotificationController extends Controller
{
    /**
     * Display notifications belonging to the logged-in student.
     */
    public function index()
    {
        $userId = Auth::id();

        $notifications = Notification::where('user_id', $userId)
            ->latest()
            ->paginate(15);

        $unreadNotificationCount = Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        return view('student.notifications', compact(
            'notifications',
            'unreadNotificationCount'
        ));
    }

    /**
     * Mark one notification as read.
     */
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $notification->update([
            'is_read' => true,
        ]);

        return back()->with(
            'success',
            'Notification marked as read.'
        );
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);

        return back()->with(
            'success',
            'All notifications have been marked as read.'
        );
    }
}
