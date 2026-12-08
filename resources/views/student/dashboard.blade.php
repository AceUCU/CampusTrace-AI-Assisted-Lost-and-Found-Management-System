<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>Student Dashboard | FindIT</title>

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

        [x-cloak] {
            display: none !important;
        }

        summary::-webkit-details-marker {
            display: none;
        }

        #mobileSidebar {
            transition: transform .3s ease;
        }

        #notificationPanel {
            max-width: calc(100vw - 2rem);
        }

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, .08);
            color: white;
        }

        .dashboard-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(15, 23, 42, .08);
        }

        .notification-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .notification-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

        .notification-item {
            cursor: pointer;
        }

        .notification-item:hover {
            border-color: #93c5fd;
            box-shadow: 0 4px 10px rgba(15, 23, 42, .05);
        }

        @media (max-width: 639px) {
            #notificationPanel {
                position: fixed;
                top: 5.5rem;
                left: 1rem;
                right: 1rem;
                width: auto;
                max-width: none;
                margin-top: 0;
                z-index: 60;
            }
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 antialiased">

<div class="min-h-screen flex">

    {{-- DESKTOP SIDEBAR --}}
    <aside class="hidden md:flex md:w-64 lg:w-72 bg-[#001B44] text-slate-300 p-5 lg:p-6 flex-col justify-between shrink-0 min-h-screen">

        <div>
            <div class="flex items-center gap-3 px-2 mb-10">
                <div class="w-11 h-11 shrink-0 bg-white/10 rounded-xl p-1.5">
                    <img src="{{ asset('images/campustrace-logo.png') }}" alt="CampusTrace Logo" class="w-full h-full object-contain">
                </div>

                <div>
                    <h1 class="text-xl font-extrabold text-white tracking-tight">FindIT</h1>
                    <p class="text-[10px] text-blue-300 font-bold tracking-[.18em] uppercase">Student Portal</p>
                </div>
            </div>

            <div class="mb-3 px-4 text-[10px] font-bold uppercase tracking-[.18em] text-blue-300/60">
                Main Menu
            </div>

            <nav class="space-y-2 font-semibold text-sm">
                <a href="{{ route('student.dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-950/20">
                    <span class="text-lg">▦</span>
                    Dashboard
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-white"></span>
                </a>

                <a href="{{ route('student.browse-items') }}" class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">
                    <span class="text-lg">⌕</span>
                    Browse Items
                </a>

                <a href="{{ route('student.my-reports') }}" class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">
                    <span class="text-lg">▤</span>
                    My Reports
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
    <div id="mobileSidebarOverlay" class="hidden fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 md:hidden"></div>

    {{-- MOBILE SIDEBAR --}}
    <aside id="mobileSidebar" class="fixed top-0 left-0 bottom-0 z-50 w-72 max-w-[85vw] bg-[#001B44] text-slate-300 p-5 flex flex-col justify-between transform -translate-x-full md:hidden overflow-y-auto">

        <div>
            <div class="flex items-center justify-between px-2 mb-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/10 rounded-xl p-1.5">
                        <img src="{{ asset('images/campustrace-logo.png') }}" alt="CampusTrace Logo" class="w-full h-full object-contain">
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold text-white">FindIT</h1>
                        <p class="text-[10px] text-blue-300 font-bold tracking-widest uppercase">Student Portal</p>
                    </div>
                </div>

                <button type="button" id="closeMobileSidebar" class="text-slate-400 hover:text-white text-2xl px-2" aria-label="Close navigation">
                    &times;
                </button>
            </div>

            <div class="mb-3 px-4 text-[10px] font-bold uppercase tracking-[.18em] text-blue-300/60">
                Main Menu
            </div>

            <nav class="space-y-2 font-semibold text-sm">
                <a href="{{ route('student.dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl bg-blue-600 text-white">
                    <span class="text-lg">▦</span>
                    Dashboard
                </a>

                <a href="{{ route('student.browse-items') }}" class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">
                    <span class="text-lg">⌕</span>
                    Browse Items
                </a>

                <a href="{{ route('student.my-reports') }}" class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">
                    <span class="text-lg">▤</span>
                    My Reports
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

                    <button type="button" id="openMobileSidebar" class="md:hidden shrink-0 flex items-center justify-center w-10 h-10 bg-white border border-slate-200 rounded-xl text-slate-700 shadow-sm hover:bg-slate-50" aria-label="Open navigation">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-[10px] sm:text-xs uppercase font-extrabold tracking-[.18em] text-blue-600 mb-1">
                            Student Portal
                        </p>

                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight break-words">
                            Welcome back, {{ auth()->user()->name }}!
                        </h2>

                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Here's what's happening with your campus reports today.
                        </p>
                    </div>
                </div>

                {{-- HEADER ACTIONS --}}
                <div class="flex items-center justify-between sm:justify-end gap-3">

                    {{-- NOTIFICATION BELL --}}
                    <div class="relative">
                        <button type="button" id="notificationBell" aria-expanded="false" aria-controls="notificationPanel" aria-label="Notifications" class="relative flex items-center justify-center w-11 h-11 bg-white border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 shadow-sm transition">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4-5.7V5a2 2 0 1 0-4 0v.3A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 0 1-6 0v-1"/>
                            </svg>

                            <span id="notificationBadge" class="hidden absolute -top-1.5 -right-1.5 bg-rose-600 text-white text-[10px] font-bold rounded-full min-w-5 h-5 px-1 items-center justify-center shadow-sm">
                                0
                            </span>
                        </button>

                        {{-- NOTIFICATION DROPDOWN --}}
                        <div id="notificationPanel" class="hidden absolute right-0 mt-3 w-96 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-200 p-4 sm:p-5 z-30">

                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                                <div>
                                    <h3 class="font-extrabold text-slate-900 text-base">Notifications</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Your latest CampusTrace updates</p>
                                </div>

                                <button type="button" id="closeNotificationPanel" class="text-slate-400 hover:text-slate-700 text-xl font-bold" aria-label="Close notifications">
                                    &times;
                                </button>
                            </div>

                            <div id="notificationList" class="notification-scroll max-h-72 sm:max-h-80 overflow-y-auto space-y-2 pr-1">
                                <div class="p-6 text-center text-sm text-slate-400">
                                    Loading notifications...
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 mt-3 flex flex-col gap-3 text-center">
                                <a href="{{ route('student.notifications') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">
                                    View All Notifications →
                                </a>

                                <button type="button" id="refreshNotifications" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                                    Refresh Notifications
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- PROFILE DROPDOWN --}}
                    <details id="studentProfileDropdown" class="relative">

                        <summary class="list-none cursor-pointer bg-white border border-slate-200 px-2.5 sm:px-3.5 py-2 rounded-xl shadow-sm hover:bg-slate-50 transition flex items-center gap-2 sm:gap-3">

                            <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-800 font-extrabold flex items-center justify-center text-sm shrink-0 overflow-hidden border border-slate-200">

                                @if(auth()->user()->profile_picture)
                                    <img src="{{ auth()->user()->profile_picture }}{{ str_contains(auth()->user()->profile_picture, '?') ? '&' : '?' }}v={{ auth()->user()->updated_at?->timestamp ?? time() }}" alt="{{ auth()->user()->name }} Profile Picture" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                    <span class="hidden w-full h-full items-center justify-center">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                                    </span>
                                @else
                                    <span>{{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}</span>
                                @endif
                            </div>

                            <div class="text-left hidden sm:block">
                                <p class="text-[9px] uppercase font-extrabold tracking-wider text-slate-400">Signed in as</p>
                                <p class="font-bold text-sm text-slate-800 truncate max-w-[130px]">{{ auth()->user()->name }}</p>
                            </div>

                            <svg class="w-4 h-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>

                        </summary>

                        {{-- PROFILE MENU --}}
                        <div class="absolute right-0 mt-3 w-64 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-40 p-2">

                            <div class="px-4 py-3 border-b border-slate-100">

                                <div class="flex items-center gap-3 mb-3">

                                    <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-800 font-extrabold flex items-center justify-center text-base shrink-0 overflow-hidden border border-slate-200">

                                        @if(auth()->user()->profile_picture)

                                            <img src="{{ auth()->user()->profile_picture }}{{ str_contains(auth()->user()->profile_picture, '?') ? '&' : '?' }}v={{ auth()->user()->updated_at?->timestamp ?? time() }}" alt="{{ auth()->user()->name }} Profile Picture" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                            <span class="hidden w-full h-full items-center justify-center">
                                                {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                                            </span>

                                        @else

                                            <span>{{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}</span>

                                        @endif

                                    </div>

                                    <div class="min-w-0">
                                        <p class="font-extrabold text-slate-900 text-sm truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-slate-500 truncate mt-1">{{ auth()->user()->email }}</p>
                                    </div>

                                </div>

                                <p class="text-[11px] font-bold text-blue-600 mt-2">
                                    Student ID: {{ auth()->user()->student_id ?? 'N/A' }}
                                </p>
                            </div>

                            <a href="{{ route('student.profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition mt-1">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15.5 5.5 3 3M4 20l4.5-1 11-11a2.12 2.12 0 0 0-3-3l-11 11L4 20Z"/>
                                </svg>

                                Edit Profile
                            </a>

                            <form action="{{ route('student.logout') }}" method="POST" class="mt-1 pt-1 border-t border-slate-100">
                                @csrf

                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition text-left">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                                    </svg>

                                    Logout
                                </button>
                            </form>
                        </div>
                    </details>
                </div>
            </header>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 sm:px-5 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">

                    <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold">Success</p>
                        <p class="text-xs mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            {{-- WELCOME BANNER --}}
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#001B44] via-[#063777] to-blue-700 p-6 sm:p-8 lg:p-9 mb-8 shadow-lg shadow-blue-950/10">

                <div class="absolute -right-10 -top-20 w-64 h-64 rounded-full border-[35px] border-white/5"></div>
                <div class="absolute right-28 -bottom-28 w-56 h-56 rounded-full border-[30px] border-white/5"></div>

                <div class="relative z-10 max-w-2xl">

                    <span class="inline-flex items-center gap-2 bg-white/10 text-blue-100 border border-white/10 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Your campus lost-and-found center
                    </span>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white mt-5 leading-tight">
                        Lost something?
                        <br class="hidden sm:block">
                        Found something?
                    </h2>

                    <p class="text-blue-100/80 text-xs sm:text-sm leading-relaxed mt-3 max-w-lg">
                        Report items, discover possible matches, and help reunite belongings with their rightful owners.
                    </p>

                    <div class="flex flex-wrap gap-3 mt-6">

                        <a href="{{ route('student.report.lost') }}" class="inline-flex items-center justify-center gap-2 bg-white text-[#001B44] px-5 py-3 rounded-xl text-xs font-extrabold hover:bg-blue-50 transition shadow-sm">
                            Report Lost Item
                            <span>→</span>
                        </a>

                        <a href="{{ route('student.report.found') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 border border-white/20 text-white px-5 py-3 rounded-xl text-xs font-bold hover:bg-white/20 transition">
                            Report Found Item
                        </a>
                    </div>
                </div>
            </section>

            {{-- QUICK ACTIONS --}}
            <section class="mb-9">

                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Quick Actions</h3>
                        <p class="text-xs text-slate-500 mt-1">What would you like to do today?</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                    <a href="{{ route('student.ai-matching') }}" class="dashboard-card min-w-0 bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">

                        <div class="flex items-start justify-between">

                            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-700">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0-1.414-1.414M7.05 7.05 5.636 5.636"/>
                                    <circle cx="12" cy="12" r="4"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 12h.01m3-.01h.01"/>
                                </svg>
                            </div>

                            <span class="text-slate-300 text-xl">↗</span>
                        </div>

                        <h4 class="text-base font-extrabold text-slate-900 mt-5">AI Matching</h4>

                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                            Discover possible matches between lost and found items using AI.
                        </p>

                        <div class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-blue-600">
                            Explore AI Matching
                            <span>→</span>
                        </div>
                    </a>
                </div>
            </section>

            {{-- ACTIVITY OVERVIEW --}}
            <section class="mb-9">

                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Activity Overview</h3>
                        <p class="text-xs text-slate-500 mt-1">A summary of your submitted reports.</p>
                    </div>

                    <a href="{{ route('student.my-reports') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">
                        View Reports →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                    {{-- LOST ITEMS --}}
                    <div class="dashboard-card bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-sm">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-[.15em] text-slate-400">Lost Items</p>
                                <h3 class="text-3xl font-extrabold text-slate-900 mt-3 tabular-nums">{{ $lostCount }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1">Your lost item reports</p>
                            </div>

                            <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <circle cx="10.5" cy="10.5" r="6.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15.5 15.5 5 5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10.5h4"/>
                                </svg>
                            </div>
                        </div>

                        <div class="h-1.5 bg-slate-100 rounded-full mt-5 overflow-hidden">
                            <div class="h-full bg-rose-500 rounded-full w-full"></div>
                        </div>
                    </div>

                    {{-- FOUND ITEMS --}}
                    <div class="dashboard-card bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-sm">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-[.15em] text-slate-400">Found Items</p>
                                <h3 class="text-3xl font-extrabold text-slate-900 mt-3 tabular-nums">{{ $foundCount }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1">Your found item reports</p>
                            </div>

                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 7.5 7.5 4.2 7.5-4.2M12 12v9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8 5.2 8 4.5"/>
                                </svg>
                            </div>
                        </div>

                        <div class="h-1.5 bg-slate-100 rounded-full mt-5 overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full w-full"></div>
                        </div>
                    </div>

                    {{-- TOTAL REPORTS --}}
                    <div class="dashboard-card bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-sm">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-[.15em] text-slate-400">Total Reports</p>
                                <h3 class="text-3xl font-extrabold text-slate-900 mt-3 tabular-nums">{{ $totalReports }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1">All your submitted reports</p>
                            </div>

                            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h17"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15v-3m4 3V7m4 8v-5m4 5V4"/>
                                </svg>
                            </div>
                        </div>

                        <div class="h-1.5 bg-slate-100 rounded-full mt-5 overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full w-full"></div>
                        </div>
                    </div>
                </div>
            </section>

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
        mobileSidebar.classList.remove('-translate-x-full');
        mobileSidebarOverlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeSidebar() {
        mobileSidebar.classList.add('-translate-x-full');
        mobileSidebarOverlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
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
        mobileSidebar.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', closeSidebar);
        });
    }

</script>

{{-- STUDENT NOTIFICATION SCRIPT --}}
<script>

    const studentUserId = @json(auth()->id());
    const notificationUrl = @json(url('/api/notifications'));

    const notificationBell = document.getElementById('notificationBell');
    const notificationPanel = document.getElementById('notificationPanel');
    const notificationList = document.getElementById('notificationList');
    const notificationBadge = document.getElementById('notificationBadge');

    const closeNotificationPanel = document.getElementById('closeNotificationPanel');
    const refreshNotifications = document.getElementById('refreshNotifications');

    const markReadUrlTemplate = @json(
        route('student.notifications.read', ['id' => '__ID__'])
    );

    const csrfToken = @json(csrf_token());

    const browseItemsUrl = @json(route('student.browse-items'));
    const myReportsUrl = @json(route('student.my-reports'));
    const allNotificationsUrl = @json(route('student.notifications'));

    function isNotificationUnread(notification) {
        return notification.is_read === false ||
               notification.is_read === 0 ||
               notification.is_read === '0' ||
               notification.is_read === 'false';
    }

    function updateNotificationBadges(unreadCount) {
        const count = Number(unreadCount) || 0;

        if (count > 0) {
            notificationBadge.textContent = count > 99 ? '99+' : count;
            notificationBadge.classList.remove('hidden');
            notificationBadge.classList.add('flex');
        } else {
            notificationBadge.textContent = '0';
            notificationBadge.classList.add('hidden');
            notificationBadge.classList.remove('flex');
        }
    }

    notificationBell.addEventListener('click', function(event) {
        event.stopPropagation();

        notificationPanel.classList.toggle('hidden');

        const isOpen = !notificationPanel.classList.contains('hidden');

        notificationBell.setAttribute('aria-expanded', String(isOpen));

        if (isOpen) {
            loadStudentNotifications();
        }
    });

    closeNotificationPanel.addEventListener('click', function() {
        notificationPanel.classList.add('hidden');
        notificationBell.setAttribute('aria-expanded', 'false');
    });

    document.addEventListener('click', function(event) {
        if (
            !notificationPanel.contains(event.target) &&
            !notificationBell.contains(event.target)
        ) {
            notificationPanel.classList.add('hidden');
            notificationBell.setAttribute('aria-expanded', 'false');
        }
    });

    notificationPanel.addEventListener('click', function(event) {
        event.stopPropagation();
    });

    refreshNotifications.addEventListener('click', function() {
        loadStudentNotifications();
    });

    // MARK NOTIFICATION AS READ
    async function markNotificationRead(notificationId) {
        if (!notificationId) {
            return false;
        }

        try {
            const markReadUrl = markReadUrlTemplate.replace(
                '__ID__',
                encodeURIComponent(notificationId)
            );

            const response = await fetch(markReadUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to mark notification as read.');
            }

            return true;

        } catch (error) {
            console.error('Mark notification as read failed:', error);
            return false;
        }
    }

    // DETERMINE WHERE THE NOTIFICATION SHOULD OPEN
    function getNotificationDestination(notification) {
        let destination;

        // Claim schedule notification
        if (notification.claim_schedule_id) {
            destination = new URL(myReportsUrl, window.location.origin);

            destination.searchParams.set('section', 'claims');
            destination.searchParams.set('claim_id', notification.claim_schedule_id);

            return destination.toString();
        }

        // Verification notification
        if (notification.verification_id) {
            destination = new URL(myReportsUrl, window.location.origin);

            destination.searchParams.set('section', 'verifications');
            destination.searchParams.set('verification_id', notification.verification_id);

            return destination.toString();
        }

        // Lost item notification
        if (notification.lost_item_id) {
            destination = new URL(browseItemsUrl, window.location.origin);

            destination.searchParams.set('type', 'lost');
            destination.searchParams.set('id', notification.lost_item_id);

            return destination.toString();
        }

        // Found item notification
        if (notification.found_item_id) {
            destination = new URL(browseItemsUrl, window.location.origin);

            destination.searchParams.set('type', 'found');
            destination.searchParams.set('id', notification.found_item_id);

            return destination.toString();
        }

        // Fallback for notifications without a related record ID
        return allNotificationsUrl;
    }

    // OPEN NOTIFICATION WHEN CLICKED
    async function openStudentNotification(notification) {
        if (!notification) {
            return;
        }

        const destination = getNotificationDestination(notification);

        // Mark it as read before navigating.
        if (isNotificationUnread(notification)) {
            await markNotificationRead(notification.id);
        }

        window.location.href = destination;
    }

    // LOAD NOTIFICATIONS
    async function loadStudentNotifications() {
        if (!studentUserId) {
            notificationList.innerHTML = `
                <div class="p-6 text-center text-xs text-rose-500 font-semibold">
                    Student account not found.
                </div>
            `;
            return;
        }

        notificationList.innerHTML = `
            <div class="p-6 text-center text-xs text-slate-400">
                Loading notifications...
            </div>
        `;

        try {
            const response = await fetch(
                `${notificationUrl}?user_id=${encodeURIComponent(studentUserId)}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load notifications.');
            }

            const result = await response.json();

            const notifications = Array.isArray(result)
                ? result
                : (result.notifications || result.data || []);

            displayStudentNotifications(notifications);

        } catch (error) {
            console.error('Notification loading failed:', error);

            notificationList.innerHTML = `
                <div class="p-6 text-center text-xs text-rose-500 font-semibold">
                    Failed to load notifications. Please try again.
                </div>
            `;
        }
    }

    // DISPLAY NOTIFICATIONS
    function displayStudentNotifications(notifications) {
        notificationList.innerHTML = '';

        if (!Array.isArray(notifications) || notifications.length === 0) {
            notificationList.innerHTML = `
                <div class="p-8 text-center">

                    <div class="flex justify-center mb-3">
                        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 0 1-6 0v-1"/>
                            </svg>
                        </div>
                    </div>

                    <p class="font-bold text-slate-800 text-xs">
                        No notifications yet
                    </p>

                    <p class="text-[11px] text-slate-400 mt-1">
                        Your updates will appear here.
                    </p>
                </div>
            `;

            updateNotificationBadges(0);
            return;
        }

        const unreadCount = notifications.filter(function(notification) {
            return isNotificationUnread(notification);
        }).length;

        updateNotificationBadges(unreadCount);

        notifications.slice(0, 5).forEach(function(notification) {
            const isUnread = isNotificationUnread(notification);

            const notificationItem = document.createElement('div');

            notificationItem.className = isUnread
                ? 'notification-item p-3.5 rounded-xl border border-blue-100 bg-blue-50/60 transition'
                : 'notification-item p-3.5 rounded-xl border border-slate-100 bg-slate-50/50 transition';

            notificationItem.setAttribute('role', 'link');
            notificationItem.setAttribute('tabindex', '0');
            notificationItem.setAttribute(
                'aria-label',
                'Open notification: ' + (notification.title || 'Notification')
            );

            // Clicking the notification card opens the related record.
            notificationItem.addEventListener('click', function(event) {
                // Do not trigger navigation when clicking Mark as Read.
                if (event.target.closest('button')) {
                    return;
                }

                openStudentNotification(notification);
            });

            // Keyboard accessibility
            notificationItem.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openStudentNotification(notification);
                }
            });

            const topRow = document.createElement('div');
            topRow.className = 'flex items-start justify-between gap-2';

            const title = document.createElement('h4');
            title.className = 'font-bold text-xs text-slate-900 break-words';
            title.textContent = notification.title || 'Notification';

            const status = document.createElement('span');
            status.className = isUnread
                ? 'shrink-0 text-[9px] font-bold uppercase text-blue-700 bg-blue-100 px-2 py-1 rounded-full'
                : 'shrink-0 text-[9px] font-bold uppercase text-slate-500 bg-slate-200 px-2 py-1 rounded-full';

            status.textContent = isUnread ? 'New' : 'Read';

            topRow.appendChild(title);
            topRow.appendChild(status);

            const message = document.createElement('p');
            message.className = 'text-xs text-slate-600 mt-1 leading-relaxed break-words';
            message.textContent = notification.message || '';

            const date = document.createElement('p');
            date.className = 'text-[10px] text-slate-400 font-medium mt-2';

            if (notification.created_at) {
                const notificationDate = new Date(notification.created_at);

                date.textContent = isNaN(notificationDate.getTime())
                    ? notification.created_at
                    : notificationDate.toLocaleString();
            }

            notificationItem.appendChild(topRow);
            notificationItem.appendChild(message);
            notificationItem.appendChild(date);

            // MARK AS READ BUTTON
            if (isUnread) {
                const markReadButton = document.createElement('button');

                markReadButton.type = 'button';
                markReadButton.className =
                    'mt-2 text-[10px] font-bold text-blue-600 hover:text-blue-800 disabled:opacity-50';

                markReadButton.textContent = 'Mark as Read';

                markReadButton.addEventListener('click', async function(event) {
                    event.stopPropagation();

                    markReadButton.disabled = true;
                    markReadButton.textContent = 'Updating...';

                    const success = await markNotificationRead(notification.id);

                    if (success) {
                        await loadStudentNotifications();
                    } else {
                        markReadButton.disabled = false;
                        markReadButton.textContent = 'Try Again';

                        alert('Unable to update this notification. Please try again.');
                    }
                });

                notificationItem.appendChild(markReadButton);
            }

            notificationList.appendChild(notificationItem);
        });

        if (notifications.length > 5) {
            const moreMessage = document.createElement('p');

            moreMessage.className = 'text-center text-[11px] text-slate-400 py-2';

            moreMessage.textContent =
                `${notifications.length - 5} more notification(s). View all to see everything.`;

            notificationList.appendChild(moreMessage);
        }
    }

    // CLOSE MENUS WITH ESCAPE
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSidebar();

            notificationPanel.classList.add('hidden');
            notificationBell.setAttribute('aria-expanded', 'false');

            document.getElementById('studentProfileDropdown').removeAttribute('open');
        }
    });

    loadStudentNotifications();

</script>

{{-- STUDENT ONLINE HEARTBEAT --}}
<script>

    const heartbeatUrl = @json(url('/api/user/heartbeat'));

    async function sendStudentHeartbeat() {
        if (!studentUserId) {
            return;
        }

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