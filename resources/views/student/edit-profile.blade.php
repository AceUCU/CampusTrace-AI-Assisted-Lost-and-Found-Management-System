<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edit Student Profile | FindIT</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        input:focus {
            outline: none;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">

<div class="max-w-4xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900">
                Edit Profile
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Manage your student account information.
            </p>
        </div>

        <a href="{{ route('student.dashboard') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-100 transition">
            ← Back to Dashboard
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-xl">
            <p class="font-bold text-sm mb-2">
                Please check the following:
            </p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="profileForm"
          action="{{ route('student.profile.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        <!-- PERSONAL INFORMATION CARD -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8 mb-6">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">
                    Personal Information
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Update your profile picture, name, and student account details.
                </p>
            </div>

            <!-- PROFILE PICTURE -->
            <div class="flex flex-col sm:flex-row items-center gap-6 mb-8">

                <div class="shrink-0">

                    @if($student->profile_picture)
                        <img id="profilePreview"
                             src="{{ $student->profile_picture }}"
                             alt="Student Profile Picture"
                             class="w-28 h-28 rounded-full object-cover border-4 border-blue-100 shadow-sm">

                        <div id="profileInitial"
                             class="hidden w-28 h-28 rounded-full bg-blue-100 text-blue-800 text-4xl font-bold items-center justify-center border-4 border-blue-50">
                            {{ strtoupper(substr($student->name ?? 'S', 0, 1)) }}
                        </div>
                    @else
                        <div id="profileInitial"
                             class="w-28 h-28 rounded-full bg-blue-100 text-blue-800 text-4xl font-bold flex items-center justify-center border-4 border-blue-50">
                            {{ strtoupper(substr($student->name ?? 'S', 0, 1)) }}
                        </div>

                        <img id="profilePreview"
                             src=""
                             alt="Profile Preview"
                             class="hidden w-28 h-28 rounded-full object-cover border-4 border-blue-100 shadow-sm">
                    @endif

                </div>

                <div class="flex-1 text-center sm:text-left">
                    <h3 class="font-bold text-slate-800">
                        Profile Picture
                    </h3>

                    <p class="text-xs text-slate-500 mt-1 mb-4">
                        Upload a JPG, PNG, or WEBP image. Maximum size: 20 MB.
                    </p>

                    <input type="file"
                           id="profile_picture_file"
                           accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold hover:file:bg-blue-100">

                    <input type="hidden"
                           name="profile_picture"
                           id="profile_picture"
                           value="{{ old('profile_picture', $student->profile_picture) }}">

                    <p id="uploadStatus" class="text-xs text-slate-500 mt-2"></p>

                    @error('profile_picture')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="border-t border-slate-100 pt-6 space-y-5">

                <!-- FIRST NAME -->
                <div>
                    <label for="first_name" class="block text-sm font-semibold text-slate-700 mb-2">
                        First Name
                    </label>

                    <input type="text"
                           id="first_name"
                           name="first_name"
                           value="{{ old('first_name', $student->first_name) }}"
                           required
                           maxlength="100"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('first_name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- MIDDLE NAME -->
                <div>
                    <label for="middle_initial" class="block text-sm font-semibold text-slate-700 mb-2">
                        Middle Name / Initial
                    </label>

                    <input type="text"
                           id="middle_initial"
                           name="middle_initial"
                           value="{{ old('middle_initial', $student->middle_initial) }}"
                           maxlength="100"
                           placeholder="Enter middle name or initial"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('middle_initial')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- LAST NAME -->
                <div>
                    <label for="last_name" class="block text-sm font-semibold text-slate-700 mb-2">
                        Last Name
                    </label>

                    <input type="text"
                           id="last_name"
                           name="last_name"
                           value="{{ old('last_name', $student->last_name) }}"
                           required
                           maxlength="100"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('last_name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Gmail / Email Address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $student->email) }}"
                           required
                           maxlength="255"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('email')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- STUDENT NUMBER -->
                <div>
                    <label for="student_id" class="block text-sm font-semibold text-slate-700 mb-2">
                        Student Number
                    </label>

                    <input type="text"
                           id="student_id"
                           name="student_id"
                           value="{{ old('student_id', $student->student_id) }}"
                           required
                           maxlength="100"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('student_id')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        <!-- CHANGE PASSWORD CARD -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8 mb-6">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">
                    Change Password
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Changing your password is optional. You do not need to enter any password when updating your personal information.
                </p>
            </div>

            <div class="space-y-5">

                <!-- CURRENT PASSWORD -->
                <div>
                    <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-2">
                        Current Password
                        <span class="text-xs font-normal text-slate-400">(Only required when changing password)</span>
                    </label>

                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           placeholder="Enter your current password only if changing it"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('current_password')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-100 pt-5">

                    <p class="text-sm font-bold text-slate-700 mb-4">
                        New Password
                        <span class="text-xs font-normal text-slate-400">(Optional)</span>
                    </p>

                    <!-- NEW PASSWORD -->
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                            New Password
                        </label>

                        <input type="password"
                               id="password"
                               name="password"
                               autocomplete="new-password"
                               placeholder="Leave blank if you do not want to change it"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        <p class="text-xs text-slate-400 mt-2">
                            Minimum of 8 characters.
                        </p>

                        @error('password')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- CONFIRM NEW PASSWORD -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                            Confirm New Password
                        </label>

                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               autocomplete="new-password"
                               placeholder="Confirm your new password"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                </div>
            </div>
        </div>

        <!-- SAVE BUTTONS -->
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a href="{{ route('student.dashboard') }}"
               class="px-6 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold text-center hover:bg-slate-100 transition">
                Cancel
            </a>

            <button type="submit"
                    id="saveButton"
                    class="px-7 py-3 rounded-xl bg-blue-950 text-white text-sm font-bold hover:bg-blue-900 transition shadow-sm">
                Save Changes
            </button>

        </div>

    </form>

</div>

<!-- PROFILE AND PASSWORD SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const profileForm = document.getElementById('profileForm');

    const profileInput = document.getElementById('profile_picture_file');
    const profilePreview = document.getElementById('profilePreview');
    const profileInitial = document.getElementById('profileInitial');
    const hiddenProfilePicture = document.getElementById('profile_picture');

    const uploadStatus = document.getElementById('uploadStatus');
    const saveButton = document.getElementById('saveButton');

    const currentPassword = document.getElementById('current_password');
    const newPassword = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');

    const cloudName = 'drlliyh8h';
    const uploadPreset = 'ml_default';

    // Maximum image size: 20 MB
    const MAX_FILE_SIZE = 20 * 1024 * 1024;

    let isSubmitting = false;

    // PREVIEW PROFILE PICTURE
    profileInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        // Validate image format.
        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');
            this.value = '';
            uploadStatus.textContent = 'Invalid image format.';
            return;
        }

        // Validate image size: 20 MB.
        if (file.size > MAX_FILE_SIZE) {
            alert('The image must not exceed 20 MB.');
            this.value = '';
            uploadStatus.textContent = 'Selected image exceeds the 20 MB limit.';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {

            profilePreview.src = event.target.result;
            profilePreview.classList.remove('hidden');

            if (profileInitial) {
                profileInitial.classList.add('hidden');
            }
        };

        reader.onerror = function () {
            alert('Unable to preview this image. Please try another file.');
        };

        reader.readAsDataURL(file);

        uploadStatus.textContent =
            'Image selected (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB). It will upload when you save.';
    });


    // FORM SUBMISSION
    profileForm.addEventListener('submit', async function (event) {

        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        // Validate current password only when changing password.
        if (newPassword.value.length > 0 && !currentPassword.value.trim()) {

            event.preventDefault();

            currentPassword.focus();

            alert('Please enter your current password to change your password.');

            return;
        }

        // Validate new password length.
        if (newPassword.value.length > 0 && newPassword.value.length < 8) {

            event.preventDefault();

            newPassword.focus();

            alert('Your new password must contain at least 8 characters.');

            return;
        }

        // Validate password confirmation.
        if (
            newPassword.value.length > 0 &&
            newPassword.value !== confirmPassword.value
        ) {

            event.preventDefault();

            confirmPassword.focus();

            alert('Your new password and confirmation password do not match.');

            return;
        }

        // Confirmation without a new password.
        if (
            newPassword.value.length === 0 &&
            confirmPassword.value.length > 0
        ) {

            event.preventDefault();

            newPassword.focus();

            alert('Please enter your new password first.');

            return;
        }

        const file = profileInput.files[0];

        // No new picture: submit normally.
        if (!file) {

            isSubmitting = true;

            saveButton.disabled = true;
            saveButton.textContent = 'Saving Changes...';

            return;
        }

        // Upload selected picture before submitting.
        event.preventDefault();

        isSubmitting = true;

        saveButton.disabled = true;
        saveButton.textContent = 'Uploading Picture...';

        uploadStatus.textContent = 'Uploading your profile picture...';

        try {

            const formData = new FormData();

            formData.append('file', file);
            formData.append('upload_preset', uploadPreset);

            const response = await fetch(
                `https://api.cloudinary.com/v1_1/${cloudName}/image/upload`,
                {
                    method: 'POST',
                    body: formData
                }
            );

            const result = await response.json();

            if (!response.ok || !result.secure_url) {

                throw new Error(
                    result.error?.message || 'Cloudinary upload failed.'
                );
            }

            // Save Cloudinary URL into the hidden input.
            hiddenProfilePicture.value = result.secure_url;

            uploadStatus.textContent =
                'Picture uploaded successfully. Saving your profile...';

            saveButton.textContent = 'Saving Changes...';

            // Submit without triggering this event listener again.
            HTMLFormElement.prototype.submit.call(profileForm);

        } catch (error) {

            console.error('Cloudinary upload error:', error);

            alert('Unable to upload profile picture: ' + error.message);

            uploadStatus.textContent = 'Upload failed. Please try again.';

            isSubmitting = false;

            saveButton.disabled = false;
            saveButton.textContent = 'Save Changes';
        }

    });

});
</script>

</body>
</html>
