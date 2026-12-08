<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminAuthController extends Controller
{
    // ==========================================
    // SHOW ADMIN LOGIN
    // ==========================================

    public function showLogin()
    {
        if (
            Auth::check() &&
            in_array(Auth::user()->role, ['admin', 'super_admin'], true) &&
            Auth::user()->is_active
        ) {
            return redirect()->route('admin.dashboard');
        }

        return response()
            ->view('admin.auth.login')
            ->header(
                'Cache-Control',
                'no-store, no-cache, must-revalidate, max-age=0'
            )
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }


    // ==========================================
    // PROCESS ADMIN LOGIN
    // ==========================================

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        $email = strtolower(trim($credentials['email']));

        // Find the Admin or Super Admin account,
        // including disabled accounts.
        $user = User::whereRaw('LOWER(email) = ?', [$email])
            ->whereIn('role', ['admin', 'super_admin'])
            ->first();

        // No administrator account exists.
        if (!$user) {
            return back()
                ->withErrors([
                    'email' => 'No administrator account was found with this email.',
                ])
                ->onlyInput('email');
        }

        // Verify the password before revealing account status.
        if (!Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors([
                    'email' => 'Incorrect password. Please check your password and try again.',
                ])
                ->onlyInput('email');
        }

        // Check whether the administrator account is disabled.
        if (!$user->is_active) {
            return back()
                ->withErrors([
                    'email' => 'Your account has been disabled by the Super Admin. Please contact the Super Admin for assistance.',
                ])
                ->onlyInput('email');
        }

        // Authenticate active Admin or Super Admin.
        Auth::guard('web')->login(
            $user,
            $request->boolean('remember')
        );

        $request->session()->regenerate();

        return redirect()->intended(
            route('admin.dashboard')
        );
    }


    // ==========================================
    // SHOW ADMIN SIGNUP
    // ==========================================

    public function showSignup()
    {
        if (
            Auth::check() &&
            in_array(Auth::user()->role, ['admin', 'super_admin'], true) &&
            Auth::user()->is_active
        ) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.signup');
    }


    // ==========================================
    // CREATE REGULAR ADMIN ACCOUNT
    // ==========================================

    public function signup(Request $request)
    {
        $validated = $request->validate([

            'first_name' => [
                'required',
                'string',
                'max:255',
            ],

            'middle_initial' => [
                'required',
                'regex:/^[A-Za-z]$/',
            ],

            'last_name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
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

        ], [

            'first_name.required' => 'Please enter your first name.',

            'middle_initial.required' => 'Please enter your middle initial.',

            'middle_initial.regex' => 'Your middle initial must contain exactly one letter.',

            'last_name.required' => 'Please enter your last name.',

            'email.required' => 'Please enter your email address.',

            'email.email' => 'Please enter a valid email address.',

            'email.unique' => 'This email is already taken. Please use another email address.',

            'password.required' => 'Please enter a password.',

            'password.min' => 'Your password must contain at least 8 characters.',

            'password.confirmed' => 'Your password confirmation does not match.',

            'terms.accepted' => 'You must accept the Terms and Conditions.',

        ]);

        // Build the complete name.
        $fullName = trim(
            $validated['first_name'] . ' ' .
            strtoupper($validated['middle_initial']) . '. ' .
            $validated['last_name']
        );

        // Create a regular Admin account only.
        // Never accept the role from the signup form.
        User::create([
            'name' => $fullName,
            'first_name' => $validated['first_name'],
            'middle_initial' => strtoupper($validated['middle_initial']),
            'last_name' => $validated['last_name'],
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Do not automatically log in the newly created account.
        return redirect()
            ->route('admin.login')
            ->with(
                'success',
                'Regular Admin account created successfully. You can now sign in.'
            );
    }


    // ==========================================
    // ADMIN LOGOUT
    // ==========================================

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with(
                'success',
                'You have been logged out successfully.'
            );
    }
}
