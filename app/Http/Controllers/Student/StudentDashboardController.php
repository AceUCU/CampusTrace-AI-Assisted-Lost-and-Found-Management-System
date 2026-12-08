<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    /**
     * Display the authenticated student's dashboard.
     */
    public function index()
    {
        // Get the currently authenticated student.
        $userId = Auth::id();

        // Count this student's lost reports.
        $lostCount = LostItem::where('user_id', $userId)
            ->count();

        // Count this student's found reports.
        $foundCount = FoundItem::where('user_id', $userId)
            ->count();

        // Calculate total reports.
        $totalReports = $lostCount + $foundCount;

        // Retrieve the five most recent lost reports.
        $recentLostItems = LostItem::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // Retrieve the five most recent found reports.
        $recentFoundItems = FoundItem::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // Count this student's unread notifications.
        $unreadNotificationCount = Notification::where(
            'user_id',
            $userId
        )
            ->where('is_read', false)
            ->count();

        // Display the dashboard.
        return view('student.dashboard', compact(
            'lostCount',
            'foundCount',
            'totalReports',
            'recentLostItems',
            'recentFoundItems',
            'unreadNotificationCount'
        ));
    }
}
