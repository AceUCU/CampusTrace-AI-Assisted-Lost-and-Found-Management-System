<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\User;
use Cloudinary\Api\Upload\UploadApi;

class AuthController extends Controller
{
    /**
     * Return a disabled account response without administrator details.
     */
    private function disabledAccountResponse(User $user)
    {
        return response()->json([
            'success' => false,
            'account_disabled' => true,
            'message' => 'Your account has been disabled by the administrator. Please contact the administrator for assistance.',
        ], 403);
    }

    /**
     * Get active administrator contact details.
     * GET /api/active-admins
     */
    public function activeAdminContact()
    {
        $admins = User::whereIn('role', ['admin', 'super_admin'])
            ->where('is_active', true)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'email',
                'contact_number',
            ]);

        return response()->json([
            'success' => true,
            'admins' => $admins,
        ], 200);
    }

    // REGISTER STUDENT ACCOUNT
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_initial' => 'nullable|string|max:10',
            'last_name' => 'required|string|max:255',
            'student_id' => 'required|string|max:50|unique:users,student_id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $fullName = trim(
            $request->first_name . ' ' .
            ($request->middle_initial
                ? $request->middle_initial . ' '
                : '') .
            $request->last_name
        );

        $user = User::create([
            'name' => $fullName,
            'first_name' => $request->first_name,
            'middle_initial' => $request->middle_initial,
            'last_name' => $request->last_name,
            'student_id' => $request->student_id,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'campus_user',
        ]);

        return response()->json([
            'message' => 'Account created successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'first_name' => $user->first_name,
                'middle_initial' => $user->middle_initial,
                'last_name' => $user->last_name,
                'student_id' => $user->student_id,
                'email' => $user->email,
                'role' => $user->role,
                'profile_picture' => $user->profile_picture,
            ],
        ], 201);
    }

    // LOGIN USING EMAIL ADDRESS OR STUDENT ID
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = trim($request->email);

        $user = User::where('email', $identifier)
            ->orWhere('student_id', $identifier)
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Invalid email or student ID. No account found.',
            ], 401);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Incorrect password. Please try again.',
            ], 401);
        }

        if ($user->role !== 'campus_user') {
            return response()->json([
                'message' => 'Admin accounts cannot log in to the FindIT mobile app.',
            ], 403);
        }

        if (!$user->is_active) {
            return $this->disabledAccountResponse($user);
        }

        return response()->json([
            'message' => 'Login successful.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'first_name' => $user->first_name,
                'middle_initial' => $user->middle_initial,
                'last_name' => $user->last_name,
                'student_id' => $user->student_id,
                'email' => $user->email,
                'role' => $user->role,
                'profile_picture' => $user->profile_picture,
            ],
        ], 200);
    }

    // GET USER PROFILE
    public function profile($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }

        if ($user->role === 'campus_user' && !$user->is_active) {
            return $this->disabledAccountResponse($user);
        }

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'first_name' => $user->first_name,
                'middle_initial' => $user->middle_initial,
                'last_name' => $user->last_name,
                'student_id' => $user->student_id,
                'email' => $user->email,
                'role' => $user->role,
                'profile_picture' => $user->profile_picture,
            ],
        ], 200);
    }

    // FORGOT PASSWORD
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'Password reset instructions have been sent to your email.',
            ], 200);
        }

        return response()->json([
            'message' => 'Unable to send reset instructions. Check the email address and mail configuration.',
        ], 422);
    }

    // RESET PASSWORD
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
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
                ]);

                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Your password has been reset successfully.',
            ], 200);
        }

        return response()->json([
            'message' => 'Invalid or expired password reset token.',
        ], 422);
    }

    // CHANGE PASSWORD
    public function changePassword(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'user_id' => 'required|integer|exists:users,id',
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check your password details.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::find($request->user_id);

        if (!$user || !Hash::check(
            $request->current_password,
            $user->password
        )) {
            return response()->json([
                'message' => 'Your current password is incorrect.',
            ], 401);
        }

        if ($user->role !== 'campus_user') {
            return response()->json([
                'message' => 'Unauthorized account.',
            ], 403);
        }

        if (!$user->is_active) {
            return $this->disabledAccountResponse($user);
        }

        if (Hash::check($request->new_password, $user->password)) {
            return response()->json([
                'message' => 'Your new password must be different from your current password.',
            ], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'message' => 'Password updated successfully.',
        ], 200);
    }

    // UPDATE PROFILE
    public function updateProfile(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'first_name' => 'required|string|max:255',
            'middle_initial' => 'nullable|string|max:10',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $request->user_id,
            ],
            'profile_picture' => 'nullable|url|max:2048',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->role !== 'campus_user') {
            return response()->json([
                'message' => 'Unauthorized account.',
            ], 403);
        }

        if (!$user->is_active) {
            return $this->disabledAccountResponse($user);
        }

        $fullName = trim(
            $request->first_name . ' ' .
            ($request->middle_initial
                ? $request->middle_initial . ' '
                : '') .
            $request->last_name
        );

        $user->first_name = $request->first_name;
        $user->middle_initial = $request->middle_initial;
        $user->last_name = $request->last_name;
        $user->name = $fullName;
        $user->email = $request->email;

        if ($request->exists('profile_picture')) {
            $user->profile_picture = $request->input('profile_picture');
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'first_name' => $user->first_name,
                'middle_initial' => $user->middle_initial,
                'last_name' => $user->last_name,
                'student_id' => $user->student_id,
                'email' => $user->email,
                'role' => $user->role,
                'profile_picture' => $user->profile_picture,
            ],
        ], 200);
    }

    // UPLOAD PROFILE PICTURE TO CLOUDINARY
    public function uploadProfilePicture(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->role !== 'campus_user') {
            return response()->json([
                'message' => 'Unauthorized account.',
            ], 403);
        }

        if (!$user->is_active) {
            return $this->disabledAccountResponse($user);
        }

        try {
            $upload = (new UploadApi())->upload(
                $request->file('profile_picture')->getRealPath(),
                [
                    'folder' => 'find_it/profile_pictures',
                ]
            );

            $user->profile_picture = $upload['secure_url'];
            $user->save();

            return response()->json([
                'message' => 'Profile picture uploaded successfully.',
                'user' => [
                    'id' => $user->id,
                    'profile_picture' => $user->profile_picture,
                ],
            ], 200);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Unable to upload profile picture.',
            ], 500);
        }
    }

    // UPDATE USER ONLINE/OFFLINE ACTIVITY
    public function heartbeat(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $user = User::find($request->user_id);

        if (!$user || $user->role !== 'campus_user') {
            return response()->json([
                'message' => 'Unauthorized user.',
            ], 403);
        }

        if (!$user->is_active) {
            return $this->disabledAccountResponse($user);
        }

        $user->last_seen_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User activity updated.',
            'last_seen_at' => $user->last_seen_at,
        ], 200);
    }
}
