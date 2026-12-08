<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ======================================
        // CHECK IF USER IS AUTHENTICATED
        // ======================================

        if (!Auth::check()) {
            return redirect()
                ->route('student.login')
                ->with('error', 'Please log in to access the Student Portal.');
        }

        $user = Auth::user();


        // ======================================
        // PREVENT ADMIN ACCESS TO STUDENT PORTAL
        // ======================================

        if ($user->role !== 'campus_user') {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('student.login')
                ->withErrors([
                    'login' => 'Your account is not authorized to access the Student Portal. Please use the appropriate login page.',
                ]);
        }


        // ======================================
        // CHECK IF STUDENT ACCOUNT IS ACTIVE
        // ======================================

        if (!$user->is_active) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('student.login')
                ->with('account_disabled', true)
                ->with('disabled_message', 'Your student account has been disabled. Please contact the administrator.')
                ->withErrors([
                    'login' => 'Your student account is disabled.',
                ]);
        }


        // ======================================
        // ALLOW AUTHORIZED STUDENT ACCESS
        // ======================================

        return $next($request);
    }
}
