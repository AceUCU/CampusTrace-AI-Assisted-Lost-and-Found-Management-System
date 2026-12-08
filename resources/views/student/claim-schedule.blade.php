<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>Schedule Pickup | FindIT</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#001B44',
                        blue: '#003B7A',
                        gold: '#F5B400',
                        surface: '#F5F7FB'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif']
                    },
                    boxShadow: {
                        soft: '0 4px 24px rgba(15, 23, 42, 0.05)'
                    }
                }
            }
        }
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        input[type="datetime-local"] {
            color-scheme: light;
            width: 100%;
            min-width: 0;
        }

        input[type="datetime-local"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: .7;
        }

        .form-input:focus {
            border-color: #003B7A;
            box-shadow: 0 0 0 3px rgba(0, 59, 122, .10);
        }

        .form-input.input-error {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, .10) !important;
        }

        .form-input.input-success {
            border-color: #16a34a;
        }

        @media (max-width: 767px) {
            input[type="datetime-local"] {
                font-size: 14px;
            }
        }
    </style>
</head>

<body class="bg-surface min-h-screen text-slate-800">

@php
    /*
    |--------------------------------------------------------------------------
    | RESCHEDULING DETECTION
    |--------------------------------------------------------------------------
    */

    $existingClaim = $claim ?? $verification->claim ?? null;

    $claimStatus = strtolower(trim(
        (string) ($existingClaim?->claim_status ?? '')
    ));

    $claimSchedule = $existingClaim?->schedule
        ? \Carbon\Carbon::parse($existingClaim->schedule)
        : null;

    $isRescheduling = $existingClaim && (
        $claimStatus === 'missed' ||
        (
            $claimStatus === 'scheduled' &&
            $claimSchedule &&
            $claimSchedule->isPast()
        )
    );

    /*
    |--------------------------------------------------------------------------
    | DEFAULT DATE AND TIME
    |--------------------------------------------------------------------------
    | Do not prefill an expired appointment.
    | Keep a future appointment as the default only when appropriate.
    */

    $defaultSchedule = $isRescheduling
        ? ''
        : (
            $claimSchedule && $claimSchedule->isFuture()
                ? $claimSchedule->format('Y-m-d\TH:i')
                : ''
        );
@endphp

<div class="min-h-screen flex flex-col">

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0 w-full">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">

            <div class="px-4 sm:px-6 lg:px-9 py-3.5 sm:py-4 flex items-center justify-between gap-3">

                <div class="min-w-0">

                    <div class="hidden sm:flex items-center gap-2 text-xs text-slate-400 mb-1">
                        <span>Student Portal</span>
                        <span>/</span>
                        <span class="text-blue font-semibold">Schedule Pickup</span>
                    </div>

                    <p class="sm:hidden text-[10px] text-slate-400 font-semibold mb-0.5">
                        STUDENT PORTAL
                    </p>

                    <h2 class="text-base sm:text-lg md:text-xl font-extrabold text-navy truncate">
                        Pickup Appointment
                    </h2>

                </div>

                <a href="{{ route('student.notifications') }}"
                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-blue hover:text-navy transition flex-shrink-0">

                    <span class="text-lg">←</span>
                    <span class="hidden sm:inline">Back to Notifications</span>
                    <span class="sm:hidden">Back</span>

                </a>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-9 py-6 sm:py-8 md:py-10">

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-xl sm:rounded-2xl border border-green-200 bg-green-50 p-4 text-green-800">

                    <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        ✓
                    </div>

                    <div class="min-w-0">
                        <p class="font-bold text-sm">Success!</p>
                        <p class="text-sm mt-1 break-words">{{ session('success') }}</p>
                    </div>

                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if(session('error'))
                <div class="mb-5 flex items-start gap-3 rounded-xl sm:rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">

                    <div class="w-9 h-9 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        !
                    </div>

                    <div class="min-w-0">
                        <p class="font-bold text-sm">Something went wrong</p>
                        <p class="text-sm mt-1 break-words">{{ session('error') }}</p>
                    </div>

                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="mb-5 rounded-xl sm:rounded-2xl border border-red-200 bg-red-50 p-4 sm:p-5">

                    <div class="flex items-center gap-2 text-red-800 font-bold text-sm mb-2">
                        <span>⚠</span>
                        Please check your information
                    </div>

                    <ul class="list-disc list-inside text-xs sm:text-sm text-red-700 space-y-1 break-words">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- INTRODUCTION -->
            <section class="mb-6 sm:mb-8">

                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 mb-3 sm:mb-4">

                    <span class="inline-flex w-fit items-center gap-2 bg-green-50 border border-green-200 text-green-700 px-3 py-1.5 rounded-full text-[10px] sm:text-[11px] font-extrabold tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                        VERIFICATION APPROVED
                    </span>

                    <span class="text-[11px] sm:text-xs text-slate-400 font-medium">
                        Your item is ready for pickup scheduling
                    </span>

                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-navy leading-tight">
                    {{ $isRescheduling ? 'Reschedule Your Pickup' : 'Arrange Your Pickup' }}
                </h1>

                <p class="text-sm sm:text-base text-slate-500 mt-2 max-w-2xl leading-relaxed">
                    @if($isRescheduling)
                        Your previous pickup appointment has been missed or has expired. Please choose a new date and time to collect your item.
                    @else
                        Your ownership verification has been approved. Choose your preferred date and time to collect your item from the designated campus meeting point.
                    @endif
                </p>

            </section>

            <!-- PROCESS INDICATOR -->
            <section class="bg-white border border-slate-200 rounded-xl sm:rounded-2xl shadow-soft p-4 sm:p-5 md:p-6 mb-6 sm:mb-7">

                <!-- DESKTOP / TABLET PROGRESS -->
                <div class="hidden sm:flex items-center justify-between gap-2">

                    <div class="flex items-center gap-2 sm:gap-3">

                        <div class="w-9 h-9 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-extrabold text-sm flex-shrink-0">
                            ✓
                        </div>

                        <div>
                            <p class="text-xs font-bold text-green-700">Step 1</p>
                            <p class="text-xs md:text-sm font-semibold text-slate-700">Verification</p>
                        </div>

                    </div>

                    <div class="flex-1 h-0.5 bg-blue-200 mx-2"></div>

                    <div class="flex items-center gap-2 sm:gap-3">

                        <div class="w-9 h-9 rounded-full bg-blue text-white flex items-center justify-center font-extrabold text-sm shadow-md flex-shrink-0">
                            2
                        </div>

                        <div>
                            <p class="text-xs font-bold text-blue">Step 2</p>
                            <p class="text-xs md:text-sm font-semibold text-navy">Schedule Pickup</p>
                        </div>

                    </div>

                    <div class="flex-1 h-0.5 bg-slate-200 mx-2"></div>

                    <div class="flex items-center gap-2 sm:gap-3">

                        <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-extrabold text-sm flex-shrink-0">
                            3
                        </div>

                        <div>
                            <p class="text-xs font-bold text-slate-400">Step 3</p>
                            <p class="text-xs md:text-sm font-semibold text-slate-400">Collection</p>
                        </div>

                    </div>

                </div>

                <!-- MOBILE PROGRESS -->
                <div class="sm:hidden">

                    <div class="flex items-center justify-between mb-3">

                        <div>
                            <p class="text-xs font-extrabold text-blue">
                                STEP 2 OF 3
                            </p>

                            <p class="text-sm font-bold text-navy mt-1">
                                Schedule Pickup
                            </p>
                        </div>

                        <span class="text-xs font-bold text-blue">
                            67%
                        </span>

                    </div>

                    <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full w-2/3 bg-blue rounded-full"></div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 mt-3">

                        <div class="text-center">
                            <p class="text-[9px] font-bold text-green-600">✓ Completed</p>
                            <p class="text-[10px] text-slate-500 font-semibold">Verification</p>
                        </div>

                        <div class="text-center">
                            <p class="text-[9px] font-bold text-blue">● Current</p>
                            <p class="text-[10px] text-navy font-bold">Scheduling</p>
                        </div>

                        <div class="text-center">
                            <p class="text-[9px] font-bold text-slate-400">○ Pending</p>
                            <p class="text-[10px] text-slate-400 font-semibold">Collection</p>
                        </div>

                    </div>

                </div>

            </section>

            <!-- VERIFIED ITEM CARD -->
            <section class="bg-white border border-slate-200 rounded-xl sm:rounded-2xl shadow-soft overflow-hidden mb-6 sm:mb-7">

                <div class="px-4 sm:px-5 md:px-7 py-4 sm:py-5 border-b border-slate-100 flex items-center justify-between gap-3">

                    <div class="min-w-0">
                        <h3 class="font-extrabold text-navy text-sm sm:text-base">
                            Verified Item Information
                        </h3>

                        <p class="text-[11px] sm:text-xs text-slate-400 mt-1">
                            Details of the item you are claiming
                        </p>
                    </div>

                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-50 text-blue flex items-center justify-center text-lg sm:text-xl flex-shrink-0">
                        ▣
                    </div>

                </div>

                <div class="p-4 sm:p-5 md:p-7">

                    <div class="flex flex-col sm:flex-row gap-5 sm:gap-6">

                        <!-- ITEM IMAGE -->
                        <div class="w-full sm:w-36 md:w-44 h-44 sm:h-36 md:h-44 flex-shrink-0 rounded-xl sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">

                            @if($verification->foundItem && $verification->foundItem->image_url)

                                <img
                                    src="{{ $verification->foundItem->image_url }}"
                                    alt="{{ $verification->item_name }}"
                                    class="w-full h-full object-cover"
                                    onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                                >

                                <div class="hidden w-full h-full items-center justify-center flex-col text-slate-400">
                                    <span class="text-5xl">🎒</span>
                                    <span class="text-xs mt-2">Image unavailable</span>
                                </div>

                            @else

                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <span class="text-5xl">🎒</span>
                                    <span class="text-xs mt-2">No image available</span>
                                </div>

                            @endif

                        </div>

                        <!-- ITEM DETAILS -->
                        <div class="flex-1 min-w-0">

                            <p class="text-[10px] font-extrabold tracking-[1.5px] text-slate-400 uppercase mb-2">
                                Item Name
                            </p>

                            <h3 class="text-lg sm:text-xl md:text-2xl font-extrabold text-navy mb-5 break-words">
                                {{ $verification->item_name }}
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 sm:gap-x-7 gap-y-5">

                                <div class="min-w-0">
                                    <p class="text-[11px] sm:text-xs text-slate-400 font-medium mb-1">Brand</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-700 break-words">
                                        {{ $verification->brand ?: 'Not specified' }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-[11px] sm:text-xs text-slate-400 font-medium mb-1">Lost Location</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-700 break-words">
                                        {{ $verification->lost_location ?: 'Not specified' }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-[11px] sm:text-xs text-slate-400 font-medium mb-1">Date Lost</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-700 break-words">
                                        {{ $verification->date_lost ? \Carbon\Carbon::parse($verification->date_lost)->format('F d, Y') : 'Not specified' }}
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>

            <!-- PICKUP FORM -->
            <section class="bg-white border border-slate-200 rounded-xl sm:rounded-2xl shadow-soft overflow-hidden">

                <!-- FORM HEADER -->
                <div class="px-4 sm:px-5 md:px-7 py-4 sm:py-5 border-b border-slate-100">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-blue-50 text-blue flex items-center justify-center text-xl flex-shrink-0">
                            ◷
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-extrabold text-navy text-sm sm:text-base">
                                Pickup Appointment
                            </h3>

                            <p class="text-[11px] sm:text-xs text-slate-400 mt-1">
                                Complete the details below to reserve your pickup time.
                            </p>
                        </div>

                    </div>

                </div>

                <form
                    action="{{ route('student.claim-schedule.store') }}"
                    method="POST"
                    class="p-4 sm:p-5 md:p-7"
                    id="pickupScheduleForm"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="verification_id"
                        value="{{ $verification->id }}"
                    >

                    <!-- MEETING LOCATION -->
                    <div class="mb-7 sm:mb-8">

                        <label class="block text-xs sm:text-sm font-extrabold text-slate-700 mb-3">
                            Pickup Meeting Point
                        </label>

                        <div class="rounded-xl sm:rounded-2xl border border-blue-100 bg-blue-50/70 p-4 sm:p-5">

                            <div class="flex items-start gap-3 sm:gap-4">

                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white border border-blue-100 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                                    📍
                                </div>

                                <div class="flex-1 min-w-0">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <h4 class="font-extrabold text-navy text-sm sm:text-base">
                                            Campus Security Office
                                        </h4>

                                        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wide bg-green-100 text-green-700 px-2.5 py-1 rounded-full">
                                            Designated Location
                                        </span>

                                    </div>

                                    <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                        Entrance Hall, University Campus
                                    </p>

                                    <p class="text-[11px] sm:text-xs text-slate-500 mt-3 leading-relaxed">
                                        Please proceed to the Campus Security Office at your scheduled appointment time for item verification and collection.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- DATE AND TIME -->
                    <div class="mb-7 sm:mb-8">

                        <div class="mb-3">

                            <label
                                for="schedule"
                                class="block text-xs sm:text-sm font-extrabold text-slate-700"
                            >
                                Preferred Pickup Date and Time
                                <span class="text-red-500">*</span>
                            </label>

                            <p class="text-[11px] sm:text-xs text-slate-400 mt-1">
                                Select a date and available time within campus operating hours.
                            </p>

                        </div>

                        <input
                            type="datetime-local"
                            id="schedule"
                            name="schedule"
                            step="60"
                            value="{{ old('schedule', $defaultSchedule) }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                            required
                            aria-describedby="scheduleTimeError scheduleHelp"
                            class="form-input block w-full min-w-0 rounded-xl border border-slate-300 bg-white px-3 sm:px-4 py-3.5 sm:py-4 text-sm font-semibold text-slate-700 outline-none transition"
                        >

                        @error('schedule')
                            <p class="text-red-600 text-xs font-semibold mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                        <p id="scheduleHelp" class="text-[11px] sm:text-xs text-slate-400 mt-2 leading-relaxed">
                            <span class="text-blue font-bold">Tip:</span>
                            Choose a future appointment. You can change your schedule if necessary.
                        </p>

                        <!-- OPERATING HOURS -->
                        <div class="mt-4 sm:mt-5 rounded-xl sm:rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">

                            <div class="flex items-start gap-3">

                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white text-amber-600 flex items-center justify-center text-lg sm:text-xl flex-shrink-0">
                                    🕒
                                </div>

                                <div class="flex-1 min-w-0">

                                    <h4 class="text-xs sm:text-sm font-extrabold text-amber-950">
                                        Campus Operating Hours
                                    </h4>

                                    <div class="flex flex-wrap items-center gap-2 mt-2">

                                        <span class="bg-white border border-amber-200 rounded-lg px-3 py-2 text-xs sm:text-sm font-extrabold text-amber-900">
                                            6:00 AM
                                        </span>

                                        <span class="text-amber-600 text-xs sm:text-sm font-bold">
                                            to
                                        </span>

                                        <span class="bg-white border border-amber-200 rounded-lg px-3 py-2 text-xs sm:text-sm font-extrabold text-amber-900">
                                            8:00 PM
                                        </span>

                                    </div>

                                    <p class="text-[11px] sm:text-xs text-amber-800 mt-3 leading-relaxed">
                                        Pickup appointments must be scheduled between 6:00 AM and 7:59 PM. Appointments at 8:00 PM or later are not accepted.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- VALIDATION MESSAGE -->
                        <div
                            id="scheduleTimeError"
                            class="hidden mt-4 rounded-xl border border-red-200 bg-red-50 p-4"
                            role="alert"
                            aria-live="polite"
                        >

                            <div class="flex items-start gap-3">

                                <span class="text-red-600 text-lg flex-shrink-0">⚠</span>

                                <div class="min-w-0">

                                    <p class="text-sm font-extrabold text-red-700">
                                        Invalid Pickup Time
                                    </p>

                                    <p
                                        id="scheduleTimeErrorText"
                                        class="text-xs sm:text-sm text-red-600 mt-1 leading-relaxed"
                                    >
                                        Please select a time between 6:00 AM and 8:00 PM.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- REMINDER -->
                    <div class="rounded-xl sm:rounded-2xl bg-slate-50 border border-slate-200 p-4 sm:p-5 mb-7 sm:mb-8">

                        <div class="flex items-start gap-3">

                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-lg flex-shrink-0">
                                📌
                            </div>

                            <div class="min-w-0">

                                <h4 class="text-xs sm:text-sm font-extrabold text-navy">
                                    Important Pickup Reminder
                                </h4>

                                <ul class="mt-2 space-y-2 text-[11px] sm:text-xs text-slate-600 leading-relaxed">

                                    <li class="flex items-start gap-2">
                                        <span class="text-blue font-bold">✓</span>
                                        <span>Arrive at the Campus Security Office at your selected appointment time.</span>
                                    </li>

                                    <li class="flex items-start gap-2">
                                        <span class="text-blue font-bold">✓</span>
                                        <span>Bring your valid student ID for identification.</span>
                                    </li>

                                    <li class="flex items-start gap-2">
                                        <span class="text-blue font-bold">✓</span>
                                        <span>Present your pickup confirmation when collecting the item.</span>
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                    <!-- FORM BUTTONS -->
                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 border-t border-slate-100 pt-5 sm:pt-6">

                        <a
                            href="{{ route('student.notifications') }}"
                            class="w-full sm:w-auto text-center px-6 py-3.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-bold hover:bg-slate-50 transition"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            id="submitScheduleButton"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 sm:px-7 py-3.5 rounded-xl bg-navy text-white text-sm font-extrabold hover:bg-blue transition shadow-lg shadow-blue-900/10"
                        >

                            <span>
                                {{ $isRescheduling ? 'Reschedule Pickup' : 'Confirm Pickup Schedule' }}
                            </span>

                            <span>→</span>

                        </button>

                    </div>

                </form>

            </section>

            <!-- FOOTER -->
            <footer class="py-7 sm:py-8 text-center">

                <p class="text-[11px] sm:text-xs text-slate-400 font-medium">
                    CampusTrace · FindIT Student Portal
                </p>

                <p class="text-[10px] text-slate-300 mt-1">
                    Helping reunite students with their belongings.
                </p>

            </footer>

        </div>

    </main>

</div>

<!-- PICKUP DATE AND TIME VALIDATION -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const scheduleInput = document.getElementById('schedule');
    const scheduleForm = document.getElementById('pickupScheduleForm');
    const errorMessage = document.getElementById('scheduleTimeError');
    const errorText = document.getElementById('scheduleTimeErrorText');
    const submitButton = document.getElementById('submitScheduleButton');

    if (!scheduleInput || !scheduleForm || !errorMessage || !errorText || !submitButton) {
        return;
    }

    let isSubmitting = false;

    function showError(message) {

        errorText.textContent = message;

        errorMessage.classList.remove('hidden');

        scheduleInput.classList.add('input-error');
        scheduleInput.classList.remove('input-success');

        scheduleInput.setAttribute('aria-invalid', 'true');
    }

    function hideError() {

        errorMessage.classList.add('hidden');

        scheduleInput.classList.remove('input-error');

        scheduleInput.removeAttribute('aria-invalid');
    }

    function validatePickupTime() {

        const value = scheduleInput.value;

        if (!value) {
            showError('Please select your preferred pickup date and time.');
            return false;
        }

        const selectedDate = new Date(value);

        if (isNaN(selectedDate.getTime())) {
            showError('Please select a valid date and time.');
            return false;
        }

        const hours = selectedDate.getHours();

        // Allowed: 6:00 AM through 7:59 PM.
        // Not allowed: before 6:00 AM or 8:00 PM onwards.
        if (hours < 6 || hours >= 20) {

            showError(
                'Pickup appointments are only available from 6:00 AM to 7:59 PM. Your selected time is outside campus operating hours.'
            );

            return false;
        }

        // Prevent past appointments.
        if (selectedDate <= new Date()) {

            showError(
                'Your selected appointment must be in the future. Please choose another date or time.'
            );

            return false;
        }

        hideError();

        scheduleInput.classList.add('input-success');

        return true;
    }

    // Validate immediately when the user selects a date/time.
    scheduleInput.addEventListener('change', function () {
        validatePickupTime();
    });

    // Validate while the user edits the input.
    scheduleInput.addEventListener('input', function () {

        if (scheduleInput.value) {
            validatePickupTime();
        } else {
            hideError();
        }

    });

    // Validate again before submitting.
    scheduleForm.addEventListener('submit', function (event) {

        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        if (!validatePickupTime()) {

            event.preventDefault();

            scheduleInput.focus();

            scheduleInput.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        // Prevent duplicate submissions.
        isSubmitting = true;
        submitButton.disabled = true;

        submitButton.classList.add(
            'opacity-70',
            'cursor-not-allowed'
        );

        submitButton.querySelector('span:first-child').textContent = 'Processing...';

    });

});
</script>

</body>
</html>
