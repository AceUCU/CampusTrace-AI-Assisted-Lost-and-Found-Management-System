
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>Browse Items | FindIT Student Portal</title>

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

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, .08);
            color: white;
        }

        .mobile-sidebar {
            transition: transform .3s ease-in-out;
        }

        .mobile-sidebar.closed {
            transform: translateX(-100%);
        }

        .menu-overlay {
            transition: opacity .3s ease-in-out;
        }

        .dropdown-menu {
            transform-origin: top right;
            transition: opacity .15s ease, transform .15s ease;
        }

        .dropdown-menu.hidden {
            display: none;
        }

        .item-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, .08);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
            }
        }

        @media (max-width: 767px) {
            #notificationDropdown {
                position: fixed !important;
                top: 5.25rem !important;
                left: 1rem !important;
                right: 1rem !important;
                width: auto !important;
                max-width: 420px;
                margin-left: auto;
                margin-right: auto;
                max-height: calc(100dvh - 6.25rem);
                z-index: 60 !important;
                transform: none !important;
            }

            #notificationList {
                max-height: min(55dvh, 360px);
                overflow-y: auto;
                overscroll-behavior: contain;
            }

            #profileDropdown {
                position: fixed !important;
                top: 5.25rem !important;
                right: 1rem !important;
                width: min(16rem, calc(100vw - 2rem)) !important;
                z-index: 60 !important;
            }
        }

        @media (min-width: 768px) {
            #notificationDropdown {
                position: absolute;
                right: 0;
                top: calc(100% + .75rem);
                width: 24rem;
                max-width: calc(100vw - 2rem);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

@php
    $student = auth()->user();

    $browseSections = [
        [
            'title' => 'Lost Items',
            'description' => 'Items reported missing by students on campus.',
            'items' => $lostItems,
            'type' => 'Lost Item',
            'location' => 'last_seen_location',
            'dot' => 'bg-rose-500',
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
            'empty_icon' => 'search',
            'empty_title' => 'No Lost Items Found',
            'empty_search' => 'No lost item reports match your current search.',
            'empty_default' => 'There are currently no lost item reports on campus.',
        ],
        [
            'title' => 'Found Items',
            'description' => 'Items reported found around campus facilities.',
            'items' => $foundItems,
            'type' => 'Found Item',
            'location' => 'found_location',
            'dot' => 'bg-emerald-500',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'empty_icon' => 'package',
            'empty_title' => 'No Found Items Found',
            'empty_search' => 'No found item reports match your current search.',
            'empty_default' => 'There are currently no found item reports on campus.',
        ],
    ];

    $studentInitial = strtoupper(substr($student->name ?? 'S', 0, 1));
    $studentProfilePicture = $student->profile_picture ?? null;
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
                    <h1 class="text-xl font-extrabold text-white tracking-tight">FindIT</h1>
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

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    </svg>

                    Dashboard
                </a>

                <a href="{{ route('student.browse-items') }}"
                   aria-current="page"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-950/20">

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8" stroke-width="1.8"/>
                        <path d="m16 16 4.5 4.5" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>

                    Browse Items
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-white"></span>
                </a>

                <a href="{{ route('student.my-reports') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5.5a2 2 0 0 1 2-2Z" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M14 3.5V8h4M8.5 12h7M8.5 16h7" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>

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

    <div
        id="mobileSidebarOverlay"
        class="menu-overlay fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm opacity-0 md:hidden"
        aria-hidden="true"
    ></div>

    {{-- MOBILE SIDEBAR --}}

    <aside
        id="mobileSidebar"
        class="mobile-sidebar closed fixed top-0 left-0 bottom-0 z-50 w-72 max-w-[85vw] bg-[#001B44] text-slate-300 p-5 flex flex-col justify-between overflow-y-auto md:hidden"
        aria-hidden="true"
    >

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
                    onclick="closeMobileMenu()"
                    class="text-slate-400 hover:text-white text-2xl px-2 transition"
                    aria-label="Close navigation"
                >
                    &times;
                </button>

            </div>

            <div class="mb-3 px-4 text-[10px] font-bold uppercase tracking-[.18em] text-blue-300/60">
                Main Menu
            </div>

            <nav class="space-y-2 font-semibold text-sm">

                <a href="{{ route('student.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    </svg>

                    Dashboard
                </a>

                <a href="{{ route('student.browse-items') }}"
                   aria-current="page"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl bg-blue-600 text-white">

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8" stroke-width="1.8"/>
                        <path d="m16 16 4.5 4.5" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>

                    Browse Items
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-white"></span>
                </a>

                <a href="{{ route('student.my-reports') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3.5 rounded-xl">

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5.5a2 2 0 0 1 2-2Z" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M14 3.5V8h4M8.5 12h7M8.5 16h7" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>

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

    <main class="min-h-screen min-w-0 flex-1 overflow-x-hidden p-4 sm:p-6 lg:p-9">

        <div class="mx-auto max-w-[1600px]">

            {{-- HEADER --}}

            <header class="mb-7 flex items-center justify-between gap-3 sm:mb-8">

                <div class="flex min-w-0 items-center gap-3">

                    <button
                        type="button"
                        id="openMobileSidebar"
                        onclick="openMobileMenu()"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white shadow-sm transition hover:bg-slate-100 md:hidden"
                        aria-label="Open navigation"
                        aria-controls="mobileSidebar"
                        aria-expanded="false"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600 sm:text-xs">
                            Student Portal
                        </p>

                        <h2 class="truncate text-lg font-extrabold text-slate-900 sm:text-xl">
                            Browse Items
                        </h2>
                    </div>

                </div>

                {{-- HEADER ACTIONS --}}

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">

                    {{-- NOTIFICATIONS --}}

                    <div class="relative">

                        <button
                            type="button"
                            id="notificationButton"
                            onclick="toggleNotificationDropdown()"
                            class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white shadow-sm transition hover:bg-slate-50 sm:h-11 sm:w-11"
                            aria-label="Notifications"
                            aria-expanded="false"
                            aria-controls="notificationDropdown"
                        >
                            <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M10 21h4" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>

                            <span
                                id="notificationBadge"
                                class="absolute -right-1 -top-1 hidden h-[18px] min-w-[18px] items-center justify-center rounded-full border-2 border-white bg-rose-500 px-1 text-[9px] font-bold text-white"
                            ></span>
                        </button>

                        <div
                            id="notificationDropdown"
                            class="dropdown-menu hidden absolute right-0 top-full z-50 mt-3 w-96 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"
                        >

                            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-4">

                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">
                                        Notifications
                                    </h3>
                                    <p class="mt-0.5 text-[10px] text-slate-400">
                                        Your latest updates
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">

                                    <button
                                        type="button"
                                        id="refreshNotifications"
                                        onclick="loadNotifications(true)"
                                        class="text-xs font-bold text-blue-600 transition hover:text-blue-800"
                                    >
                                        Refresh
                                    </button>

                                    <button
                                        type="button"
                                        onclick="closeHeaderDropdowns()"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg text-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                                        aria-label="Close notifications"
                                    >
                                        &times;
                                    </button>

                                </div>

                            </div>

                            <div id="notificationList" class="max-h-80 overflow-y-auto">
                                <div class="p-6 text-center">
                                    <p class="text-xs text-slate-400">
                                        Loading notifications...
                                    </p>
                                </div>
                            </div>

                            <a
                                href="{{ route('student.notifications') }}"
                                class="block border-t border-slate-100 bg-slate-50 px-4 py-3 text-center text-xs font-bold text-blue-600 transition hover:bg-blue-50"
                            >
                                View All Notifications
                            </a>

                        </div>

                    </div>

                    {{-- PROFILE DROPDOWN --}}

                    <div class="relative">

                        <button
                            type="button"
                            id="profileButton"
                            onclick="toggleProfileDropdown()"
                            class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm transition hover:bg-slate-50 sm:gap-3 sm:py-1.5 sm:pl-3 sm:pr-2"
                            aria-expanded="false"
                            aria-controls="profileDropdown"
                        >

                            <div class="hidden text-right sm:block">
                                <p class="text-xs font-bold text-slate-800">
                                    {{ $student->name }}
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    Student Account
                                </p>
                            </div>

                            {{-- SYNCED PROFILE PICTURE --}}

                            @if($studentProfilePicture)

                                <img
                                    src="{{ $studentProfilePicture }}"
                                    alt="{{ $student->name }} Profile Picture"
                                    class="h-8 w-8 rounded-lg border border-slate-200 object-cover sm:h-9 sm:w-9"
                                    loading="eager"
                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="hidden h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-sm font-extrabold text-blue-700 sm:h-9 sm:w-9">
                                    {{ $studentInitial }}
                                </div>

                            @else

                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-sm font-extrabold text-blue-700 sm:h-9 sm:w-9">
                                    {{ $studentInitial }}
                                </div>

                            @endif

                            <span class="hidden text-xs text-slate-400 sm:block">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>

                        </button>

                        {{-- PROFILE DROPDOWN CONTENT --}}

                        <div
                            id="profileDropdown"
                            class="dropdown-menu hidden absolute right-0 top-full z-50 mt-3 w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"
                        >

                            <div class="border-b border-slate-100 p-4">

                                <div class="mb-3 flex items-center gap-3">

                                    @if($studentProfilePicture)

                                        <img
                                            src="{{ $studentProfilePicture }}"
                                            alt="{{ $student->name }} Profile Picture"
                                            class="h-12 w-12 shrink-0 rounded-xl border border-slate-200 object-cover"
                                            loading="eager"
                                            onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >

                                        <div class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg font-extrabold text-blue-700">
                                            {{ $studentInitial }}
                                        </div>

                                    @else

                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg font-extrabold text-blue-700">
                                            {{ $studentInitial }}
                                        </div>

                                    @endif

                                    <div class="min-w-0">
                                        <p class="break-words text-sm font-extrabold text-slate-900">
                                            {{ $student->name }}
                                        </p>
                                        <p class="mt-1 break-all text-xs text-slate-500">
                                            {{ $student->email }}
                                        </p>
                                    </div>

                                </div>

                                <p class="mt-1 text-[10px] text-slate-400">
                                    Student ID: {{ $student->student_id ?? 'Not available' }}
                                </p>

                            </div>

                            <div class="p-2">

                                <a
                                    href="{{ route('student.profile.edit') }}"
                                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                >
                                    <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="8" r="3.5" stroke-width="1.8"/>
                                        <path d="M5 20a7 7 0 0 1 14 0" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                    Edit Profile
                                </a>

                                <form method="POST" action="{{ route('student.logout') }}">
                                    @csrf

                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-xs font-semibold text-rose-600 transition hover:bg-rose-50"
                                    >
                                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M10 17l5-5-5-5M15 12H3" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </header>

            {{-- PAGE INTRO --}}

            <section class="relative mb-7 overflow-hidden rounded-2xl bg-gradient-to-r from-[#001B44] via-blue-900 to-blue-700 p-5 shadow-lg shadow-blue-950/10 sm:mb-8 sm:p-7 lg:p-8">

                <div class="absolute -right-10 -top-16 h-56 w-56 rounded-full bg-white/5"></div>
                <div class="absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-white/5"></div>

                <div class="relative z-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="max-w-2xl">

                        <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-blue-100">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            Campus Lost and Found
                        </span>

                        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                            Find What You're Looking For
                        </h1>

                        <p class="mt-2 max-w-xl text-xs leading-relaxed text-blue-100/80 sm:text-sm">
                            Explore lost and found reports submitted by students. Search campus reports to help reconnect belongings with their owners.
                        </p>

                    </div>

                    <div class="hidden h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 sm:flex lg:h-24 lg:w-24">
                        <svg class="h-12 w-12 text-white sm:h-14 sm:w-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.6"/>
                            <path d="m15.5 15.5 5 5" stroke-width="1.8" stroke-linecap="round"/>
                            <path d="M8 10.5h5M10.5 8v5" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                    </div>

                </div>

            </section>

            {{-- SEARCH --}}

            <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">

                <div class="mb-5 flex items-start gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50">
                        <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                            <path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-slate-900 sm:text-base">
                            Search Campus Reports
                        </h3>

                        <p class="mt-1 text-xs text-slate-500">
                            Search by item name, category, brand, location, or description.
                        </p>
                    </div>

                </div>

                <form
                    method="GET"
                    action="{{ route('student.browse-items') }}"
                    class="flex flex-col gap-3 sm:flex-row"
                >

                    <div class="relative min-w-0 flex-1">

                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                <path d="m16 16 4 4" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search for an item..."
                            class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-4 text-sm transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row">

                        <button
                            type="submit"
                            class="w-full whitespace-nowrap rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 sm:w-auto"
                        >
                            Search Items
                        </button>

                        @if(!empty($search))
                            <a
                                href="{{ route('student.browse-items') }}"
                                class="w-full whitespace-nowrap rounded-xl bg-slate-100 px-6 py-3.5 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-200 sm:w-auto"
                            >
                                Clear Search
                            </a>
                        @endif

                    </div>

                </form>

                @if(!empty($search))
                    <p class="mt-3 break-words text-xs text-slate-500">
                        Showing results for:
                        <strong class="text-blue-600">{{ $search }}</strong>
                    </p>
                @endif

            </section>

            {{-- LOST AND FOUND SECTIONS --}}

            @foreach($browseSections as $section)

                <section class="mb-10 sm:mb-12">

                    {{-- SECTION HEADER --}}

                    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                        <div>
                            <h3 class="flex items-center gap-2 text-lg font-bold text-slate-900">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $section['dot'] }}"></span>
                                {{ $section['title'] }}
                            </h3>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $section['description'] }}
                            </p>
                        </div>

                        <span class="w-fit rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-600">
                            {{ $section['items']->count() }} Reports
                        </span>

                    </div>

                    @if($section['items']->isNotEmpty())

                        {{-- DESKTOP TABLE VIEW --}}

                        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">

                            <div class="overflow-x-auto">

                                <table class="w-full min-w-[1050px] border-collapse text-left">

                                    <thead class="bg-slate-50">

                                        <tr class="border-b border-slate-200">

                                            <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                Item Details
                                            </th>

                                            <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                Category
                                            </th>

                                            <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                Brand
                                            </th>

                                            <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                Location
                                            </th>

                                            <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                Date
                                            </th>

                                            <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                Status
                                            </th>

                                            <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                                Reporter
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody class="divide-y divide-slate-100">

                                        @foreach($section['items'] as $item)

                                            @php
                                                $status = strtolower($item->status ?? 'pending');

                                                if (in_array($status, ['approved', 'completed', 'resolved', 'returned'])) {
                                                    $statusClass = 'bg-emerald-50 text-emerald-700 border-emerald-100';
                                                    $statusDot = 'bg-emerald-500';
                                                } elseif ($status === 'rejected') {
                                                    $statusClass = 'bg-rose-50 text-rose-700 border-rose-100';
                                                    $statusDot = 'bg-rose-500';
                                                } elseif ($status === 'pending') {
                                                    $statusClass = 'bg-amber-50 text-amber-700 border-amber-100';
                                                    $statusDot = 'bg-amber-500';
                                                } else {
                                                    $statusClass = 'bg-blue-50 text-blue-700 border-blue-100';
                                                    $statusDot = 'bg-blue-500';
                                                }

                                                $location = $item->{$section['location']} ?? null;
                                            @endphp

                                            <tr class="transition hover:bg-slate-50/80">

                                                {{-- ITEM DETAILS --}}

                                                <td class="px-5 py-4">

                                                    <div class="flex min-w-[220px] items-center gap-3">

                                                        <div class="relative h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">

                                                            @if($item->image_url)

                                                                <img
                                                                    src="{{ $item->image_url }}"
                                                                    alt="{{ $item->item_name }}"
                                                                    class="h-full w-full object-cover"
                                                                    loading="lazy"
                                                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                                                >

                                                                <div class="image-fallback absolute inset-0 hidden items-center justify-center text-slate-400">
                                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.6"/>
                                                                        <circle cx="8.5" cy="9" r="1.5" stroke-width="1.6"/>
                                                                        <path d="m21 15-5-5L5 20" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    </svg>
                                                                </div>

                                                            @else

                                                                <div class="flex h-full w-full items-center justify-center text-slate-400">
                                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.6"/>
                                                                        <circle cx="8.5" cy="9" r="1.5" stroke-width="1.6"/>
                                                                        <path d="m21 15-5-5L5 20" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    </svg>
                                                                </div>

                                                            @endif

                                                        </div>

                                                        <div class="min-w-0">

                                                            <p class="max-w-[220px] truncate text-sm font-bold text-slate-900">
                                                                {{ $item->item_name }}
                                                            </p>

                                                            <p class="mt-1 text-[10px] font-semibold text-slate-400">
                                                                ID #{{ $item->id }}
                                                            </p>

                                                            <span class="mt-1 inline-flex rounded-full border px-2 py-0.5 text-[9px] font-bold {{ $section['badge'] }}">
                                                                {{ $section['type'] }}
                                                            </span>

                                                        </div>

                                                    </div>

                                                </td>

                                                {{-- CATEGORY --}}

                                                <td class="px-5 py-4">
                                                    <span class="text-xs font-medium text-slate-700">
                                                        {{ $item->category ?: 'Not specified' }}
                                                    </span>
                                                </td>

                                                {{-- BRAND --}}

                                                <td class="px-5 py-4">
                                                    <span class="text-xs text-slate-600">
                                                        {{ $item->brand ?: 'Not specified' }}
                                                    </span>
                                                </td>

                                                {{-- LOCATION --}}

                                                <td class="px-5 py-4">

                                                    <div class="flex max-w-[190px] items-start gap-2">

                                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" stroke-width="1.7" stroke-linejoin="round"/>
                                                            <circle cx="12" cy="10" r="2.5" stroke-width="1.7"/>
                                                        </svg>

                                                        <span class="break-words text-xs text-slate-600">
                                                            {{ $location ?: 'Not specified' }}
                                                        </span>

                                                    </div>

                                                </td>

                                                {{-- DATE --}}

                                                <td class="px-5 py-4">
                                                    <span class="whitespace-nowrap text-xs text-slate-600">
                                                        {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('M d, Y') : 'Not specified' }}
                                                    </span>
                                                </td>

                                                {{-- STATUS --}}

                                                <td class="px-5 py-4">

                                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-1 text-[10px] font-bold {{ $statusClass }}">
                                                        <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                                                        {{ ucfirst($status) }}
                                                    </span>

                                                </td>

                                                {{-- REPORTER --}}

                                                <td class="px-5 py-4">

                                                    <div class="flex min-w-[120px] items-center gap-2">

                                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[11px] font-extrabold text-blue-700">
                                                            {{ strtoupper(substr($item->user?->name ?? 'S', 0, 1)) }}
                                                        </div>

                                                        <span class="max-w-[130px] truncate text-xs font-semibold text-slate-700">
                                                            {{ $item->user?->name ?? 'Student' }}
                                                        </span>

                                                    </div>

                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                            <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-5 py-3">

                                <p class="text-[11px] text-slate-500">
                                    Showing {{ $section['items']->count() }}
                                    {{ $section['items']->count() === 1 ? 'report' : 'reports' }}
                                </p>

                                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    {{ $section['type'] }} Records
                                </span>

                            </div>

                        </div>

                        {{-- MOBILE CARD VIEW --}}

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:hidden">

                            @foreach($section['items'] as $item)

                                @php
                                    $status = strtolower($item->status ?? 'pending');

                                    if (in_array($status, ['approved', 'completed', 'resolved', 'returned'])) {
                                        $statusClass = 'bg-emerald-50 text-emerald-700';
                                    } elseif ($status === 'rejected') {
                                        $statusClass = 'bg-rose-50 text-rose-700';
                                    } elseif ($status === 'pending') {
                                        $statusClass = 'bg-amber-50 text-amber-700';
                                    } else {
                                        $statusClass = 'bg-blue-50 text-blue-700';
                                    }

                                    $location = $item->{$section['location']} ?? null;
                                @endphp

                                <article class="item-card flex min-w-0 flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                                    <div>

                                        @if($item->image_url)

                                            <img
                                                src="{{ $item->image_url }}"
                                                alt="{{ $item->item_name }}"
                                                class="h-44 w-full border-b border-slate-100 object-cover sm:h-48"
                                                loading="lazy"
                                                onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                            >

                                            <div class="hidden h-44 w-full flex-col items-center justify-center border-b border-slate-100 bg-slate-50 text-slate-400 sm:h-48">

                                                <svg class="mb-2 h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.6"/>
                                                    <circle cx="8.5" cy="9" r="1.5" stroke-width="1.6"/>
                                                    <path d="m21 15-5-5L5 20" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>

                                                <span class="text-xs font-medium">Image Unavailable</span>

                                            </div>

                                        @else

                                            <div class="flex h-44 w-full flex-col items-center justify-center border-b border-slate-100 bg-slate-50 text-slate-400 sm:h-48">

                                                <svg class="mb-2 h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.6"/>
                                                    <circle cx="8.5" cy="9" r="1.5" stroke-width="1.6"/>
                                                    <path d="m21 15-5-5L5 20" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>

                                                <span class="text-xs font-medium">No Image Available</span>

                                            </div>

                                        @endif

                                        <div class="p-4 sm:p-5">

                                            <div class="mb-3 flex items-center justify-between gap-2">

                                                <span class="rounded-full border px-2.5 py-1 text-[11px] font-semibold {{ $section['badge'] }}">
                                                    {{ $section['type'] }}
                                                </span>

                                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                                    ID #{{ $item->id }}
                                                </span>

                                            </div>

                                            <h4 class="break-words text-base font-bold tracking-tight text-slate-900">
                                                {{ $item->item_name }}
                                            </h4>

                                            <div class="my-3 grid grid-cols-2 gap-2 rounded-xl border border-slate-100 bg-slate-50 p-3 text-xs">

                                                <p class="min-w-0 break-words">
                                                    <strong class="mb-1 block font-medium text-slate-400">
                                                        Category:
                                                    </strong>

                                                    <span class="text-slate-700">
                                                        {{ $item->category ?: 'Not specified' }}
                                                    </span>
                                                </p>

                                                <p class="min-w-0 break-words">
                                                    <strong class="mb-1 block font-medium text-slate-400">
                                                        Brand:
                                                    </strong>

                                                    <span class="text-slate-700">
                                                        {{ $item->brand ?: 'Not specified' }}
                                                    </span>
                                                </p>

                                            </div>

                                            <div class="mb-3 space-y-2 text-xs text-slate-600">

                                                <p class="break-words">
                                                    <strong class="font-medium text-slate-400">
                                                        {{ $section['type'] === 'Lost Item' ? 'Last Seen:' : 'Found Location:' }}
                                                    </strong>

                                                    {{ $location ?: 'Not specified' }}
                                                </p>

                                                <p>
                                                    <strong class="font-medium text-slate-400">
                                                        Date:
                                                    </strong>

                                                    {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('M d, Y') : 'Not specified' }}
                                                </p>

                                            </div>

                                            @if($item->description)
                                                <p class="mt-2 break-words rounded-xl border border-slate-100 bg-slate-50 p-3 text-xs text-slate-500 line-clamp-2">
                                                    {{ $item->description }}
                                                </p>
                                            @endif

                                            <div class="mt-4">

                                                <span class="text-[11px] font-semibold uppercase text-slate-400">
                                                    Status:
                                                </span>

                                                <span class="ml-1 inline-block rounded-full px-2.5 py-1 text-[10px] font-bold {{ $statusClass }}">
                                                    {{ ucfirst($status) }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="flex items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/50 px-4 py-3.5 text-xs sm:px-5">

                                        <span class="shrink-0 text-slate-400">
                                            Reported by
                                        </span>

                                        <span class="truncate font-bold text-slate-800">
                                            {{ $item->user?->name ?? 'Student' }}
                                        </span>

                                    </div>

                                </article>

                            @endforeach

                        </div>

                    @else

                        {{-- EMPTY STATE --}}

                        <div class="rounded-2xl border border-slate-200/80 bg-white p-8 text-center shadow-sm sm:p-12">

                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl {{ $section['title'] === 'Lost Items' ? 'bg-rose-50' : 'bg-emerald-50' }}">

                                @if($section['empty_icon'] === 'search')

                                    <svg class="h-7 w-7 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.8"/>
                                        <path d="m15.5 15.5 5 5" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>

                                @else

                                    <svg class="h-7 w-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="m4 7 8 4 8-4M12 11v10M8 5l8 4" stroke-width="1.8" stroke-linejoin="round"/>
                                    </svg>

                                @endif

                            </div>

                            <h4 class="text-base font-bold text-slate-800">
                                {{ $section['empty_title'] }}
                            </h4>

                            <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">
                                @if(!empty($search))
                                    {{ $section['empty_search'] }}
                                @else
                                    {{ $section['empty_default'] }}
                                @endif
                            </p>

                        </div>

                    @endif

                </section>

            @endforeach

            {{-- CAMPUS REPORTS OVERVIEW --}}

            <section class="mt-10 sm:mt-12">

                <div class="mb-5">
                    <h3 class="text-lg font-bold text-slate-900">
                        Campus Reports Overview
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Summary of the lost and found reports currently displayed.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    {{-- TOTAL REPORTS --}}

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center justify-between gap-3">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Total Reports
                                </p>

                                <h3 class="mt-2 text-3xl font-extrabold text-slate-900">
                                    {{ $totalItems ?? ($lostItems->count() + $foundItems->count()) }}
                                </h3>

                                <p class="mt-1 text-[11px] text-slate-400">
                                    All campus reports
                                </p>
                            </div>

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="m4 7 8 4 8-4M12 11v10" stroke-width="1.8" stroke-linejoin="round"/>
                                </svg>
                            </div>

                        </div>

                    </div>

                    {{-- LOST ITEMS --}}

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center justify-between gap-3">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Lost Items
                                </p>

                                <h3 class="mt-2 text-3xl font-extrabold text-rose-600">
                                    {{ $totalLostItems ?? $lostItems->count() }}
                                </h3>

                                <p class="mt-1 text-[11px] text-slate-400">
                                    Items reported missing
                                </p>
                            </div>

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose-50">
                                <svg class="h-6 w-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                    <path d="M12 7v5l3 2" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                        </div>

                    </div>

                    {{-- FOUND ITEMS --}}

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center justify-between gap-3">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Found Items
                                </p>

                                <h3 class="mt-2 text-3xl font-extrabold text-emerald-600">
                                    {{ $totalFoundItems ?? $foundItems->count() }}
                                </h3>

                                <p class="mt-1 text-[11px] text-slate-400">
                                    Items found on campus
                                </p>
                            </div>

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50">
                                <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                    <path d="m8 12 2.5 2.5L16 9" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                        </div>

                    </div>

                </div>

            </section>

            {{-- FOOTER --}}

            <footer class="mt-10 border-t border-slate-200 pt-6 text-center text-[11px] text-slate-400 sm:mt-12 sm:text-xs">

                <p class="font-semibold text-slate-500">
                    FindIT Student Portal
                </p>

                <p class="mt-1">
                    CampusTrace &copy; {{ date('Y') }}
                </p>

            </footer>

        </div>

    </main>

</div>

{{-- MOBILE SIDEBAR JAVASCRIPT --}}

<script>
    const mobileSidebar = document.getElementById('mobileSidebar');
    const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');
    const openMobileSidebarButton = document.getElementById('openMobileSidebar');

    function openMobileMenu() {
        if (!mobileSidebar || !mobileSidebarOverlay) return;

        closeHeaderDropdowns();

        mobileSidebar.classList.remove('closed');
        mobileSidebarOverlay.classList.remove('hidden');

        document.body.classList.add('overflow-hidden');

        mobileSidebar.setAttribute('aria-hidden', 'false');
        mobileSidebarOverlay.setAttribute('aria-hidden', 'false');

        if (openMobileSidebarButton) {
            openMobileSidebarButton.setAttribute('aria-expanded', 'true');
        }

        requestAnimationFrame(() => {
            mobileSidebarOverlay.classList.remove('opacity-0');
        });
    }

    function closeMobileMenu() {
        if (!mobileSidebar || !mobileSidebarOverlay) return;

        mobileSidebar.classList.add('closed');
        mobileSidebarOverlay.classList.add('opacity-0');

        document.body.classList.remove('overflow-hidden');

        mobileSidebar.setAttribute('aria-hidden', 'true');
        mobileSidebarOverlay.setAttribute('aria-hidden', 'true');

        if (openMobileSidebarButton) {
            openMobileSidebarButton.setAttribute('aria-expanded', 'false');
        }

        setTimeout(() => {
            if (mobileSidebar.classList.contains('closed')) {
                mobileSidebarOverlay.classList.add('hidden');
            }
        }, 300);
    }

    if (mobileSidebar) {
        mobileSidebar.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    if (mobileSidebarOverlay) {
        mobileSidebarOverlay.addEventListener('click', closeMobileMenu);
    }

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            closeMobileMenu();
            closeHeaderDropdowns();
        }
    });
</script>

{{-- HEADER DROPDOWNS --}}

<script>
    const notificationDropdown = document.getElementById('notificationDropdown');
    const profileDropdown = document.getElementById('profileDropdown');
    const notificationButton = document.getElementById('notificationButton');
    const profileButton = document.getElementById('profileButton');

    function closeHeaderDropdowns() {
        if (notificationDropdown) {
            notificationDropdown.classList.add('hidden');
        }

        if (profileDropdown) {
            profileDropdown.classList.add('hidden');
        }

        if (notificationButton) {
            notificationButton.setAttribute('aria-expanded', 'false');
        }

        if (profileButton) {
            profileButton.setAttribute('aria-expanded', 'false');
        }
    }

    function toggleNotificationDropdown() {
        if (!notificationDropdown || !notificationButton) return;

        const wasClosed = notificationDropdown.classList.contains('hidden');

        closeHeaderDropdowns();

        if (wasClosed) {
            notificationDropdown.classList.remove('hidden');
            notificationButton.setAttribute('aria-expanded', 'true');

            loadNotifications();
        }
    }

    function toggleProfileDropdown() {
        if (!profileDropdown || !profileButton) return;

        const wasClosed = profileDropdown.classList.contains('hidden');

        closeHeaderDropdowns();

        if (wasClosed) {
            profileDropdown.classList.remove('hidden');
            profileButton.setAttribute('aria-expanded', 'true');
        }
    }

    document.addEventListener('click', function(event) {

        if (
            notificationDropdown &&
            notificationButton &&
            !notificationDropdown.contains(event.target) &&
            !notificationButton.contains(event.target)
        ) {
            notificationDropdown.classList.add('hidden');
            notificationButton.setAttribute('aria-expanded', 'false');
        }

        if (
            profileDropdown &&
            profileButton &&
            !profileDropdown.contains(event.target) &&
            !profileButton.contains(event.target)
        ) {
            profileDropdown.classList.add('hidden');
            profileButton.setAttribute('aria-expanded', 'false');
        }

    });

    window.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeMobileMenu();
            closeHeaderDropdowns();
        }
    });
</script>

{{-- NOTIFICATION JAVASCRIPT --}}

<script>
    const studentUserId = @json(auth()->id());
    const notificationUrl = @json(url('/api/notifications'));
    const markReadUrl = @json(route('student.notifications.read', ['id' => '__ID__']));
    const csrfToken = @json(csrf_token());

    const studentNotificationsUrl = @json(route('student.notifications'));
    const studentMyReportsUrl = @json(route('student.my-reports'));
    const studentBrowseItemsUrl = @json(route('student.browse-items'));

    let notificationRequestRunning = false;

    function isNotificationUnread(notification) {
        const value = notification.is_read;

        return value === false ||
            value === 0 ||
            value === '0' ||
            value === null ||
            value === undefined;
    }

    function escapeNotificationText(value) {
        const element = document.createElement('div');
        element.textContent = String(value ?? '');
        return element.innerHTML;
    }

    function getNotificationArray(result) {
        if (Array.isArray(result)) {
            return result;
        }

        if (Array.isArray(result.notifications)) {
            return result.notifications;
        }

        if (Array.isArray(result.data)) {
            return result.data;
        }

        if (result.data && Array.isArray(result.data.data)) {
            return result.data.data;
        }

        if (result.notifications && Array.isArray(result.notifications.data)) {
            return result.notifications.data;
        }

        return [];
    }

    function updateNotificationBadge(notifications) {
        const badge = document.getElementById('notificationBadge');

        if (!badge) return;

        const unreadCount = notifications.filter(notification =>
            isNotificationUnread(notification)
        ).length;

        badge.textContent = unreadCount > 9 ? '9+' : unreadCount;
        badge.classList.toggle('hidden', unreadCount === 0);
        badge.classList.toggle('flex', unreadCount > 0);
    }

    function getNotificationDestination(notification) {

        if (notification.claim_schedule_id) {
            return studentMyReportsUrl +
                '?section=claims&claim_id=' +
                encodeURIComponent(notification.claim_schedule_id);
        }

        if (notification.verification_id) {
            return studentMyReportsUrl +
                '?section=verifications&verification_id=' +
                encodeURIComponent(notification.verification_id);
        }

        if (notification.lost_item_id) {
            return studentBrowseItemsUrl +
                '?type=lost&id=' +
                encodeURIComponent(notification.lost_item_id);
        }

        if (notification.found_item_id) {
            return studentBrowseItemsUrl +
                '?type=found&id=' +
                encodeURIComponent(notification.found_item_id);
        }

        return studentNotificationsUrl;
    }

    async function openNotification(notification) {

        const destination = getNotificationDestination(notification);

        if (notification.id && isNotificationUnread(notification)) {

            try {
                const response = await fetch(
                    markReadUrl.replace(
                        '__ID__',
                        encodeURIComponent(notification.id)
                    ),
                    {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                if (!response.ok) {
                    console.error(
                        'Unable to mark notification as read:',
                        response.status
                    );
                }

            } catch (error) {
                console.error(
                    'Unable to mark notification as read:',
                    error
                );
            }
        }

        window.location.href = destination;
    }

    function displayNotifications(notifications) {
        const notificationList = document.getElementById('notificationList');

        if (!notificationList) return;

        updateNotificationBadge(notifications);

        if (notifications.length === 0) {
            notificationList.innerHTML = `
                <div class="p-7 text-center">

                    <div class="mb-2 flex justify-center">
                        <svg class="h-8 w-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="M10 21h4" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <p class="text-xs font-bold text-slate-700">
                        No notifications yet
                    </p>

                    <p class="mt-1 text-[11px] text-slate-400">
                        You're all caught up.
                    </p>

                </div>
            `;

            return;
        }

        notificationList.innerHTML = '';

        notifications.slice(0, 6).forEach(notification => {

            const unread = isNotificationUnread(notification);

            const notificationElement = document.createElement('button');

            notificationElement.type = 'button';

            notificationElement.className =
                `w-full border-b border-slate-100 px-4 py-3 text-left transition cursor-pointer hover:bg-blue-50
                ${unread ? 'bg-blue-50/50' : 'bg-white'}`;

            notificationElement.setAttribute(
                'aria-label',
                'Open notification: ' + (notification.title || 'Notification')
            );

            notificationElement.innerHTML = `
                <div class="flex items-start gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-100">
                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="M10 21h4" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">

                        <div class="flex items-center justify-between gap-2">

                            <p class="break-words text-xs font-bold text-slate-800">
                                ${escapeNotificationText(notification.title || 'Notification')}
                            </p>

                            ${unread
                                ? '<span class="h-2 w-2 shrink-0 rounded-full bg-blue-600"></span>'
                                : ''
                            }

                        </div>

                        <p class="mt-1 break-words text-[11px] leading-relaxed text-slate-500">
                            ${escapeNotificationText(notification.message || '')}
                        </p>

                        <p class="mt-2 text-[10px] font-semibold text-blue-600">
                            Click to view details →
                        </p>

                    </div>

                </div>
            `;

            notificationElement.addEventListener('click', function() {
                openNotification(notification);
            });

            notificationList.appendChild(notificationElement);

        });
    }

    async function loadNotifications(showLoading = false) {
        const notificationList = document.getElementById('notificationList');
        const refreshButton = document.getElementById('refreshNotifications');

        if (!studentUserId || notificationRequestRunning || !notificationList) {
            return;
        }

        notificationRequestRunning = true;

        if (showLoading && refreshButton) {
            refreshButton.textContent = 'Loading...';
            refreshButton.disabled = true;
        }

        try {
            const response = await fetch(
                `${notificationUrl}?user_id=${encodeURIComponent(studentUserId)}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    cache: 'no-store'
                }
            );

            if (!response.ok) {
                throw new Error(
                    `Notification request failed: ${response.status}`
                );
            }

            const result = await response.json();
            const notifications = getNotificationArray(result);

            displayNotifications(notifications);

        } catch (error) {
            console.error('Notification loading failed:', error);

            notificationList.innerHTML = `
                <div class="p-6 text-center">

                    <div class="mb-2 flex justify-center">
                        <svg class="h-7 w-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 3 2.8 19a1.4 1.4 0 0 0 1.2 2h16a1.4 1.4 0 0 0 1.2-2L12 3Z" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="M12 9v4M12 17h.01" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <p class="text-xs font-semibold text-slate-700">
                        Unable to load notifications
                    </p>

                    <p class="mt-1 text-[11px] text-slate-400">
                        Please check your connection and try again.
                    </p>

                    <button
                        type="button"
                        onclick="loadNotifications(true)"
                        class="mt-3 text-xs font-bold text-blue-600 hover:text-blue-800"
                    >
                        Try Again
                    </button>

                </div>
            `;

        } finally {
            notificationRequestRunning = false;

            if (refreshButton) {
                refreshButton.textContent = 'Refresh';
                refreshButton.disabled = false;
            }
        }
    }

    async function markNotificationRead(id) {
        if (!id) {
            return;
        }

        try {
            const response = await fetch(
                markReadUrl.replace('__ID__', encodeURIComponent(id)),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            if (!response.ok) {
                throw new Error(
                    `Unable to mark notification as read: ${response.status}`
                );
            }

            await loadNotifications();

        } catch (error) {
            console.error('Unable to mark notification as read:', error);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadNotifications();
    });

    setInterval(function() {
        loadNotifications();
    }, 60000);
</script>

{{-- STUDENT ONLINE HEARTBEAT --}}

<script>
    const heartbeatUrl = @json(url('/api/user/heartbeat'));

    async function sendStudentHeartbeat() {
        if (!studentUserId) {
            return;
        }

        try {
            const response = await fetch(heartbeatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    user_id: studentUserId
                })
            });

            if (!response.ok) {
                throw new Error(
                    `Heartbeat request failed: ${response.status}`
                );
            }

        } catch (error) {
            console.error('Student heartbeat failed:', error);
        }
    }

    sendStudentHeartbeat();

    setInterval(sendStudentHeartbeat, 60000);
</script>

</body>
</html>
