<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>My Reports | FindIT Student Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            background: #f5f7fb;
        }

        #mobileSidebar {
            transition: transform .3s ease;
        }

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .stage-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stage-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15,23,42,.06);
        }

        .report-item {
            transition: background .2s ease;
        }

        .report-item:hover {
            background: #f8fafc;
        }

        .report-table {
            min-width: 900px;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 antialiased">

@php
    /*
    |--------------------------------------------------------------------------
    | COMBINE LOST AND FOUND REPORTS
    |--------------------------------------------------------------------------
    */

    $allReports = collect();

    foreach ($lostReports as $report) {
        $report->setAttribute('report_type', 'Lost Item');
        $allReports->push($report);
    }

    foreach ($foundReports as $report) {
        $report->setAttribute('report_type', 'Found Item');
        $allReports->push($report);
    }

    $allReports = $allReports
        ->sortByDesc('created_at')
        ->values();


    /*
    |--------------------------------------------------------------------------
    | FOUR DISPLAY STAGES
    |--------------------------------------------------------------------------
    */

    $stages = [
        1 => [
            'name' => 'Pending',
            'description' => 'Your report has been submitted and is waiting for a possible match.',
            'icon' => 'clock',
            'background' => 'bg-amber-50',
            'text' => 'text-amber-700',
            'border' => 'border-amber-200',
            'dot' => 'bg-amber-500',
        ],

        2 => [
            'name' => 'Verification',
            'description' => 'A possible match has been identified or ownership verification is being reviewed.',
            'icon' => 'shield',
            'background' => 'bg-violet-50',
            'text' => 'text-violet-700',
            'border' => 'border-violet-200',
            'dot' => 'bg-violet-500',
        ],

        3 => [
            'name' => 'Claim Schedule',
            'description' => 'Your verification has been approved. You can schedule or reschedule your pickup.',
            'icon' => 'calendar',
            'background' => 'bg-indigo-50',
            'text' => 'text-indigo-700',
            'border' => 'border-indigo-200',
            'dot' => 'bg-indigo-500',
        ],

        4 => [
            'name' => 'Completed',
            'description' => 'The item has been successfully received or returned.',
            'icon' => 'check',
            'background' => 'bg-emerald-50',
            'text' => 'text-emerald-700',
            'border' => 'border-emerald-200',
            'dot' => 'bg-emerald-500',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | CONVERT FIVE DATABASE STEPS TO FOUR DISPLAY STAGES
    |--------------------------------------------------------------------------
    */

    $getDisplayStep = function ($report) {
        $originalStep = (int) ($report->progress_step ?? 1);

        return match (true) {
            $originalStep <= 1 => 1,
            $originalStep <= 3 => 2,
            $originalStep === 4 => 3,
            default => 4,
        };
    };


    /*
    |--------------------------------------------------------------------------
    | REPORT STATISTICS
    |--------------------------------------------------------------------------
    */

    $totalReports = $allReports->count();

    $completedReports = $allReports->filter(function ($report) use ($getDisplayStep) {
        return $getDisplayStep($report) === 4;
    })->count();

    $activeReports = $totalReports - $completedReports;

    $overallCompletion = $totalReports > 0
        ? (int) ($overallCompletion ?? 0)
        : 0;


    /*
    |--------------------------------------------------------------------------
    | SHARED CLAIM STATUS AND SCHEDULING LOGIC
    |--------------------------------------------------------------------------
    |
    | Used by both desktop and mobile layouts.
    |
    */

    $getClaimInformation = function ($report) {

        $verification = $report->latest_verification ?? null;
        $claim = $report->latest_claim ?? null;

        $verificationStatus = strtolower(trim(
            (string) ($verification?->status ?? '')
        ));

        $claimStatus = strtolower(trim(
            (string) ($claim?->claim_status ?? '')
        ));

        $claimSchedule = $claim?->schedule
            ? \Carbon\Carbon::parse($claim->schedule)
            : null;

        $completedStatuses = [
            'completed',
            'complete',
            'received',
            'returned',
            'claimed',
        ];

        $isCompleted = in_array(
            $claimStatus,
            $completedStatuses,
            true
        );

        $isMissed = $claimStatus === 'missed'
            || (
                $claimStatus === 'scheduled'
                && $claimSchedule
                && $claimSchedule->isPast()
            );

        $isApproved = $verificationStatus === 'approved';

        // First-time scheduling is allowed when there is no claim.
        $canSchedulePickup = $isApproved && !$claim;

        // Rescheduling is allowed only for missed appointments.
        $canReschedule = $isApproved
            && $claim
            && $isMissed
            && !$isCompleted;

        $canSchedule = $canSchedulePickup || $canReschedule;

        // Display Missed without modifying the database.
        $displayClaimStatus = $isMissed
            ? 'Missed'
            : ($claim ? ucfirst($claimStatus ?: 'Scheduled') : null);

        return [
            'verification' => $verification,
            'claim' => $claim,
            'is_approved' => $isApproved,
            'is_completed' => $isCompleted,
            'is_missed' => $isMissed,
            'can_schedule' => $canSchedule,
            'can_reschedule' => $canReschedule,
            'display_status' => $displayClaimStatus,
        ];
    };

@endphp


<div class="min-h-screen flex">

    {{-- DESKTOP SIDEBAR --}}
    <aside class="hidden md:flex md:w-64 lg:w-72 bg-[#001B44] text-slate-300 p-5 lg:p-6 flex-col justify-between shrink-0 min-h-screen">

        <div>

            <div class="flex items-center gap-3 px-2 mb-10">

                <div class="w-11 h-11 shrink-0 bg-white/10 rounded-xl p-1.5">
                    <img
                        src="{{ asset('images/campustrace-logo.png') }}"
                        alt="CampusTrace Logo"
                        class="w-full h-full object-contain"
                    >
                </div>

                <div>
                    <h1 class="text-xl font-extrabold text-white tracking-tight">
                        FindIT
                    </h1>

                    <p class="text-[10px] text-blue-300 font-bold tracking-[.18em] uppercase">
                        Student Portal
                    </p>
                </div>

            </div>

            <div class="mb-3 px-4 text-[10px] font-bold uppercase tracking-[.18em] text-blue-300/60">
                Main Menu
            </div>

            <nav class="space-y-2 font-semibold text-sm">

                <a href="{{ route('student.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>

                    Dashboard
                </a>

                <a href="{{ route('student.browse-items') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path d="m16 16 4.5 4.5" stroke-linecap="round"/>
                    </svg>

                    Browse Items
                </a>

                <a href="{{ route('student.my-reports') }}"
                   aria-current="page"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-950/20">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke-linejoin="round"/>
                        <path d="M14 3.5V8h4M9 12h6M9 16h6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    My Reports

                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-white"></span>
                </a>

            </nav>

            <div class="mt-10 rounded-2xl bg-white/5 border border-white/10 p-4">

                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <p class="text-xs font-bold text-white">CampusTrace</p>
                </div>

                <p class="text-[11px] leading-relaxed text-slate-400">
                    Helping students report, find, and recover lost belongings on campus.
                </p>

            </div>

        </div>

        <div class="pt-5 border-t border-white/10">
            <div class="px-3 py-2 text-[11px] text-slate-400 flex items-center justify-between">
                <span>CampusTrace</span>
                <span class="font-semibold text-blue-300">Version 1.0</span>
            </div>
        </div>

    </aside>


    {{-- MOBILE SIDEBAR OVERLAY --}}
    <div
        id="mobileSidebarOverlay"
        class="hidden fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 md:hidden"
        aria-hidden="true">
    </div>


    {{-- MOBILE SIDEBAR --}}
    <aside
        id="mobileSidebar"
        class="fixed top-0 left-0 bottom-0 z-50 w-72 max-w-[85vw] bg-[#001B44] text-slate-300 p-5 flex flex-col justify-between transform -translate-x-full md:hidden overflow-y-auto">

        <div>

            <div class="flex items-center justify-between px-2 mb-10">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 bg-white/10 rounded-xl p-1.5">
                        <img
                            src="{{ asset('images/campustrace-logo.png') }}"
                            alt="CampusTrace Logo"
                            class="w-full h-full object-contain"
                        >
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold text-white">FindIT</h1>

                        <p class="text-[10px] text-blue-300 font-bold tracking-widest uppercase">
                            Student Portal
                        </p>
                    </div>

                </div>

                <button
                    type="button"
                    id="closeMobileSidebar"
                    class="text-slate-400 hover:text-white text-2xl px-2 transition"
                    aria-label="Close navigation">
                    &times;
                </button>

            </div>

            <div class="mb-3 px-4 text-[10px] font-bold uppercase tracking-[.18em] text-blue-300/60">
                Main Menu
            </div>

            <nav class="space-y-2 font-semibold text-sm">

                <a href="{{ route('student.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>

                    Dashboard
                </a>

                <a href="{{ route('student.browse-items') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path d="m16 16 4.5 4.5" stroke-linecap="round"/>
                    </svg>

                    Browse Items
                </a>

                <a href="{{ route('student.my-reports') }}"
                   aria-current="page"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl bg-blue-600 text-white">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke-linejoin="round"/>
                        <path d="M14 3.5V8h4M9 12h6M9 16h6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    My Reports

                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-white"></span>
                </a>

            </nav>

            <div class="mt-10 rounded-2xl bg-white/5 border border-white/10 p-4">

                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <p class="text-xs font-bold text-white">CampusTrace</p>
                </div>

                <p class="text-[11px] leading-relaxed text-slate-400">
                    Helping students report, find, and recover lost belongings on campus.
                </p>

            </div>

        </div>

        <div class="pt-5 border-t border-white/10">
            <div class="px-3 py-2 text-[11px] text-slate-400 flex items-center justify-between">
                <span>CampusTrace</span>
                <span class="font-semibold text-blue-300">Version 1.0</span>
            </div>
        </div>

    </aside>


    {{-- MAIN CONTENT --}}
    <main class="flex-1 min-w-0 min-h-screen">

        <div class="max-w-[1600px] mx-auto p-4 sm:p-6 lg:p-9">


            {{-- HEADER --}}
            <header class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

                <div class="flex items-start gap-3 min-w-0">

                    <button
                        type="button"
                        id="openMobileSidebar"
                        class="md:hidden shrink-0 flex items-center justify-center w-10 h-10 bg-white border border-slate-200 rounded-xl text-slate-700 shadow-sm hover:bg-slate-50 transition"
                        aria-label="Open navigation"
                        aria-controls="mobileSidebar"
                        aria-expanded="false">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>

                    </button>

                    <div class="min-w-0">

                        <p class="text-[10px] sm:text-xs uppercase font-extrabold tracking-[.18em] text-blue-600 mb-1">
                            Student Portal
                        </p>

                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight break-words">
                            My Reports
                        </h2>

                        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                            Track the progress of your lost and found reports, from submission until completion.
                        </p>

                    </div>

                </div>

                <div class="hidden sm:flex items-center gap-3 bg-white border border-slate-200 rounded-xl px-4 py-3 shadow-sm shrink-0">

                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">

                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke-linejoin="round"/>
                            <path d="M14 3.5V8h4M9 12h6M9 16h6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>

                    </div>

                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                            Report Tracking
                        </p>

                        <p class="text-xs font-extrabold text-slate-700">
                            Your report progress
                        </p>
                    </div>

                </div>

            </header>


            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 sm:px-5 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">

                    <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold">Success</p>
                        <p class="text-xs mt-0.5 leading-relaxed">
                            {{ session('success') }}
                        </p>
                    </div>

                </div>
            @endif


            {{-- ERROR MESSAGE --}}
            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 sm:px-5 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">

                    <div class="w-9 h-9 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M12 8v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0-1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold">Notice</p>
                        <p class="text-xs mt-0.5 leading-relaxed">
                            {{ session('error') }}
                        </p>
                    </div>

                </div>
            @endif


            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl mb-6">

                    <p class="text-sm font-bold mb-2">
                        Please check the following:
                    </p>

                    <ul class="list-disc pl-5 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            {{-- REPORT TRACKING INTRODUCTION --}}
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 mb-7">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">
                            Report Progress Tracker
                        </h3>

                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Follow each report through the four stages of the CampusTrace recovery process.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">

                        <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-blue-500">
                                Total Reports
                            </p>

                            <p class="text-2xl font-extrabold text-blue-700 tabular-nums">
                                {{ $totalReports }}
                            </p>
                        </div>

                        <div class="bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                                Completed
                            </p>

                            <p class="text-2xl font-extrabold text-emerald-700 tabular-nums">
                                {{ $completedReports }}
                            </p>
                        </div>

                    </div>

                </div>


                {{-- OVERALL COMPLETION --}}
                @if ($totalReports > 0)

                    <div class="mt-5">

                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-bold text-slate-600">
                                Overall completion
                            </p>

                            <p class="text-xs font-extrabold text-blue-700">
                                {{ $overallCompletion }}%
                            </p>
                        </div>

                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div
                                class="h-full bg-emerald-500 rounded-full transition-all duration-500"
                                style="width: {{ $overallCompletion }}%">
                            </div>
                        </div>

                        <p class="text-[10px] text-slate-400 mt-2">
                            Average progress across all your lost and found reports.
                        </p>

                    </div>

                @else

                    <p class="text-xs text-slate-400 mt-5">
                        Submit a report to start tracking your overall progress.
                    </p>

                @endif

            </section>


            {{-- FOUR REPORT PROGRESS STAGES --}}
            <section class="space-y-6">

                @foreach ($stages as $step => $stage)

                    @php
                        $stageReports = $allReports->filter(function ($report) use ($getDisplayStep, $step) {
                            return $getDisplayStep($report) === $step;
                        });

                        $stageCount = $stageReports->count();
                    @endphp

                    <div class="stage-card bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">


                        {{-- STAGE HEADER --}}
                        <div class="p-5 sm:p-6 border-b border-slate-100">

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                                <div class="flex items-center gap-3 min-w-0">

                                    <div class="w-12 h-12 shrink-0 rounded-2xl {{ $stage['background'] }} flex items-center justify-center">

                                        @if ($stage['icon'] === 'clock')

                                            <svg class="w-6 h-6 {{ $stage['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                        @elseif ($stage['icon'] === 'shield')

                                            <svg class="w-6 h-6 {{ $stage['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" stroke-linejoin="round"/>
                                                <path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                        @elseif ($stage['icon'] === 'calendar')

                                            <svg class="w-6 h-6 {{ $stage['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                <path d="M16 3v4M8 3v4M3 10h18" stroke-linecap="round"/>
                                                <path d="m9 15 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                        @else

                                            <svg class="w-6 h-6 {{ $stage['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                        @endif

                                    </div>

                                    <div class="min-w-0">

                                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">
                                            {{ $stage['name'] }}
                                        </h3>

                                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                            {{ $stage['description'] }}
                                        </p>

                                    </div>

                                </div>

                                <span class="inline-flex items-center gap-2 {{ $stage['background'] }} {{ $stage['text'] }} border {{ $stage['border'] }} text-xs font-bold px-3 py-2 rounded-full w-fit shrink-0">

                                    <span class="w-1.5 h-1.5 rounded-full {{ $stage['dot'] }}"></span>

                                    {{ $stageCount }}
                                    {{ $stageCount === 1 ? 'Report' : 'Reports' }}

                                </span>

                            </div>

                        </div>


                        {{-- REPORTS UNDER THIS STAGE --}}
                        <div class="p-4 sm:p-6">

                            @if ($stageReports->isNotEmpty())


                                {{-- DESKTOP TABLE VIEW --}}
                                <div class="hidden md:block border border-slate-200 rounded-xl overflow-hidden">

                                    <div class="overflow-x-auto">

                                        <table class="report-table w-full text-left">

                                            <thead class="bg-slate-50 border-b border-slate-200">

                                                <tr class="text-[10px] uppercase tracking-wider text-slate-500">

                                                    <th class="px-5 py-4 font-extrabold">Item Details</th>
                                                    <th class="px-5 py-4 font-extrabold">Report Type</th>
                                                    <th class="px-5 py-4 font-extrabold">Category</th>
                                                    <th class="px-5 py-4 font-extrabold">Progress</th>
                                                    <th class="px-5 py-4 font-extrabold">Submitted</th>
                                                    <th class="px-5 py-4 font-extrabold">Status</th>

                                                </tr>

                                            </thead>

                                            <tbody class="divide-y divide-slate-100 bg-white">

                                                @foreach ($stageReports as $item)

                                                    @php
                                                        $currentStep = $getDisplayStep($item);

                                                        $claimInfo = $getClaimInformation($item);

                                                        $latestVerification = $claimInfo['verification'];
                                                        $latestClaim = $claimInfo['claim'];

                                                        $canSchedulePickup = $claimInfo['can_schedule'];
                                                        $canReschedule = $claimInfo['can_reschedule'];
                                                    @endphp

                                                    <tr class="hover:bg-slate-50 transition">


                                                        {{-- ITEM DETAILS --}}
                                                        <td class="px-5 py-4">

                                                            <div class="flex items-center gap-3 min-w-0">

                                                                <div class="w-12 h-12 shrink-0 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">

                                                                    @if ($item->image_url)

                                                                        <img
                                                                            src="{{ $item->image_url }}"
                                                                            alt="{{ $item->item_name }}"
                                                                            class="w-full h-full object-cover"
                                                                            loading="lazy"
                                                                            onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.classList.remove('hidden');"
                                                                        >

                                                                        <div class="hidden w-full h-full items-center justify-center">

                                                                            @if ($item->report_type === 'Lost Item')

                                                                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                                    <path d="M6 8h12l1 12H5L6 8Z" stroke-linejoin="round"/>
                                                                                    <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke-linecap="round"/>
                                                                                </svg>

                                                                            @else

                                                                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                                    <path d="M4 7h16v13H4z" stroke-linejoin="round"/>
                                                                                    <path d="m4 7 8 6 8-6M4 7l2-3h12l2 3" stroke-linejoin="round"/>
                                                                                </svg>

                                                                            @endif

                                                                        </div>

                                                                    @else

                                                                        @if ($item->report_type === 'Lost Item')

                                                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                                <path d="M6 8h12l1 12H5L6 8Z" stroke-linejoin="round"/>
                                                                                <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke-linecap="round"/>
                                                                            </svg>

                                                                        @else

                                                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                                <path d="M4 7h16v13H4z" stroke-linejoin="round"/>
                                                                                <path d="m4 7 8 6 8-6M4 7l2-3h12l2 3" stroke-linejoin="round"/>
                                                                            </svg>

                                                                        @endif

                                                                    @endif

                                                                </div>

                                                                <div class="min-w-0">

                                                                    <p class="text-sm font-extrabold text-slate-900 break-words">
                                                                        {{ $item->item_name }}
                                                                    </p>

                                                                    <p class="text-[10px] text-slate-400 mt-1">
                                                                        Report ID: #{{ $item->id }}
                                                                    </p>

                                                                </div>

                                                            </div>

                                                        </td>


                                                        {{-- REPORT TYPE --}}
                                                        <td class="px-5 py-4">

                                                            @if ($item->report_type === 'Lost Item')

                                                                <span class="inline-flex text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-100 px-2.5 py-1.5 rounded-full whitespace-nowrap">
                                                                    LOST ITEM
                                                                </span>

                                                            @else

                                                                <span class="inline-flex text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-1.5 rounded-full whitespace-nowrap">
                                                                    FOUND ITEM
                                                                </span>

                                                            @endif

                                                        </td>


                                                        {{-- CATEGORY --}}
                                                        <td class="px-5 py-4">

                                                            <span class="text-xs font-semibold text-slate-600">
                                                                {{ $item->category ?? 'Uncategorized' }}
                                                            </span>

                                                        </td>


                                                        {{-- PROGRESS --}}
                                                        <td class="px-5 py-4">

                                                            <div class="min-w-[130px]">

                                                                <div class="flex items-center justify-between mb-2">

                                                                    <span class="text-[10px] font-bold {{ $stage['text'] }}">
                                                                        Step {{ $currentStep }}/4
                                                                    </span>

                                                                    <span class="text-[10px] text-slate-400">
                                                                        {{ (int) (($currentStep / 4) * 100) }}%
                                                                    </span>

                                                                </div>

                                                                <div class="flex items-center gap-1">

                                                                    @foreach ($stages as $progressStep => $progressStage)

                                                                        <div class="h-1.5 flex-1 rounded-full {{ $progressStep <= $currentStep ? $stage['dot'] : 'bg-slate-100' }}"></div>

                                                                    @endforeach

                                                                </div>

                                                            </div>

                                                        </td>


                                                        {{-- SUBMITTED DATE --}}
                                                        <td class="px-5 py-4">

                                                            <span class="text-xs font-semibold text-slate-600 whitespace-nowrap">
                                                                {{ $item->created_at?->format('M d, Y') ?? 'Not available' }}
                                                            </span>

                                                        </td>


                                                        {{-- CURRENT STATUS --}}
                                                        <td class="px-5 py-4">

                                                            <div class="flex flex-col items-start gap-2">

                                                                <span class="inline-flex items-center gap-2 {{ $stage['background'] }} {{ $stage['text'] }} border {{ $stage['border'] }} px-3 py-1.5 rounded-full text-[10px] font-bold whitespace-nowrap">

                                                                    <span class="w-1.5 h-1.5 rounded-full {{ $stage['dot'] }}"></span>

                                                                    {{ $stage['name'] }}

                                                                </span>


                                                                {{-- MISSED STATUS --}}
                                                                @if ($claimInfo['is_missed'])

                                                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-full">

                                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>

                                                                        Pickup Missed

                                                                    </span>

                                                                @endif


                                                                {{-- SCHEDULE OR RESCHEDULE BUTTON --}}
                                                                @if ($canSchedulePickup)

                                                                    <a
                                                                        href="{{ route('student.claim-schedule.create', ['verification_id' => $latestVerification->id]) }}"
                                                                        class="inline-flex items-center gap-1.5 text-[10px] font-bold text-blue-700 hover:text-blue-900 whitespace-nowrap">

                                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                                            <path d="M16 3v4M8 3v4M3 10h18" stroke-linecap="round"/>
                                                                        </svg>

                                                                        {{ $canReschedule ? 'Reschedule Pickup' : 'Schedule Pickup' }}

                                                                    </a>

                                                                @elseif ($claimInfo['is_completed'])

                                                                    <span class="text-[10px] font-bold text-emerald-700">
                                                                        Claim completed
                                                                    </span>

                                                                @elseif ($latestClaim)

                                                                    <span class="text-[10px] text-indigo-700 font-semibold">
                                                                        Pickup scheduled
                                                                    </span>

                                                                @endif

                                                            </div>

                                                        </td>

                                                    </tr>


                                                    {{-- EXPANDABLE DETAILS ROW --}}
                                                    <tr class="bg-slate-50/70">

                                                        <td colspan="6" class="px-5 py-4">

                                                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">


                                                                {{-- VERIFICATION DETAILS --}}
                                                                @if ($latestVerification)

                                                                    <div class="p-3 bg-violet-50 border border-violet-100 rounded-xl">

                                                                        <p class="text-[10px] font-bold uppercase tracking-wider text-violet-600">
                                                                            Verification Status
                                                                        </p>

                                                                        <p class="text-xs font-bold text-violet-800 mt-1">
                                                                            {{ ucfirst($latestVerification->status ?? 'Pending') }}
                                                                        </p>

                                                                        @if (!is_null($latestVerification->match_confidence))

                                                                            <p class="text-[11px] text-violet-700 mt-1">
                                                                                AI Match Confidence:

                                                                                <strong>
                                                                                    {{ number_format((float) $latestVerification->match_confidence, 2) }}%
                                                                                </strong>
                                                                            </p>

                                                                        @endif

                                                                    </div>

                                                                @endif


                                                                {{-- CLAIM DETAILS --}}
                                                                @if ($latestClaim)

                                                                    <div class="p-3 {{ $claimInfo['is_missed'] ? 'bg-rose-50 border-rose-200' : 'bg-indigo-50 border-indigo-100' }} border rounded-xl">

                                                                        <p class="text-[10px] font-bold uppercase tracking-wider {{ $claimInfo['is_missed'] ? 'text-rose-600' : 'text-indigo-600' }}">
                                                                            Claim Schedule
                                                                        </p>

                                                                        <div class="mt-2 space-y-1">

                                                                            <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                                                <strong>Status:</strong>

                                                                                {{ $claimInfo['display_status'] }}

                                                                            </p>

                                                                            @if ($latestClaim->schedule)

                                                                                <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                                                    <strong>Schedule:</strong>

                                                                                    {{ \Carbon\Carbon::parse($latestClaim->schedule)->format('M d, Y - h:i A') }}

                                                                                </p>

                                                                            @endif

                                                                            @if ($latestClaim->meeting_point)

                                                                                <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                                                    <strong>Meeting Point:</strong>

                                                                                    {{ $latestClaim->meeting_point }}

                                                                                </p>

                                                                            @endif

                                                                            @if ($latestClaim->confirmation_code)

                                                                                <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                                                    <strong>Confirmation Code:</strong>

                                                                                    {{ $latestClaim->confirmation_code }}

                                                                                </p>

                                                                            @endif

                                                                            @if ($claimInfo['is_missed'])

                                                                                <p class="text-[11px] font-semibold text-rose-700 mt-2">
                                                                                    This appointment has expired. Please reschedule your pickup.
                                                                                </p>

                                                                            @endif

                                                                        </div>

                                                                    </div>

                                                                @endif

                                                            </div>

                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </div>


                                {{-- MOBILE CARD VIEW --}}
                                <div class="md:hidden space-y-3">

                                    @foreach ($stageReports as $item)

                                        @php
                                            $currentStep = $getDisplayStep($item);

                                            $claimInfo = $getClaimInformation($item);

                                            $latestVerification = $claimInfo['verification'];
                                            $latestClaim = $claimInfo['claim'];

                                            $canSchedulePickup = $claimInfo['can_schedule'];
                                            $canReschedule = $claimInfo['can_reschedule'];
                                        @endphp


                                        <article class="report-item border border-slate-200 rounded-xl p-4 sm:p-5">


                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">


                                                <div class="flex items-center gap-3 min-w-0">


                                                    {{-- ITEM IMAGE --}}
                                                    <div class="w-14 h-14 shrink-0 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">

                                                        @if ($item->image_url)

                                                            <img
                                                                src="{{ $item->image_url }}"
                                                                alt="{{ $item->item_name }}"
                                                                class="w-full h-full object-cover"
                                                                loading="lazy"
                                                                onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                            >

                                                            <div class="hidden w-full h-full items-center justify-center bg-slate-100">

                                                                @if ($item->report_type === 'Lost Item')

                                                                    <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                        <path d="M6 8h12l1 12H5L6 8Z" stroke-linejoin="round"/>
                                                                        <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke-linecap="round"/>
                                                                    </svg>

                                                                @else

                                                                    <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                        <path d="M4 7h16v13H4z" stroke-linejoin="round"/>
                                                                        <path d="m4 7 8 6 8-6M4 7l2-3h12l2 3" stroke-linejoin="round"/>
                                                                    </svg>

                                                                @endif

                                                            </div>

                                                        @else

                                                            @if ($item->report_type === 'Lost Item')

                                                                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                    <path d="M6 8h12l1 12H5L6 8Z" stroke-linejoin="round"/>
                                                                    <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke-linecap="round"/>
                                                                </svg>

                                                            @else

                                                                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                                                    <path d="M4 7h16v13H4z" stroke-linejoin="round"/>
                                                                    <path d="m4 7 8 6 8-6M4 7l2-3h12l2 3" stroke-linejoin="round"/>
                                                                </svg>

                                                            @endif

                                                        @endif

                                                    </div>


                                                    {{-- ITEM INFORMATION --}}
                                                    <div class="min-w-0">

                                                        <h4 class="font-extrabold text-sm sm:text-base text-slate-900 break-words">
                                                            {{ $item->item_name }}
                                                        </h4>

                                                        <p class="text-[11px] text-slate-400 mt-1">
                                                            Report ID: #{{ $item->id }}
                                                        </p>

                                                        <div class="flex flex-wrap items-center gap-2 mt-2">

                                                            @if ($item->report_type === 'Lost Item')

                                                                <span class="text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-100 px-2.5 py-1 rounded-full">
                                                                    LOST ITEM
                                                                </span>

                                                            @else

                                                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-1 rounded-full">
                                                                    FOUND ITEM
                                                                </span>

                                                            @endif

                                                            <span class="text-[10px] text-slate-400">
                                                                {{ $item->category ?? 'Uncategorized' }}
                                                            </span>

                                                        </div>

                                                    </div>

                                                </div>


                                                {{-- CURRENT STAGE --}}
                                                <div class="flex items-center gap-2 {{ $stage['background'] }} {{ $stage['text'] }} border {{ $stage['border'] }} px-3 py-2 rounded-xl w-fit shrink-0">

                                                    <span class="w-2 h-2 rounded-full {{ $stage['dot'] }}"></span>

                                                    <span class="text-xs font-bold">
                                                        {{ $stage['name'] }}
                                                    </span>

                                                </div>

                                            </div>


                                            {{-- MISSED APPOINTMENT NOTICE --}}
                                            @if ($claimInfo['is_missed'])

                                                <div class="mt-4 p-3 bg-rose-50 border border-rose-200 rounded-xl">

                                                    <p class="flex items-center gap-2 text-xs font-bold text-rose-800">

                                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path d="M12 8v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0-1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>

                                                        Your pickup appointment has been missed.

                                                    </p>

                                                    <p class="text-[11px] text-rose-700 mt-1">
                                                        Your previous appointment has expired. Please reschedule your pickup.
                                                    </p>

                                                </div>

                                            @endif


                                            {{-- PROGRESS INDICATOR --}}
                                            <div class="mt-5 pt-4 border-t border-slate-100">

                                                <div class="flex items-center justify-between mb-3">

                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                                        Recovery Progress
                                                    </p>

                                                    <p class="text-[10px] font-extrabold {{ $stage['text'] }}">
                                                        Step {{ $currentStep }} of 4
                                                    </p>

                                                </div>

                                                <div class="flex items-center gap-1.5">

                                                    @foreach ($stages as $progressStep => $progressStage)

                                                        <div class="h-2 flex-1 rounded-full {{ $progressStep <= $currentStep ? $stage['dot'] : 'bg-slate-100' }}"></div>

                                                    @endforeach

                                                </div>

                                                <div class="flex justify-between gap-1 mt-2">

                                                    <span class="text-[9px] text-slate-400">
                                                        Pending
                                                    </span>

                                                    <span class="text-[9px] text-slate-400">
                                                        Completed
                                                    </span>

                                                </div>

                                            </div>


                                            {{-- VERIFICATION DETAILS --}}
                                            @if ($latestVerification)

                                                <div class="mt-4 p-3 bg-violet-50 border border-violet-100 rounded-xl">

                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-violet-600">
                                                        Verification Status
                                                    </p>

                                                    <p class="text-xs font-bold text-violet-800 mt-1">
                                                        {{ ucfirst($latestVerification->status ?? 'Pending') }}
                                                    </p>

                                                    @if (!is_null($latestVerification->match_confidence))

                                                        <p class="text-[11px] text-violet-700 mt-1">
                                                            AI Match Confidence:

                                                            <strong>
                                                                {{ number_format((float) $latestVerification->match_confidence, 2) }}%
                                                            </strong>
                                                        </p>

                                                    @endif

                                                </div>

                                            @endif


                                            {{-- CLAIM DETAILS --}}
                                            @if ($latestClaim)

                                                <div class="mt-3 p-3 {{ $claimInfo['is_missed'] ? 'bg-rose-50 border-rose-200' : 'bg-indigo-50 border-indigo-100' }} border rounded-xl">

                                                    <p class="text-[10px] font-bold uppercase tracking-wider {{ $claimInfo['is_missed'] ? 'text-rose-600' : 'text-indigo-600' }}">
                                                        Claim Schedule
                                                    </p>

                                                    <div class="mt-2 space-y-1">

                                                        <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                            <strong>Status:</strong>

                                                            {{ $claimInfo['display_status'] }}

                                                        </p>

                                                        @if ($latestClaim->schedule)

                                                            <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                                <strong>Schedule:</strong>

                                                                {{ \Carbon\Carbon::parse($latestClaim->schedule)->format('M d, Y - h:i A') }}

                                                            </p>

                                                        @endif

                                                        @if ($latestClaim->meeting_point)

                                                            <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                                <strong>Meeting Point:</strong>

                                                                {{ $latestClaim->meeting_point }}

                                                            </p>

                                                        @endif

                                                        @if ($latestClaim->confirmation_code)

                                                            <p class="text-xs {{ $claimInfo['is_missed'] ? 'text-rose-800' : 'text-indigo-800' }}">

                                                                <strong>Confirmation Code:</strong>

                                                                {{ $latestClaim->confirmation_code }}

                                                            </p>

                                                        @endif

                                                    </div>

                                                </div>

                                            @endif


                                            {{-- SCHEDULE OR RESCHEDULE PICKUP BUTTON --}}
                                            @if ($canSchedulePickup)

                                                <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-xl">

                                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                                                        <div>

                                                            <p class="text-sm font-extrabold text-blue-900">
                                                                Your verification has been approved!
                                                            </p>

                                                            <p class="text-xs text-blue-700 mt-1">
                                                                You can now arrange a pickup appointment for this item.
                                                            </p>

                                                        </div>

                                                        <a
                                                            href="{{ route('student.claim-schedule.create', ['verification_id' => $latestVerification->id]) }}"
                                                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 shadow-sm transition shrink-0">

                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                                <path d="M16 3v4M8 3v4M3 10h18" stroke-linecap="round"/>
                                                            </svg>

                                                            Schedule Pickup

                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                                <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>

                                                        </a>

                                                    </div>

                                                </div>

                                            @elseif ($canReschedule)

                                                <div class="mt-4 p-4 bg-rose-50 border border-rose-200 rounded-xl">

                                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                                                        <div>

                                                            <p class="text-sm font-extrabold text-rose-900">
                                                                Pickup rescheduling is available.
                                                            </p>

                                                            <p class="text-xs text-rose-700 mt-1">
                                                                Your previous appointment has expired. Choose a new pickup date and time.
                                                            </p>

                                                        </div>

                                                        <a
                                                            href="{{ route('student.claim-schedule.create', ['verification_id' => $latestVerification->id]) }}"
                                                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 shadow-sm transition shrink-0">

                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                                <path d="M16 3v4M8 3v4M3 10h18" stroke-linecap="round"/>
                                                            </svg>

                                                            Reschedule Pickup

                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                                <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>

                                                        </a>

                                                    </div>

                                                </div>

                                            @elseif ($claimInfo['is_completed'])

                                                <div class="mt-4 p-3 bg-emerald-50 border border-emerald-100 rounded-xl">

                                                    <p class="flex items-center gap-2 text-xs font-bold text-emerald-800">

                                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>

                                                        This claim has been completed.

                                                    </p>

                                                </div>

                                            @elseif ($latestClaim)

                                                <div class="mt-4 p-3 bg-indigo-50 border border-indigo-100 rounded-xl">

                                                    <p class="flex items-center gap-2 text-xs font-bold text-indigo-800">

                                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <circle cx="12" cy="12" r="9"/>
                                                            <path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>

                                                        Your pickup appointment is already scheduled.

                                                    </p>

                                                    <p class="text-[11px] text-indigo-700 mt-1">
                                                        Please attend your scheduled appointment at the designated meeting point.
                                                    </p>

                                                </div>

                                            @endif


                                            {{-- SUBMISSION DATE --}}
                                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">

                                                <p class="text-[11px] text-slate-400">

                                                    Submitted:

                                                    <span class="font-semibold text-slate-600">
                                                        {{ $item->created_at?->format('M d, Y') ?? 'Not available' }}
                                                    </span>

                                                </p>

                                                <p class="text-[11px] text-slate-400">
                                                    {{ $item->report_type }}
                                                </p>

                                            </div>


                                        </article>

                                    @endforeach

                                </div>


                            @else

                                <div class="text-center py-7 px-4 bg-slate-50 rounded-xl border border-dashed border-slate-200">

                                    <div class="mb-2 flex justify-center">

                                        <svg class="w-8 h-8 {{ $stage['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                            <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke-linejoin="round"/>
                                            <path d="M14 3.5V8h4M9 12h6M9 16h6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>

                                    </div>

                                    <p class="text-xs font-bold text-slate-600">
                                        No reports in this stage
                                    </p>

                                    <p class="text-[11px] text-slate-400 mt-1">
                                        Reports will appear here when they reach {{ strtolower($stage['name']) }}.
                                    </p>

                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </section>


            {{-- NO REPORTS --}}
            @if ($allReports->isEmpty())

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm text-center py-12 px-5 mt-7">

                    <div class="w-16 h-16 rounded-2xl bg-blue-50 flex items-center justify-center mx-auto mb-4">

                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                            <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke-linejoin="round"/>
                            <path d="M14 3.5V8h4M9 12h6M9 16h6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>

                    </div>

                    <h3 class="font-extrabold text-slate-900 text-base">
                        No Reports Yet
                    </h3>

                    <p class="text-xs text-slate-500 mt-2 max-w-sm mx-auto leading-relaxed">
                        You haven't submitted any lost or found item reports yet. Once you submit a report, you can monitor its progress here.
                    </p>

                    <a
                        href="{{ route('student.browse-items') }}"
                        class="inline-flex items-center justify-center gap-2 mt-5 px-5 py-3 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 shadow-sm transition">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="10.8" cy="10.8" r="6.8"/>
                            <path d="m16 16 4.5 4.5" stroke-linecap="round"/>
                        </svg>

                        Browse Items

                    </a>

                </div>

            @endif


            {{-- FOOTER --}}
            <footer class="mt-10 pt-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2">

                <p class="text-[11px] text-slate-400">
                    © {{ date('Y') }} CampusTrace. All rights reserved.
                </p>

                <p class="text-[11px] text-slate-400">
                    AI-Assisted Lost-and-Found Management System
                </p>

            </footer>


        </div>

    </main>

</div>


{{-- MOBILE SIDEBAR SCRIPT --}}
<script>
    const mobileSidebar = document.getElementById('mobileSidebar');
    const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');
    const openMobileSidebar = document.getElementById('openMobileSidebar');
    const closeMobileSidebar = document.getElementById('closeMobileSidebar');

    function openSidebar() {
        if (!mobileSidebar || !mobileSidebarOverlay) return;

        mobileSidebar.classList.remove('-translate-x-full');
        mobileSidebarOverlay.classList.remove('hidden');

        document.body.classList.add('overflow-hidden');

        if (openMobileSidebar) {
            openMobileSidebar.setAttribute('aria-expanded', 'true');
        }
    }

    function closeSidebar() {
        if (!mobileSidebar || !mobileSidebarOverlay) return;

        mobileSidebar.classList.add('-translate-x-full');
        mobileSidebarOverlay.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');

        if (openMobileSidebar) {
            openMobileSidebar.setAttribute('aria-expanded', 'false');
        }
    }

    if (openMobileSidebar) {
        openMobileSidebar.addEventListener('click', openSidebar);
    }

    if (closeMobileSidebar) {
        closeMobileSidebar.addEventListener('click', closeSidebar);
    }

    if (mobileSidebarOverlay) {
        mobileSidebarOverlay.addEventListener('click', closeSidebar);
    }

    if (mobileSidebar) {
        mobileSidebar.querySelectorAll('nav a').forEach(function(link) {
            link.addEventListener('click', closeSidebar);
        });
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            closeSidebar();
        }
    });
</script>


{{-- STUDENT ONLINE HEARTBEAT --}}
<script>
    const studentUserId = @json(auth()->id());
    const heartbeatUrl = @json(url('/api/user/heartbeat'));

    async function sendStudentHeartbeat() {
        if (!studentUserId) return;

        try {
            await fetch(heartbeatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    user_id: studentUserId
                })
            });

        } catch (error) {
            console.error('Student heartbeat failed:', error);
        }
    }

    sendStudentHeartbeat();

    setInterval(sendStudentHeartbeat, 60000);
</script>


</body>
</html>
