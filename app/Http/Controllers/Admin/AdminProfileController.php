<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class AdminProfileController extends Controller
{
    // Display the edit profile page.
    public function edit()
    {
        $admin = auth()->user();

        return view('admin.profile.edit', compact('admin'));
    }

    // Save profile information.
    public function update(Request $request)
    {
        $admin = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],

            // Contact number
            'contact_number' => 'required|string|max:20',

            'profile_picture' => [
                'nullable',
                'url',
                'max:2048',
                'regex:/^https:\/\/res\.cloudinary\.com\//',
            ],

            'current_password' => [
                'nullable',
                'required_with:new_password',
                'current_password',
            ],

            'new_password' => [
                'nullable',
                'required_with:current_password',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Update basic profile information.
        $admin->name = $validated['name'];
        $admin->email = strtolower($validated['email']);

        // Update contact number.
        $admin->contact_number = $validated['contact_number'];

        // Update the profile picture only when a new URL is provided.
        if (!empty($validated['profile_picture'])) {
            $admin->profile_picture = $validated['profile_picture'];
        }

        // Update the password only when a new password is provided.
        if (!empty($validated['new_password'])) {
            $admin->password = Hash::make($validated['new_password']);
        }

        // Save all changes.
        $admin->save();

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Your profile has been updated successfully.');
    }
}
