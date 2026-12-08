<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentProfileController extends Controller
{
    /**
     * Display the student's profile edit page.
     */
    public function edit()
    {
        $student = Auth::user();

        return view('student.edit-profile', compact('student'));
    }

    /**
     * Update the student's profile.
     */
    public function update(Request $request)
    {
        $student = Auth::user();

        $validated = $request->validate([

            // Personal information
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'middle_initial' => [
                'nullable',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student->id),
            ],

            'student_id' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users', 'student_id')->ignore($student->id),
            ],

            // Current password is required only when changing password.
            'current_password' => [
                'nullable',
                'required_with:password',
                'current_password',
            ],

            // New password is optional.
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            // Profile picture is uploaded directly to Cloudinary.
            // This field stores the returned image URL, not the image file.
            'profile_picture' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        // Update first name.
        $student->first_name = $validated['first_name'];

        // Update middle name or initial.
        $student->middle_initial = $validated['middle_initial'] ?? null;

        // Update last name.
        $student->last_name = $validated['last_name'];

        // Update combined full name.
        $student->name = trim(
            $student->first_name . ' ' .
            ($student->middle_initial
                ? $student->middle_initial . ' '
                : '') .
            $student->last_name
        );

        // Update email and student number.
        $student->email = strtolower($validated['email']);
        $student->student_id = $validated['student_id'];

        // Update profile picture URL if provided.
        if (
            array_key_exists('profile_picture', $validated) &&
            !empty($validated['profile_picture'])
        ) {
            $student->profile_picture = $validated['profile_picture'];
        }

        // Update password only when a new password is provided.
        // The User model's hashed cast automatically hashes it.
        if (!empty($validated['password'])) {
            $student->password = $validated['password'];
        }

        // Save all changes.
        $student->save();

        return redirect()
            ->route('student.profile.edit')
            ->with('success', 'Your profile has been updated successfully.');
    }
}
