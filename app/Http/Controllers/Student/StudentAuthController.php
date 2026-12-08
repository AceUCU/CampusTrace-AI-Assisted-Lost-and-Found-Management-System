<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Models\User;

class StudentAuthController extends Controller
{
    // ======================================
    // DISPLAY STUDENT LOGIN PAGE
    // ======================================

    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === 'campus_user' && $user->is_active) {
                return redirect()->route('student.dashboard');
            }

            if ($user->role === 'admin' && $user->is_active) {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('student.login');
    }


    // ======================================
    // PROCESS STUDENT LOGIN
    // EMAIL OR STUDENT NUMBER
    // ======================================

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = trim($validated['login']);

        // Find account using email or student ID.
        $account = User::where(function ($query) use ($identifier) {
            $query->where('email', strtolower($identifier))
                  ->orWhere('student_id', $identifier);
        })->first();

        // Prevent admin accounts from using Student Login.
        if ($account && $account->role === 'admin') {
            return back()
                ->withErrors([
                    'login' => 'Admin accounts cannot log in through the Student Portal. Please use the Admin Login page.',
                ])
                ->withInput($request->only('login', 'remember'));
        }

        // Prevent disabled student accounts from logging in.
        if (
            $account &&
            $account->role === 'campus_user' &&
            !$account->is_active
        ) {
            return back()
                ->with('account_disabled', true)
                ->with('disabled_message', 'Your student account has been disabled. Please contact the administrator.')
                ->with('disabled_admin_email', null)
                ->withErrors([
                    'login' => 'Your student account is disabled.',
                ])
                ->withInput($request->only('login', 'remember'));
        }

        // Authenticate only active student accounts.
        if (
            $account &&
            $account->role === 'campus_user' &&
            $account->is_active &&
            Auth::attempt([
                'email' => $account->email,
                'password' => $validated['password'],
                'role' => 'campus_user',
                'is_active' => true,
            ], $request->boolean('remember'))
        ) {
            $request->session()->regenerate();

            return redirect()->intended(
                route('student.dashboard')
            );
        }

        // Invalid credentials.
        return back()
            ->withErrors([
                'login' => 'Invalid student email/student number or password.',
            ])
            ->withInput($request->only('login', 'remember'));
    }


    // ======================================
    // DISPLAY STUDENT SIGNUP PAGE
    // ======================================

    public function showSignup()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === 'campus_user' && $user->is_active) {
                return redirect()->route('student.dashboard');
            }

            if ($user->role === 'admin' && $user->is_active) {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('student.signup');
    }


    // ======================================
    // REGISTER NEW STUDENT ACCOUNT
    // ======================================

    public function signup(Request $request)
    {
        $validated = $request->validate([
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'middle_initial' => [
                'nullable',
                'string',
                'max:10',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'student_id' => [
                'required',
                'string',
                'max:50',
                'unique:users,student_id',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'terms' => [
                'accepted',
            ],
        ]);

        // Compose full student name.
        $fullName = trim(
            $validated['first_name'] . ' ' .
            ($validated['middle_initial'] ?? '') . ' ' .
            $validated['last_name']
        );

        // Always create a campus_user account.
        // Never accept a role submitted by the browser.
        $student = User::create([
            'first_name' => $validated['first_name'],
            'middle_initial' => $validated['middle_initial'] ?? null,
            'last_name' => $validated['last_name'],
            'name' => preg_replace('/\s+/', ' ', $fullName),
            'student_id' => $validated['student_id'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'role' => 'campus_user',
            'is_active' => true,
        ]);

        // Automatically log in the new student.
        Auth::login($student);

        $request->session()->regenerate();

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'Your student account has been created successfully. Welcome to FindIT!');
    }


    // ======================================
    // DISPLAY STUDENT FORGOT PASSWORD PAGE
    // ======================================

    public function showForgotPassword()
    {
        return view('student.forgot-password');
    }


    // ======================================
    // SEND STUDENT PASSWORD RESET LINK
    // ======================================

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
            ],
        ]);

        $email = strtolower(trim($request->email));

        // Only find active student accounts.
        $student = User::where('email', $email)
            ->where('role', 'campus_user')
            ->where('is_active', true)
            ->first();

        // Do not send reset links to admins or disabled accounts.
        if (!$student) {
            return back()
                ->withErrors([
                    'email' => 'No active student account was found with that email address.',
                ])
                ->withInput($request->only('email'));
        }

        // Send password reset email.
        $status = Password::sendResetLink([
            'email' => $student->email,
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'status',
                'A password reset link has been sent to your registered email address.'
            );
        }

        return back()
            ->withErrors([
                'email' => 'Unable to send the password reset link. Please try again later.',
            ])
            ->withInput($request->only('email'));
    }


    // ======================================
    // LOG OUT STUDENT
    // ======================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('student.login')
            ->with('success', 'You have logged out successfully.');
    }
}
