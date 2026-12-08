
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edit Admin Profile | CampusTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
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
                Manage your administrator account information.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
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
          action="{{ route('admin.profile.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        <!-- PROFILE INFORMATION CARD -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8 mb-6">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">
                    Profile Information
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Update your name, email address, contact number, and profile picture.
                </p>
            </div>


            <!-- PROFILE PICTURE -->
            <div class="flex flex-col sm:flex-row items-center gap-6 mb-8">

                <div class="shrink-0">

                    @if($admin->profile_picture)
                        <img id="profilePreview"
                             src="{{ $admin->profile_picture }}"
                             alt="Admin Profile Picture"
                             class="w-28 h-28 rounded-full object-cover border-4 border-blue-100 shadow-sm">
                    @else
                        <div id="profileInitial"
                             class="w-28 h-28 rounded-full bg-blue-100 text-blue-800 text-4xl font-bold flex items-center justify-center border-4 border-blue-50">

                            {{ strtoupper(substr($admin->name, 0, 1)) }}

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
                        Upload a JPG, PNG, or WEBP image. Maximum size: 5 MB.
                    </p>

                    <input type="file"
                           id="profile_picture_file"
                           accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-slate-600
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:bg-blue-50 file:text-blue-700
                                  file:font-semibold hover:file:bg-blue-100">

                    <input type="hidden"
                           name="profile_picture"
                           id="profile_picture"
                           value="{{ $admin->profile_picture }}">

                    <p id="uploadStatus"
                       class="text-xs text-slate-500 mt-2"></p>

                </div>

            </div>


            <div class="border-t border-slate-100 pt-6 space-y-5">

                <!-- NAME -->
                <div>
                    <label for="name"
                           class="block text-sm font-semibold text-slate-700 mb-2">

                        Full Name

                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $admin->name) }}"
                           required
                           maxlength="255"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- EMAIL -->
                <div>
                    <label for="email"
                           class="block text-sm font-semibold text-slate-700 mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $admin->email) }}"
                           required
                           maxlength="255"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('email')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- CONTACT NUMBER -->
                <div>
                    <label for="contact_number"
                           class="block text-sm font-semibold text-slate-700 mb-2">

                        Contact Number

                    </label>

                    <input type="tel"
                           id="contact_number"
                           name="contact_number"
                           value="{{ old('contact_number', $admin->contact_number) }}"
                           placeholder="09XXXXXXXXX"
                           maxlength="20"
                           required
                           autocomplete="tel"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('contact_number')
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
                    Leave these fields blank if you do not want to change your password.
                </p>
            </div>


            <div class="space-y-5">

                <!-- CURRENT PASSWORD -->
                <div>
                    <label for="current_password"
                           class="block text-sm font-semibold text-slate-700 mb-2">

                        Current Password

                    </label>

                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('current_password')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- NEW PASSWORD -->
                <div>
                    <label for="new_password"
                           class="block text-sm font-semibold text-slate-700 mb-2">

                        New Password

                    </label>

                    <input type="password"
                           id="new_password"
                           name="new_password"
                           autocomplete="new-password"
                           minlength="8"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('new_password')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- CONFIRM PASSWORD -->
                <div>
                    <label for="new_password_confirmation"
                           class="block text-sm font-semibold text-slate-700 mb-2">

                        Confirm New Password

                    </label>

                    <input type="password"
                           id="new_password_confirmation"
                           name="new_password_confirmation"
                           autocomplete="new-password"
                           minlength="8"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                </div>

            </div>

        </div>


        <!-- SAVE BUTTON -->
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a href="{{ route('admin.dashboard') }}"
               class="px-6 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold text-center hover:bg-slate-100 transition">

                Cancel

            </a>

            <button type="submit"
                    id="saveButton"
                    class="px-7 py-3 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition shadow-sm">

                Save Changes

            </button>

        </div>

    </form>

</div>


<script>
    const profileInput = document.getElementById('profile_picture_file');
    const profilePreview = document.getElementById('profilePreview');
    const profileInitial = document.getElementById('profileInitial');
    const uploadStatus = document.getElementById('uploadStatus');

    const profileForm = document.getElementById('profileForm');
    const saveButton = document.getElementById('saveButton');

    const cloudName = 'drlliyh8h';
    const uploadPreset = 'ml_default';

    let isUploading = false;


    // Preview selected profile picture.
    profileInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');
            this.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('The image must not exceed 5 MB.');
            this.value = '';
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

        reader.readAsDataURL(file);

        uploadStatus.textContent = 'Image selected. It will upload when you save.';
    });


    // Upload image to Cloudinary before submitting the profile.
    profileForm.addEventListener('submit', async function (event) {

        if (isUploading) {
            event.preventDefault();
            return;
        }

        const file = profileInput.files[0];

        if (!file) {
            return;
        }

        event.preventDefault();

        isUploading = true;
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

            // Save the Cloudinary URL in the hidden form field.
            document.getElementById('profile_picture').value =
                result.secure_url;

            uploadStatus.textContent = 'Picture uploaded successfully. Saving profile...';

            // Submit the form to Laravel.
            profileForm.submit();

        } catch (error) {

            alert('Unable to upload profile picture: ' + error.message);

            uploadStatus.textContent = 'Upload failed. Please try again.';

            isUploading = false;
            saveButton.disabled = false;
            saveButton.textContent = 'Save Changes';

        }

    });
</script>

</body>
</html>
