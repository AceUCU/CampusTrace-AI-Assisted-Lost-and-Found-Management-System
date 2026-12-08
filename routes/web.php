<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Models\Claim;
use App\Models\Verification;
use App\Models\Notification;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminItemController;
use App\Http\Controllers\Admin\ClaimScheduleController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\UserManagementController;

use App\Http\Controllers\Student\StudentAuthController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentBrowseController;
use App\Http\Controllers\Student\StudentMyReportsController;
use App\Http\Controllers\Student\StudentAIMatchController;
use App\Http\Controllers\Student\StudentProfileController;
use App\Http\Controllers\Student\StudentReportController;
use App\Http\Controllers\Student\StudentNotificationController;
use App\Http\Controllers\Student\StudentClaimController;

use App\Http\Middleware\PreventBackHistory;


// ==========================
// Homepage
// ==========================

Route::get('/', function () {
    return view('welcome');
});


// ==========================
// Password Reset
// ==========================

Route::get('/reset-password/{token}', function (
    string $token,
    Request $request
) {
    return view('admin.auth.reset-password', [
        'token' => $token,
        'email' => $request->query('email', ''),
    ]);
})->name('password.reset');


Route::get('/password-reset-success', function () {
    return view('admin.auth.password-reset-success');
})->name('password.reset.success');


Route::post('/reset-password', function (Request $request) {

    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only(
            'email',
            'token',
            'password',
            'password_confirmation'
        ),
        function (User $user, string $password) {

            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();

        }
    );

    if ($status === Password::PASSWORD_RESET) {
        return redirect()
            ->route('password.reset.success')
            ->with('status', 'Your password has been reset successfully.');
    }

    return back()
        ->withErrors([
            'email' => 'The reset link is invalid or expired. Please request another one.',
        ])
        ->withInput($request->only('email'));

})->name('password.update');


// ==========================
// CampusTrace Admin Login
// ==========================

Route::get('/admin/login', [
    AdminAuthController::class,
    'showLogin'
])->name('admin.login');


Route::post('/admin/login', [
    AdminAuthController::class,
    'login'
])->name('admin.login.submit');


Route::redirect('/login', '/admin/login')->name('login');


// ==========================
// CampusTrace Admin Signup
// ==========================

Route::get('/admin/signup', [
    AdminAuthController::class,
    'showSignup'
])->name('admin.signup');


Route::post('/admin/signup', [
    AdminAuthController::class,
    'signup'
])->name('admin.signup.submit');


// ==========================
// Admin Forgot Password
// ==========================

Route::get('/admin/forgot-password', function () {
    return view('admin.auth.forgot-password');
})->name('admin.password.request');


Route::post('/admin/forgot-password', function (Request $request) {

    $request->validate([
        'email' => 'required|email',
    ]);

    $admin = User::where('email', strtolower($request->email))
        ->whereIn('role', ['admin', 'super_admin'])
        ->first();

    if ($admin) {
        Password::sendResetLink([
            'email' => $admin->email,
        ]);
    }

    return back()->with(
        'status',
        'If an Admin account exists with that email, a password reset link has been sent.'
    );

})->name('admin.password.email');


// ==========================
// Protected Admin Pages
// ==========================

Route::middleware([
    'auth',
    'admin',
    PreventBackHistory::class,
])->prefix('admin')->group(function () {


    // ==========================
    // Admin Dashboard
    // ==========================

    Route::get('/dashboard', function () {

        $totalItems = LostItem::count() + FoundItem::count();

        $pendingClaims = Claim::whereRaw(
            'LOWER(TRIM(claim_status)) = ?',
            ['pending']
        )->count();

        $foundItems = FoundItem::count();

        $activeUsers = User::where('role', 'campus_user')
            ->where('is_active', true)
            ->count();

        $pendingVerifications = Verification::whereRaw(
            'LOWER(TRIM(status)) = ?',
            ['pending']
        )->count();

        $newReports =
            LostItem::where('created_at', '>=', now()->subDays(7))->count()
            + FoundItem::where('created_at', '>=', now()->subDays(7))->count();

        $recentLostItems = LostItem::latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                $item->dashboard_type = 'Lost';
                return $item;
            });

        $recentFoundItems = FoundItem::latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                $item->dashboard_type = 'Found';
                return $item;
            });

        $recentItems = $recentLostItems
            ->concat($recentFoundItems)
            ->sortByDesc('created_at')
            ->take(5);

        $recentActivity = collect();

        return view('admin.dashboard', compact(
            'totalItems',
            'pendingClaims',
            'foundItems',
            'activeUsers',
            'pendingVerifications',
            'newReports',
            'recentItems',
            'recentActivity'
        ));

    })->name('admin.dashboard');


    // ==========================
    // Admin User Management
    // ==========================

    Route::get('/users', [
        UserManagementController::class,
        'index'
    ])->name('admin.users.index');


    Route::patch('/users/{user}/toggle-status', [
        UserManagementController::class,
        'toggleStatus'
    ])->name('admin.users.toggle-status');


    // NEW: Change Student or Regular Admin Role
    // Super Admin only (authorization is handled in the controller).
    Route::patch('/users/{user}/role', [
        UserManagementController::class,
        'updateRole'
    ])->name('admin.users.update-role');


    Route::get('/users/{user}/edit', [
        UserManagementController::class,
        'edit'
    ])->name('admin.users.edit');


    Route::put('/users/{user}', [
        UserManagementController::class,
        'update'
    ])->name('admin.users.update');


    Route::delete('/users/{user}', [
        UserManagementController::class,
        'destroy'
    ])->name('admin.users.destroy');


    // ==========================
    // Admin View All Items
    // ==========================

    Route::get('/lost-items', function () {

        $lostItems = LostItem::with('user')
            ->latest()
            ->get();

        $foundItems = FoundItem::with('user')
            ->latest()
            ->get();

        return view('admin.all-item', compact(
            'lostItems',
            'foundItems'
        ));

    })->name('admin.lost-items');


    // ==========================
    // Admin Item Management
    // ==========================

    // Admin Adds a Found Item
    Route::post('/found-items', [
        AdminItemController::class,
        'storeFound'
    ])->name('admin.items.found.store');


    // Admin Deletes a Lost Item
    Route::delete('/lost-items/{id}', [
        AdminItemController::class,
        'destroyLost'
    ])->name('admin.items.lost.destroy');


    // Admin Deletes a Found Item
    Route::delete('/found-items/{id}', [
        AdminItemController::class,
        'destroyFound'
    ])->name('admin.items.found.destroy');


    // ==========================
    // Admin Found Items
    // ==========================

    Route::get('/found-items', function () {

        $foundItems = FoundItem::with('user')->latest()->get();

        return view('admin.found-items', compact('foundItems'));

    })->name('admin.found-items');


    // ==========================
    // Admin Verification Requests
    // ==========================

    Route::get('/verifications', function () {

        $verifications = Verification::with('user')->latest()->get();

        return view('admin.verifications', compact('verifications'));

    })->name('admin.verifications');


    // ==========================
    // Admin Claim Schedules
    // ==========================

    Route::get('/claim-schedules', [
        ClaimScheduleController::class,
        'index'
    ])->name('admin.claim-schedules.index');


    // ==========================
    // Complete Claim
    // ==========================

    Route::post(
        '/claim-schedules/{claimId}/complete',
        [ClaimScheduleController::class, 'complete']
    )->name('admin.claim-schedules.complete');


    // ==========================
    // Approve Verification
    // ==========================

    Route::post('/verifications/{id}/approve', function ($id) {

        $verification = Verification::findOrFail($id);

        $verification->update([
            'status' => 'Approved',
        ]);

        Notification::create([
            'user_id' => $verification->user_id,
            'verification_id' => $verification->id,
            'found_item_id' => $verification->found_item_id,
            'title' => 'Verification Approved',
            'message' => 'Your verification request for "'
                . $verification->item_name
                . '" has been approved by the Admin. You can now proceed with scheduling your claim.',
            'is_read' => false,
        ]);

        return redirect()->route('admin.verifications')
            ->with(
                'success',
                'Verification approved successfully. Student notification has been created.'
            );

    })->name('admin.verifications.approve');


    // ==========================
    // Reject Verification
    // ==========================

    Route::post('/verifications/{id}/reject', function ($id) {

        DB::transaction(function () use ($id) {

            $verification = Verification::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                strtolower(trim((string) $verification->status))
                === 'completed'
            ) {
                throw new \Illuminate\Http\Exceptions\HttpResponseException(
                    redirect()->route('admin.verifications')
                        ->with('error', 'A completed verification cannot be rejected.')
                );
            }

            $verification->status = 'Rejected';
            $verification->save();

            $lostItem = null;

            if ($verification->lost_item_id) {
                $lostItem = LostItem::whereKey($verification->lost_item_id)
                    ->lockForUpdate()
                    ->first();
            }

            $foundItem = null;

            if ($verification->found_item_id) {
                $foundItem = FoundItem::whereKey($verification->found_item_id)
                    ->lockForUpdate()
                    ->first();
            }

            if ($lostItem) {

                $otherLostVerification = Verification::where(
                    'id',
                    '!=',
                    $verification->id
                )
                    ->where('lost_item_id', $lostItem->id)
                    ->whereIn(
                        DB::raw('LOWER(status)'),
                        ['pending', 'approved']
                    )
                    ->exists();

                if (
                    !$otherLostVerification &&
                    strtolower(trim((string) $lostItem->status)) !== 'completed'
                ) {
                    $lostItem->status = 'Active';
                    $lostItem->save();
                }
            }

            if ($foundItem) {

                $otherFoundVerification = Verification::where(
                    'id',
                    '!=',
                    $verification->id
                )
                    ->where('found_item_id', $foundItem->id)
                    ->whereIn(
                        DB::raw('LOWER(status)'),
                        ['pending', 'approved']
                    )
                    ->exists();

                if (
                    !$otherFoundVerification &&
                    strtolower(trim((string) $foundItem->status)) !== 'completed'
                ) {
                    $foundItem->status = 'Active';
                    $foundItem->save();
                }
            }

            $alreadyNotified = Notification::where(
                'user_id',
                $verification->user_id
            )
                ->where('verification_id', $verification->id)
                ->where('title', 'Verification Rejected')
                ->exists();

            if (
                $verification->user_id &&
                !$alreadyNotified
            ) {
                Notification::create([
                    'user_id' => $verification->user_id,
                    'verification_id' => $verification->id,
                    'found_item_id' => $verification->found_item_id,
                    'title' => 'Verification Rejected',
                    'message' => 'Your verification request for "'
                        . $verification->item_name
                        . '" has been rejected by the Admin. You may try again with another eligible report or submit a new verification request.',
                    'is_read' => false,
                ]);
            }

        });

        return redirect()->route('admin.verifications')
            ->with(
                'success',
                'Verification rejected successfully. Eligible lost and found reports have been reactivated, and the student has been notified.'
            );

    })->name('admin.verifications.reject');


    // ==========================
    // Admin Notifications
    // ==========================

    Route::get('/notifications', [
        AdminNotificationController::class,
        'index'
    ])->name('admin.notifications.index');


    Route::get('/notifications/latest', [
        AdminNotificationController::class,
        'latest'
    ])->name('admin.notifications.latest');


    Route::post('/notifications/{id}/read', [
        AdminNotificationController::class,
        'markAsRead'
    ])->name('admin.notifications.read');


    Route::post('/notifications/read-all', [
        AdminNotificationController::class,
        'markAllAsRead'
    ])->name('admin.notifications.read-all');


    // ==========================
    // Admin Profile Management
    // ==========================

    Route::get('/profile/edit', [
        AdminProfileController::class,
        'edit'
    ])->name('admin.profile.edit');


    Route::put('/profile/update', [
        AdminProfileController::class,
        'update'
    ])->name('admin.profile.update');


    // ==========================
    // Admin Logout
    // ==========================

    Route::post('/logout', [
        AdminAuthController::class,
        'logout'
    ])->name('admin.logout');

});


// ======================================
// FINDIT STUDENT AUTHENTICATION
// ======================================


// ==========================
// Student Login
// ==========================

Route::get('/student/login', [
    StudentAuthController::class,
    'showLogin'
])->name('student.login');


Route::post('/student/login', [
    StudentAuthController::class,
    'login'
])->name('student.login.submit');


// ==========================
// Student Signup
// ==========================

Route::get('/student/signup', [
    StudentAuthController::class,
    'showSignup'
])->name('student.signup');


Route::post('/student/signup', [
    StudentAuthController::class,
    'signup'
])->name('student.signup.submit');


// ==========================
// Student Forgot Password
// ==========================

Route::get('/student/forgot-password', [
    StudentAuthController::class,
    'showForgotPassword'
])->name('student.password.request');


Route::post('/student/forgot-password', [
    StudentAuthController::class,
    'sendResetLink'
])->name('student.password.email');


// ======================================
// PROTECTED STUDENT PAGES
// ======================================

Route::middleware(['student'])
    ->prefix('student')
    ->group(function () {


        // ==========================
        // Student Dashboard
        // ==========================

        Route::get('/dashboard', [
            StudentDashboardController::class,
            'index'
        ])->name('student.dashboard');


        // ==========================
        // Browse Lost and Found Items
        // ==========================

        Route::get('/browse-items', [
            StudentBrowseController::class,
            'index'
        ])->name('student.browse-items');


        // ==========================
        // My Reports
        // ==========================

        Route::get('/my-reports', [
            StudentMyReportsController::class,
            'index'
        ])->name('student.my-reports');


        // ======================================
        // STUDENT NOTIFICATIONS
        // ======================================

        Route::get('/notifications', [
            StudentNotificationController::class,
            'index'
        ])->name('student.notifications');


        Route::post('/notifications/{id}/read', [
            StudentNotificationController::class,
            'markAsRead'
        ])->name('student.notifications.read');


        Route::post('/notifications/mark-all-read', [
            StudentNotificationController::class,
            'markAllAsRead'
        ])->name('student.notifications.mark-all-read');


        // ======================================
        // STUDENT CLAIM SCHEDULING
        // ======================================

        Route::get('/claim-schedule', [
            StudentClaimController::class,
            'create'
        ])->name('student.claim-schedule.create');


        Route::post('/claim-schedule', [
            StudentClaimController::class,
            'store'
        ])->name('student.claim-schedule.store');


        // ======================================
        // STUDENT AI MATCHING
        // ======================================

        Route::get('/ai-matching', [
            StudentAIMatchController::class,
            'index'
        ])->name('student.ai-matching');


        Route::post('/ai-matching/compare', [
            StudentAIMatchController::class,
            'compare'
        ])->name('student.ai-matching.compare');


        Route::post('/ai-matching/reject', [
            StudentAIMatchController::class,
            'reject'
        ])->name('student.ai-matching.reject');


        // ======================================
        // STUDENT OWNERSHIP VERIFICATION
        // ======================================

        Route::get('/ai-matching/verify', [
            StudentAIMatchController::class,
            'showVerification'
        ])->name('student.ai-matching.verify');


        Route::post('/ai-matching/verify', [
            StudentAIMatchController::class,
            'verify'
        ])->name('student.ai-matching.verify.submit');


        // ======================================
        // STUDENT LOST AND FOUND REPORTS
        // ======================================

        Route::get('/report-lost', [
            StudentReportController::class,
            'createLost'
        ])->name('student.report.lost');


        Route::post('/report-lost', [
            StudentReportController::class,
            'storeLost'
        ])->name('student.report.lost.store');


        Route::get('/report-found', [
            StudentReportController::class,
            'createFound'
        ])->name('student.report.found');


        Route::post('/report-found', [
            StudentReportController::class,
            'storeFound'
        ])->name('student.report.found.store');


        Route::get('/report-submitted/{type}/{id}', [
            StudentReportController::class,
            'submitted'
        ])->name('student.report.submitted');


        // ======================================
        // STUDENT PROFILE MANAGEMENT
        // ======================================

        Route::get('/profile/edit', [
            StudentProfileController::class,
            'edit'
        ])->name('student.profile.edit');


        Route::put('/profile/update', [
            StudentProfileController::class,
            'update'
        ])->name('student.profile.update');


        // ==========================
        // Student Logout
        // ==========================

        Route::post('/logout', [
            StudentAuthController::class,
            'logout'
        ])->name('student.logout');

    });
