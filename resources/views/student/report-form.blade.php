<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report {{ ucfirst($reportType) }} Item | FindIT</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .form-control {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 13px 15px;
            background: white;
            outline: none;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #002DE3;
            box-shadow: 0 0 0 2px rgba(0,45,227,.08);
        }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #6b7280;
            margin-bottom: 7px;
        }
    </style>
</head>

<body class="bg-[#F0F2F5] min-h-screen">

@php
    $isLost = $reportType === 'lost';

    $locationField = $isLost
        ? 'last_seen_location'
        : 'found_location';

    $locationLabel = $isLost
        ? 'Last Seen Location'
        : 'Found Location';

    $locationPlaceholder = $isLost
        ? 'e.g. Library'
        : 'e.g. Library';

    $submitRoute = $isLost
        ? 'student.report.lost.store'
        : 'student.report.found.store';
@endphp

<header class="bg-[#001B44] text-white">
    <div class="max-w-5xl mx-auto px-5 py-5">

        <div class="flex items-center justify-between">
            <a href="{{ route('student.dashboard') }}"
               class="text-white hover:text-blue-200 text-sm">
                ← Back
            </a>

            <h1 class="text-xl font-extrabold tracking-wide">
                FindIT
            </h1>

            <div class="w-12"></div>
        </div>

        <div class="grid grid-cols-2 gap-3 mt-6">

            <a href="{{ route('student.report.lost') }}"
               class="rounded-xl py-3 text-center text-sm font-bold
               {{ $isLost ? 'bg-[#FF2D2D] text-white' : 'text-white/60 hover:bg-white/10' }}">
                ⚠ Lost Item
            </a>

            <a href="{{ route('student.report.found') }}"
               class="rounded-xl py-3 text-center text-sm font-bold
               {{ !$isLost ? 'bg-[#2ECC71] text-white' : 'text-white/60 hover:bg-white/10' }}">
                ✓ Found Item
            </a>

        </div>
    </div>
</header>

<main class="max-w-3xl mx-auto px-4 py-8">

    <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-8">

        <div class="mb-6">
            <h2 class="text-xl font-extrabold text-[#001B44]">
                Report {{ $isLost ? 'Lost' : 'Found' }} Item
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Please provide accurate information about the item.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <p class="font-bold mb-2">Please check the following:</p>

                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="reportForm"
              action="{{ route($submitRoute) }}"
              method="POST">

            @csrf

            <input type="hidden"
                   name="image_url"
                   id="image_url"
                   value="{{ old('image_url') }}">

            <!-- Image Upload -->

            <div class="mb-6">

                <label class="field-label">Item Photo (Optional)</label>

                <label for="itemImage"
                       class="relative flex flex-col items-center justify-center
                       h-40 border border-dashed border-gray-300 rounded-xl
                       bg-gray-50 cursor-pointer overflow-hidden hover:bg-gray-100">

                    <img id="imagePreview"
                         class="hidden absolute inset-0 w-full h-full object-cover">

                    <div id="uploadPlaceholder"
                         class="text-center px-4">

                        <div class="text-3xl mb-2">📷</div>

                        <p class="text-sm font-semibold text-gray-600">
                            Tap to Add Photo
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Select an image from your device
                        </p>
                    </div>

                    <div id="uploadOverlay"
                         class="hidden absolute inset-0 bg-black/60
                         text-white flex flex-col items-center justify-center">

                        <div class="animate-spin rounded-full h-7 w-7
                                    border-2 border-white border-t-transparent">
                        </div>

                        <p id="uploadText" class="text-sm mt-3">
                            Uploading Photo...
                        </p>
                    </div>

                </label>

                <input type="file"
                       id="itemImage"
                       accept="image/*"
                       class="hidden">

                <button type="button"
                        id="removeImage"
                        class="hidden text-xs text-red-600 font-semibold mt-2">
                    Remove selected photo
                </button>

                <p class="text-xs text-gray-400 mt-2">
                    Your selected photo will be uploaded before the report is submitted.
                </p>
            </div>

            <!-- Item Name -->

            <div class="mb-5">
                <label class="field-label">
                    Item Name <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="item_name"
                       value="{{ old('item_name') }}"
                       class="form-control"
                       placeholder="e.g. Black Bag Nike"
                       maxlength="255"
                       required>
            </div>

            <!-- Category -->

            <div class="mb-5">
                <label class="field-label">
                    Category <span class="text-red-500">*</span>
                </label>

                <select name="category"
                        class="form-control"
                        required>

                    <option value="">Select Category</option>

                    @foreach ([
                        'Electronics',
                        'Bags',
                        'Clothing',
                        'Accessories',
                        'Documents',
                        'Others'
                    ] as $category)

                        <option value="{{ $category }}"
                            {{ old('category') === $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>

                    @endforeach

                </select>
            </div>

            <!-- Brand -->

            <div class="mb-5">
                <label class="field-label">
                    Brand (Optional)
                </label>

                <input type="text"
                       name="brand"
                       value="{{ old('brand') }}"
                       class="form-control"
                       placeholder="e.g. Nike"
                       maxlength="255">
            </div>

            <!-- Location -->

            <div class="mb-5">
                <label class="field-label">
                    {{ $locationLabel }}
                    <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="{{ $locationField }}"
                       value="{{ old($locationField) }}"
                       class="form-control"
                       placeholder="{{ $locationPlaceholder }}"
                       maxlength="255"
                       required>
            </div>

            <!-- Date -->

            <div class="mb-5">
                <label class="field-label">
                    Date <span class="text-red-500">*</span>
                </label>

                <input type="date"
                       name="date"
                       value="{{ old('date') }}"
                       class="form-control"
                       min="2000-01-01"
                       max="2100-12-31"
                       required>
            </div>

            <!-- Description -->

            <div class="mb-6">
                <label class="field-label">
                    Description (e.g. color, size, unique features)
                </label>

                <textarea name="description"
                          rows="4"
                          maxlength="5000"
                          class="form-control resize-y"
                          placeholder="Provide a detailed description">{{ old('description') }}</textarea>
            </div>

            <!-- Submit -->

            <button type="submit"
                    id="submitButton"
                    class="w-full bg-[#002DE3] hover:bg-blue-800
                    text-white font-bold rounded-xl py-4
                    transition disabled:opacity-60 disabled:cursor-not-allowed">

                <span id="submitText">Submit Report</span>

            </button>

        </form>
    </div>

</main>

<script>
    const imageInput = document.getElementById('itemImage');
    const imagePreview = document.getElementById('imagePreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const removeImage = document.getElementById('removeImage');
    const uploadOverlay = document.getElementById('uploadOverlay');
    const uploadText = document.getElementById('uploadText');

    const reportForm = document.getElementById('reportForm');
    const submitButton = document.getElementById('submitButton');
    const submitText = document.getElementById('submitText');
    const imageUrlInput = document.getElementById('image_url');

    const cloudinaryCloudName = 'drlliyh8h';
    const cloudinaryUploadPreset = 'ml_default';

    let selectedFile = null;
    let isSubmitting = false;

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image.');
            this.value = '';
            return;
        }

        selectedFile = file;

        const reader = new FileReader();

        reader.onload = function (event) {
            imagePreview.src = event.target.result;
            imagePreview.classList.remove('hidden');
            uploadPlaceholder.classList.add('hidden');
            removeImage.classList.remove('hidden');
        };

        reader.readAsDataURL(file);
    });

    removeImage.addEventListener('click', function () {
        selectedFile = null;
        imageInput.value = '';
        imagePreview.src = '';
        imagePreview.classList.add('hidden');
        uploadPlaceholder.classList.remove('hidden');
        removeImage.classList.add('hidden');
        imageUrlInput.value = '';
    });

    async function uploadImageToCloudinary() {
        const formData = new FormData();

        formData.append('file', selectedFile);
        formData.append('upload_preset', cloudinaryUploadPreset);

        const response = await fetch(
            `https://api.cloudinary.com/v1_1/${cloudinaryCloudName}/image/upload`,
            {
                method: 'POST',
                body: formData
            }
        );

        const data = await response.json();

        if (!response.ok || !data.secure_url) {
            throw new Error(
                data.error?.message || 'Cloudinary image upload failed.'
            );
        }

        return data.secure_url;
    }

    reportForm.addEventListener('submit', async function (event) {
        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        if (!selectedFile) {
            return;
        }

        event.preventDefault();

        isSubmitting = true;
        submitButton.disabled = true;
        submitText.textContent = 'Uploading Photo...';

        uploadOverlay.classList.remove('hidden');

        try {
            const imageUrl = await uploadImageToCloudinary();

            imageUrlInput.value = imageUrl;

            uploadText.textContent = 'Photo uploaded. Submitting report...';
            submitText.textContent = 'Submitting Report...';

            reportForm.submit();

        } catch (error) {
            alert(error.message || 'Unable to upload the selected photo.');

            isSubmitting = false;
            submitButton.disabled = false;
            submitText.textContent = 'Submit Report';

            uploadOverlay.classList.add('hidden');
        }
    });
</script>

</body>
</html>
