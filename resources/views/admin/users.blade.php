<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>User Management | CampusTrace Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-transition { transition: transform .3s ease-in-out; }
        .modal-show { animation: modalFadeIn .2s ease-out; }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .table-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-scroll table { min-width: 1050px; }

        .dropdown-menu {
            transform-origin: top right;
            animation: dropdownIn .15s ease-out;
        }

        @keyframes dropdownIn {
            from { opacity: 0; transform: translateY(-5px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .profile-avatar {
            object-fit: cover;
            object-position: center;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

@php
    $currentAdmin = auth()->user();

    $isSuperAdmin = $isSuperAdmin
        ?? ($currentAdmin && $currentAdmin->role === 'super_admin');

    $adminProfilePicture = $currentAdmin?->profile_picture;
@endphp

<div class="min-h-screen">

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebarOverlay"
         class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm md:hidden"
         onclick="closeSidebar()"></div>

    <!-- SIDEBAR -->
    <aside id="adminSidebar"
           class="sidebar-transition fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-800 bg-slate-900 p-6 text-slate-300 md:translate-x-0">

        <!-- BRAND -->
        <div class="mb-9 flex items-center justify-between px-2">
            <div class="flex items-center gap-3">
                <div class="h-11 w-11 shrink-0">
                    <img src="{{ asset('images/campustrace-logo.png') }}"
                         alt="CampusTrace Logo"
                         class="h-full w-full object-contain">
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-white">
                        CampusTrace
                    </h1>
                    <p class="text-[10px] font-bold uppercase tracking-[.18em] text-slate-400">
                        Admin Portal
                    </p>
                </div>
            </div>

            <button type="button"
                    onclick="closeSidebar()"
                    class="rounded-lg p-2 text-slate-300 hover:bg-slate-800 hover:text-white md:hidden"
                    aria-label="Close navigation">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- NAVIGATION -->
        <div class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[.18em] text-slate-400">
            Main Menu
        </div>

        <nav class="flex-1 space-y-2 font-medium">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-400"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.verifications') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                <i class="fa-solid fa-shield-halved w-5 text-center text-slate-400"></i>
                <span>Verification Requests</span>
            </a>

            <a href="{{ route('admin.claim-schedules.index') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                <i class="fa-solid fa-calendar-check w-5 text-center text-slate-400"></i>
                <span>Claim Schedules</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-slate-950/30 transition hover:bg-blue-500">
                <i class="fa-solid fa-users w-5 text-center"></i>
                <span>User Management</span>
            </a>

        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="min-h-screen min-w-0 md:ml-72">

        <!-- HEADER -->
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 px-4 py-4 shadow-sm backdrop-blur sm:px-6 lg:px-10">

            <div class="flex items-center justify-between gap-4">

                <div class="flex min-w-0 items-center gap-3">

                    <button type="button"
                            onclick="openSidebar()"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 md:hidden"
                            aria-label="Open navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <div class="min-w-0">
                        <h2 class="truncate text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                            User Management
                        </h2>
                        <p class="mt-0.5 hidden text-xs text-slate-500 sm:block">
                            Manage accounts, monitor activity, and control user access.
                        </p>
                    </div>
                </div>

                <!-- HEADER ACTIONS -->
                <div class="flex shrink-0 items-center gap-2 sm:gap-3">

                    <!-- REFRESH -->
                    <button type="button"
                            onclick="window.location.reload()"
                            title="Refresh page"
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-100 hover:text-blue-600">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>

                    <!-- NOTIFICATIONS -->
                    <div class="relative">

                        <button type="button"
                                id="notificationButton"
                                onclick="toggleNotificationDropdown()"
                                class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-100 hover:text-blue-600"
                                aria-label="Notifications">
                            <i class="fa-regular fa-bell text-lg"></i>
                            <span id="notificationBadge"
                                  class="absolute right-2 top-2 hidden h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                        </button>

                        <div id="notificationDropdown"
                             class="dropdown-menu absolute right-0 top-12 z-50 hidden w-[min(360px,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">

                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">Notifications</h3>
                                    <p class="text-[11px] text-slate-400">Your latest admin updates</p>
                                </div>

                                <button type="button"
                                        onclick="markAllNotificationsRead()"
                                        class="text-xs font-bold text-blue-600 hover:text-blue-800">
                                    Mark all read
                                </button>
                            </div>

                            <div id="notificationList"
                                 class="custom-scrollbar max-h-80 overflow-y-auto">
                                <div class="px-5 py-8 text-center">
                                    <i class="fa-regular fa-bell mb-2 text-2xl text-slate-300"></i>
                                    <p class="text-xs text-slate-400">Loading notifications...</p>
                                </div>
                            </div>

                            <a href="{{ route('admin.notifications.index') }}"
                               class="block border-t border-slate-100 bg-slate-50 px-5 py-3 text-center text-xs font-bold text-blue-600 transition hover:bg-blue-50">
                                View all notifications
                            </a>
                        </div>
                    </div>

                    <!-- PROFILE DROPDOWN -->
                    <div class="relative">

                        <button type="button"
                                id="profileButton"
                                onclick="toggleProfileDropdown()"
                                class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white p-1.5 pr-2.5 transition hover:bg-slate-50">

                            @if($adminProfilePicture)
                                <img src="{{ $adminProfilePicture }}"
                                     alt="Administrator Profile"
                                     class="profile-avatar h-8 w-8 rounded-lg border border-slate-200"
                                     referrerpolicy="no-referrer"
                                     onerror="this.onerror=null; this.outerHTML='<div class=&quot;flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-sm font-extrabold text-blue-700&quot;>{{ strtoupper(substr($currentAdmin->name ?? 'A', 0, 1)) }}</div>';">
                            @else
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-sm font-extrabold text-blue-700">
                                    {{ strtoupper(substr($currentAdmin->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif

                            <div class="hidden text-left sm:block">
                                <p class="max-w-[120px] truncate text-xs font-bold text-slate-800">
                                    {{ $currentAdmin->name ?? 'Administrator' }}
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    {{ $isSuperAdmin ? 'Super Admin' : 'Administrator' }}
                                </p>
                            </div>

                            <i class="fa-solid fa-chevron-down ml-1 text-[10px] text-slate-400"></i>
                        </button>

                        <div id="profileDropdown"
                             class="dropdown-menu absolute right-0 top-12 z-50 hidden w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">

                            <div class="flex items-center gap-3 border-b border-slate-100 px-4 py-4">

                                @if($adminProfilePicture)
                                    <img src="{{ $adminProfilePicture }}"
                                         alt="Administrator Profile"
                                         class="profile-avatar h-12 w-12 shrink-0 rounded-xl border border-slate-200"
                                         referrerpolicy="no-referrer"
                                         onerror="this.onerror=null; this.outerHTML='<div class=&quot;flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg font-extrabold text-blue-700&quot;>{{ strtoupper(substr($currentAdmin->name ?? 'A', 0, 1)) }}</div>';">
                                @else
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg font-extrabold text-blue-700">
                                        {{ strtoupper(substr($currentAdmin->name ?? 'A', 0, 1)) }}
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-800">
                                        {{ $currentAdmin->name ?? 'Administrator' }}
                                    </p>
                                    <p class="truncate text-xs text-slate-400">
                                        {{ $currentAdmin->email ?? '' }}
                                    </p>
                                    <p class="mt-1 text-[10px] font-bold text-blue-600">
                                        {{ $isSuperAdmin ? 'Super Administrator' : 'Administrator' }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('admin.profile.edit') }}"
                               class="flex items-center gap-3 px-4 py-3 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-blue-600">
                                <i class="fa-solid fa-user-gear w-4"></i>
                                Edit Profile
                            </a>

                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-3 border-t border-slate-100 px-4 py-3 text-left text-sm text-rose-600 transition hover:bg-rose-50">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <section class="p-4 sm:p-6 lg:p-10">

            <!-- PAGE INTRODUCTION -->
            <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600">
                        <i class="fa-solid fa-users"></i>
                        Account Administration
                    </div>

                    <h3 class="text-xl font-extrabold text-slate-900 sm:text-2xl">
                        Registered Accounts
                    </h3>

                    <p class="mt-1 max-w-2xl text-sm text-slate-500">
                        Monitor registered accounts, check online activity, and manage account permissions.
                    </p>
                </div>

                <div class="w-fit rounded-xl border border-slate-200 bg-white px-4 py-2.5 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Administrator Access
                    </p>
                    <p class="mt-0.5 text-xs font-bold text-blue-700">
                        <i class="fa-solid fa-shield-halved mr-1"></i>
                        {{ $isSuperAdmin ? 'Super Administrator' : 'Administrator' }}
                    </p>
                </div>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 shadow-sm">
                    <i class="fa-solid fa-circle-check mt-0.5"></i>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if(session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-800 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-800 shadow-sm">
                    <p class="mb-2 text-sm font-bold">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                        Please correct the following errors:
                    </p>
                    <ul class="list-disc space-y-1 pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- SUMMARY CARDS -->
            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                <!-- TOTAL ACCOUNTS -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <i class="fa-solid fa-users text-lg"></i>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">All Users</span>
                    </div>
                    <p class="mt-5 text-xs font-semibold text-slate-500">Total Accounts</p>
                    <h3 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">
                        {{ $totalUsers }}
                    </h3>
                </div>

                <!-- ENABLED -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-user-check text-lg"></i>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Active</span>
                    </div>
                    <p class="mt-5 text-xs font-semibold text-slate-500">Enabled Accounts</p>
                    <h3 class="mt-1 text-3xl font-extrabold tracking-tight text-emerald-600">
                        {{ $enabledUsers }}
                    </h3>
                </div>

                <!-- DISABLED -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="h-11 w-11 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                            <i class="fa-solid fa-user-slash text-lg"></i>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-rose-600">Restricted</span>
                    </div>
                    <p class="mt-5 text-xs font-semibold text-slate-500">Disabled Accounts</p>
                    <h3 class="mt-1 text-3xl font-extrabold tracking-tight text-rose-600">
                        {{ $disabledUsers }}
                    </h3>
                </div>

                <!-- ONLINE -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="h-11 w-11 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <i class="fa-solid fa-signal text-lg"></i>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-indigo-600">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                            Live Activity
                        </span>
                    </div>
                    <p class="mt-5 text-xs font-semibold text-slate-500">Currently Online</p>
                    <h3 class="mt-1 text-3xl font-extrabold tracking-tight text-indigo-600">
                        {{ $onlineUsers }}
                    </h3>
                </div>
            </div>

            <!-- ACCOUNT TABLE -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <!-- TABLE HEADER -->
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <i class="fa-solid fa-address-book"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">
                                Account Directory
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Account information and access permissions
                            </p>
                        </div>
                    </div>

                    <span class="w-fit rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-600">
                        <i class="fa-solid fa-users mr-1.5 text-slate-400"></i>
                        {{ $users->total() }} accounts total
                    </span>
                </div>

                <!-- TABLE -->
                <div class="table-scroll custom-scrollbar">
                    <table class="w-full text-left text-sm">

                        <thead class="border-b border-slate-100 bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-6 py-4">User Information</th>
                                <th class="px-6 py-4">Student ID</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Activity</th>
                                <th class="px-6 py-4">Account Status</th>
                                <th class="px-6 py-4">Last Seen</th>
                                <th class="px-6 py-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                        @forelse($users as $user)

                            @php
                                $isOnline = $user->is_active
                                    && $user->last_seen_at
                                    && $user->last_seen_at->greaterThan(now()->subMinutes(2));

                                $disablingAdmin = $user->disablingAdmin;

                                $adminName = $disablingAdmin?->name
                                    ?: $user->disabled_by_name;

                                $adminEmail = $disablingAdmin?->email
                                    ?: $user->disabled_by_email;

                                $adminContact = $disablingAdmin?->contact_number
                                    ?: $user->disabled_by_contact_number;

                                $canManageStatus = $user->role === 'campus_user'
                                    || ($isSuperAdmin && $user->role === 'admin');

                                $canEdit = $isSuperAdmin
                                    && in_array($user->role, ['admin', 'campus_user'], true);

                                $canChangeRole = $isSuperAdmin
                                    && in_array($user->role, ['admin', 'campus_user'], true)
                                    && $user->id !== $currentAdmin?->id;

                                /*
                                 * SUPER ADMIN CAN DELETE:
                                 * Regular Admin and Student accounts.
                                 * Super Admin accounts are excluded.
                                 */
                                $canDelete = $isSuperAdmin
                                    && in_array($user->role, ['admin', 'campus_user'], true)
                                    && $user->id !== $currentAdmin?->id;
                            @endphp

                            <tr class="transition hover:bg-slate-50/80">

                                <!-- USER -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        @if($user->profile_picture)
                                            <img src="{{ $user->profile_picture }}"
                                                 alt="{{ $user->name }}"
                                                 class="profile-avatar h-10 w-10 shrink-0 rounded-full border border-slate-200"
                                                 loading="lazy">
                                        @else
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-extrabold text-slate-600">
                                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <p class="max-w-[190px] truncate font-bold text-slate-800">
                                                {{ $user->name }}
                                            </p>
                                            <p class="mt-1 max-w-[190px] truncate text-xs text-slate-400">
                                                {{ $user->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- STUDENT ID -->
                                <td class="px-6 py-4 text-xs font-semibold text-slate-600">
                                    {{ $user->student_id ?? 'N/A' }}
                                </td>

                                <!-- ROLE + CHANGE ROLE -->
                                <td class="px-6 py-4">

                                    @if($user->role === 'super_admin')
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full border border-violet-200 bg-violet-50 px-2.5 py-1 text-[11px] font-bold text-violet-700">
                                            <i class="fa-solid fa-star text-[9px]"></i>
                                            Super Admin
                                        </span>

                                    @elseif($user->role === 'admin')
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full border border-purple-200 bg-purple-50 px-2.5 py-1 text-[11px] font-bold text-purple-700">
                                            <i class="fa-solid fa-shield-halved text-[9px]"></i>
                                            Admin
                                        </span>

                                    @elseif($user->role === 'campus_user')
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-700">
                                            <i class="fa-solid fa-graduation-cap text-[9px]"></i>
                                            Student
                                        </span>

                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                                            {{ ucfirst($user->role ?? 'Unknown') }}
                                        </span>
                                    @endif

                                    <!-- SUPER ADMIN ROLE MANAGEMENT -->
                                    @if($canChangeRole)

                                        <form action="{{ route('admin.users.update-role', $user->id) }}"
                                              method="POST"
                                              class="mt-3 flex min-w-[150px] flex-col gap-2"
                                              onsubmit="return confirmRoleChange(this)">

                                            @csrf
                                            @method('PATCH')

                                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                                Change Account Role
                                            </label>

                                            <select name="role"
                                                    required
                                                    data-account-name="{{ $user->name }}"
                                                    data-current-role="{{ $user->role }}"
                                                    class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs font-semibold text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                                                @if($user->role === 'campus_user')
                                                    <option value="campus_user" selected>Student</option>
                                                    <option value="admin">Admin</option>
                                                    <option value="super_admin">Super Admin</option>

                                                @elseif($user->role === 'admin')
                                                    <option value="admin" selected>Admin</option>
                                                    <option value="super_admin">Super Admin</option>
                                                @endif

                                            </select>

                                            <button type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-3 py-2 text-[11px] font-bold text-white transition hover:bg-blue-700">
                                                <i class="fa-solid fa-user-shield"></i>
                                                Save Role
                                            </button>

                                        </form>

                                    @endif

                                </td>

                                <!-- ACTIVITY -->
                                <td class="px-6 py-4">

                                    @if($isOnline)
                                        <span class="inline-flex items-center gap-2 whitespace-nowrap text-xs font-bold text-emerald-600">
                                            <span class="relative flex h-2.5 w-2.5">
                                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span>
                                                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                            </span>
                                            Online
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 whitespace-nowrap text-xs font-semibold text-slate-400">
                                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                                            Offline
                                        </span>
                                    @endif

                                </td>

                                <!-- ACCOUNT STATUS -->
                                <td class="min-w-[270px] px-6 py-4">

                                    @if($user->is_active)

                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                            <i class="fa-solid fa-circle-check text-[9px]"></i>
                                            Enabled
                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700">
                                            <i class="fa-solid fa-ban text-[9px]"></i>
                                            Disabled
                                        </span>

                                        <!-- DISABLING ADMIN INFORMATION -->
                                        <div class="mt-3 rounded-xl border border-rose-100 bg-rose-50/70 p-3">

                                            <p class="mb-3 text-[10px] font-extrabold uppercase tracking-wider text-rose-700">
                                                <i class="fa-solid fa-shield-halved mr-1"></i>
                                                Account disabled by
                                            </p>

                                            <div class="space-y-3">

                                                <div class="flex items-start gap-2.5">
                                                    <i class="fa-solid fa-user mt-0.5 w-4 text-center text-xs text-rose-400"></i>
                                                    <div class="min-w-0">
                                                        <p class="text-[10px] font-semibold text-slate-500">Admin Name</p>
                                                        <p class="break-words text-xs font-bold text-slate-800">
                                                            {{ $adminName ?: 'Not available' }}
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex items-start gap-2.5">
                                                    <i class="fa-solid fa-envelope mt-0.5 w-4 text-center text-xs text-rose-400"></i>
                                                    <div class="min-w-0">
                                                        <p class="text-[10px] font-semibold text-slate-500">Admin Email</p>
                                                        <p class="break-all text-xs font-medium text-slate-700">
                                                            {{ $adminEmail ?: 'Not available' }}
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex items-start gap-2.5">
                                                    <i class="fa-solid fa-phone mt-0.5 w-4 text-center text-xs text-rose-400"></i>
                                                    <div class="min-w-0">
                                                        <p class="text-[10px] font-semibold text-slate-500">Contact Number</p>
                                                        <p class="break-words text-xs font-semibold text-slate-700">
                                                            {{ $adminContact ?: 'Not available' }}
                                                        </p>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    @endif
                                </td>

                                <!-- LAST SEEN -->
                                <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-500">

                                    @if($user->last_seen_at)
                                        <span class="font-semibold text-slate-600">
                                            {{ $user->last_seen_at->format('M d, Y') }}
                                        </span>
                                        <p class="mt-1 text-[10px] text-slate-400">
                                            {{ $user->last_seen_at->format('h:i A') }}
                                        </p>
                                    @else
                                        <span class="italic text-slate-400">Never</span>
                                    @endif

                                </td>

                                <!-- ACTIONS -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center justify-center gap-2">

                                        <!-- SUPER ADMIN EDIT -->
                                        @if($canEdit)
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                               class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-[11px] font-bold text-blue-700 transition hover:bg-blue-600 hover:text-white">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Edit
                                            </a>
                                        @endif

                                        <!-- ENABLE / DISABLE -->
                                        @if($canManageStatus)

                                            <form action="{{ route('admin.users.toggle-status', $user->id) }}"
                                                  method="POST"
                                                  data-account-name="{{ $user->name }}">
                                                @csrf
                                                @method('PATCH')

                                                @if($user->is_active)
                                                    <button type="button"
                                                            data-action="disable"
                                                            onclick="openAccountModal(this)"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[11px] font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                                                        <i class="fa-solid fa-ban"></i>
                                                        Disable
                                                    </button>
                                                @else
                                                    <button type="button"
                                                            data-action="enable"
                                                            onclick="openAccountModal(this)"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] font-bold text-emerald-600 transition hover:bg-emerald-600 hover:text-white">
                                                        <i class="fa-solid fa-check"></i>
                                                        Enable
                                                    </button>
                                                @endif
                                            </form>

                                        @endif

                                        <!-- DELETE ADMIN OR STUDENT: SUPER ADMIN ONLY -->
                                        @if($canDelete)

                                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                  method="POST"
                                                  data-account-name="{{ $user->name }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        data-action="delete"
                                                        onclick="openAccountModal(this)"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-[11px] font-bold text-slate-600 transition hover:border-red-600 hover:bg-red-600 hover:text-white">
                                                    <i class="fa-solid fa-trash"></i>
                                                    Delete
                                                </button>
                                            </form>

                                        @endif

                                        <!-- NO PERMISSION -->
                                        @if(!$canEdit && !$canManageStatus && !$canDelete)
                                            <span class="text-[11px] italic text-slate-400">
                                                No permission
                                            </span>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-users text-xl"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-700">No registered accounts found</p>
                                    <p class="mt-1 text-xs text-slate-400">There are currently no accounts to display.</p>
                                </td>
                            </tr>

                        @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- MOBILE TABLE HINT -->
                <div class="border-t border-slate-100 bg-slate-50 px-5 py-2.5 text-center text-[11px] text-slate-400 sm:hidden">
                    <i class="fa-solid fa-arrows-left-right mr-1"></i>
                    Swipe horizontally to view all account details.
                </div>

                <!-- PAGINATION -->
                <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                    {{ $users->links() }}
                </div>

            </div>

            <!-- PAGE FOOTER -->
            <div class="mt-6 flex flex-col items-center justify-between gap-2 text-[11px] text-slate-400 sm:flex-row">
                <p>© {{ date('Y') }} CampusTrace. All rights reserved.</p>
                <p>AI-Assisted Lost-and-Found Management System</p>
            </div>

        </section>
    </main>
</div>

<!-- ACCOUNT CONFIRMATION MODAL -->
<div id="accountModal"
     class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="accountModalTitle"
     onclick="if(event.target === this) closeAccountModal()">

    <div class="modal-show w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">

        <div class="p-6 text-center sm:p-7">

            <div id="accountModalIcon"
                 class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-100 text-3xl text-rose-600">
                <i class="fa-solid fa-ban"></i>
            </div>

            <h3 id="accountModalTitle" class="text-xl font-extrabold text-slate-900">
                Disable Account?
            </h3>

            <p id="accountModalDescription" class="mt-2 text-sm leading-relaxed text-slate-500">
                Are you sure you want to disable this account?
            </p>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="mb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                    Selected Account
                </p>
                <p id="accountModalName" class="break-words text-sm font-bold text-slate-800">
                    Account Name
                </p>
            </div>

            <div id="accountModalWarning"
                 class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-left text-xs leading-relaxed text-rose-700">
                <i class="fa-solid fa-circle-exclamation mr-1"></i>
                <span class="font-bold">Important:</span>
                Disabling this account will prevent the user from accessing CampusTrace / FindIT.
            </div>

        </div>

        <div class="flex gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:px-7">

            <button type="button"
                    onclick="closeAccountModal()"
                    class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-100">
                Cancel
            </button>

            <button type="button"
                    id="confirmAccountButton"
                    onclick="confirmAccountChange()"
                    class="flex-1 rounded-xl bg-rose-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-rose-600/20 transition hover:bg-rose-700">
                Yes, Disable
            </button>

        </div>
    </div>
</div>

<!-- PAGE SCRIPTS -->
<script>
    let selectedAccountForm = null;
    let selectedAccountAction = null;

    // ROLE CHANGE CONFIRMATION
    function confirmRoleChange(form) {
        const select = form.querySelector('select[name="role"]');

        if (!select) return false;

        const accountName = select.dataset.accountName || 'this account';
        const currentRole = select.dataset.currentRole;
        const newRole = select.value;

        if (currentRole === newRole) {
            alert('Please select a different role before saving.');
            return false;
        }

        const roleNames = {
            campus_user: 'Student',
            admin: 'Admin',
            super_admin: 'Super Admin'
        };

        const oldName = roleNames[currentRole] || currentRole;
        const newName = roleNames[newRole] || newRole;

        return confirm(
            'Change the role of ' + accountName +
            ' from ' + oldName + ' to ' + newName + '?\n\n' +
            'This will update the account permissions.'
        );
    }

    // MOBILE SIDEBAR
    function openSidebar() {
        document.getElementById('adminSidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeSidebar() {
        document.getElementById('adminSidebar').classList.add('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // ACCOUNT CONFIRMATION MODAL
    function openAccountModal(button) {
        selectedAccountForm = button.closest('form');

        if (!selectedAccountForm) return;

        selectedAccountAction = button.dataset.action;

        const modal = document.getElementById('accountModal');
        const icon = document.getElementById('accountModalIcon');
        const title = document.getElementById('accountModalTitle');
        const description = document.getElementById('accountModalDescription');
        const name = document.getElementById('accountModalName');
        const warning = document.getElementById('accountModalWarning');
        const confirmButton = document.getElementById('confirmAccountButton');

        name.textContent = selectedAccountForm.dataset.accountName || 'Selected Account';
        confirmButton.disabled = false;

        const configurations = {

            disable: {
                icon: '<i class="fa-solid fa-ban"></i>',
                iconClass: 'bg-rose-100 text-rose-600',
                title: 'Disable Account?',
                description: 'Are you sure you want to disable this account?',
                warningClass: 'border-rose-200 bg-rose-50 text-rose-700',
                warning: '<i class="fa-solid fa-circle-exclamation mr-1"></i><strong>Important:</strong> Disabling this account will prevent the user from accessing CampusTrace / FindIT. The user will need to contact the administrator for assistance.',
                button: 'Yes, Disable',
                buttonClass: 'bg-rose-600 hover:bg-rose-700'
            },

            enable: {
                icon: '<i class="fa-solid fa-user-check"></i>',
                iconClass: 'bg-emerald-100 text-emerald-600',
                title: 'Enable Account?',
                description: 'Are you sure you want to enable this account again?',
                warningClass: 'border-emerald-200 bg-emerald-50 text-emerald-700',
                warning: '<i class="fa-solid fa-circle-check mr-1"></i><strong>Account Access:</strong> Enabling this account will allow the user to access CampusTrace / FindIT again.',
                button: 'Yes, Enable',
                buttonClass: 'bg-emerald-600 hover:bg-emerald-700'
            },

            delete: {
                icon: '<i class="fa-solid fa-trash-can"></i>',
                iconClass: 'bg-red-100 text-red-600',
                title: 'Delete Account Permanently?',
                description: 'Are you sure you want to permanently delete this account?',
                warningClass: 'border-red-200 bg-red-50 text-red-700',
                warning: '<i class="fa-solid fa-triangle-exclamation mr-1"></i><strong>Warning:</strong> This action cannot be undone. Make sure the backend preserves related reports, claims, and verification history before deleting the account.',
                button: 'Yes, Delete Permanently',
                buttonClass: 'bg-red-600 hover:bg-red-700'
            }

        };

        const config = configurations[selectedAccountAction];

        if (!config) return;

        icon.innerHTML = config.icon;
        icon.className = 'mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl text-3xl ' + config.iconClass;

        title.textContent = config.title;
        description.textContent = config.description;

        warning.className = 'mt-4 rounded-xl border p-3 text-left text-xs leading-relaxed ' + config.warningClass;
        warning.innerHTML = config.warning;

        confirmButton.textContent = config.button;
        confirmButton.className = 'flex-1 rounded-xl px-4 py-3 text-sm font-bold text-white shadow-lg transition ' + config.buttonClass;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAccountModal() {
        const modal = document.getElementById('accountModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        selectedAccountForm = null;
        selectedAccountAction = null;

        const confirmButton = document.getElementById('confirmAccountButton');

        confirmButton.disabled = false;
        confirmButton.textContent = 'Confirm';
        confirmButton.classList.remove('cursor-not-allowed', 'opacity-60');
    }

    function confirmAccountChange() {
        if (!selectedAccountForm || !selectedAccountAction) return;

        const form = selectedAccountForm;
        const confirmButton = document.getElementById('confirmAccountButton');

        confirmButton.disabled = true;
        confirmButton.textContent = 'Processing...';
        confirmButton.classList.add('cursor-not-allowed', 'opacity-60');

        form.querySelectorAll('button').forEach(button => {
            button.disabled = true;
        });

        form.submit();
    }

    // PROFILE DROPDOWN
    function toggleProfileDropdown() {
        const dropdown = document.getElementById('profileDropdown');

        dropdown.classList.toggle('hidden');

        document.getElementById('notificationDropdown').classList.add('hidden');
    }

    // NOTIFICATION DROPDOWN
    function toggleNotificationDropdown() {
        const dropdown = document.getElementById('notificationDropdown');

        dropdown.classList.toggle('hidden');

        document.getElementById('profileDropdown').classList.add('hidden');

        if (!dropdown.classList.contains('hidden')) {
            loadNotifications();
        }
    }

    function loadNotifications() {
        fetch("{{ route('admin.notifications.latest') }}", {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Unable to load notifications');
            return response.json();
        })
        .then(data => {
            const notifications = Array.isArray(data)
                ? data
                : (data.notifications || data.data || []);

            renderNotifications(notifications);
        })
        .catch(() => {
            document.getElementById('notificationList').innerHTML = `
                <div class="px-5 py-8 text-center">
                    <i class="fa-solid fa-circle-exclamation mb-2 text-xl text-rose-400"></i>
                    <p class="text-xs text-slate-400">Unable to load notifications.</p>
                </div>
            `;
        });
    }

    function renderNotifications(notifications) {
        const list = document.getElementById('notificationList');
        const badge = document.getElementById('notificationBadge');

        const unreadCount = notifications.filter(notification =>
            !notification.is_read
        ).length;

        badge.classList.toggle('hidden', unreadCount === 0);

        if (!notifications.length) {
            list.innerHTML = `
                <div class="px-5 py-8 text-center">
                    <i class="fa-regular fa-bell-slash mb-2 text-2xl text-slate-300"></i>
                    <p class="text-xs font-semibold text-slate-500">No notifications yet</p>
                    <p class="mt-1 text-[11px] text-slate-400">You're all caught up.</p>
                </div>
            `;
            return;
        }

        list.innerHTML = notifications.map(notification => {
            const title = escapeHtml(notification.title || 'Notification');
            const message = escapeHtml(notification.message || '');
            const id = Number(notification.id);

            const readClass = notification.is_read
                ? 'bg-white'
                : 'bg-blue-50/60';

            return `
                <div class="border-b border-slate-100 px-4 py-3 ${readClass}">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                            <i class="fa-solid fa-bell text-xs"></i>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-800">${title}</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-slate-500">${message}</p>

                            <div class="mt-2 flex items-center justify-between gap-2">
                                <span class="text-[10px] text-slate-400">
                                    ${escapeHtml(notification.created_at || '')}
                                </span>

                                ${!notification.is_read && id ? `
                                    <button type="button"
                                            onclick="markNotificationRead(${id}, this)"
                                            class="text-[10px] font-bold text-blue-600 hover:text-blue-800">
                                        Mark read
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function markNotificationRead(id, button) {
        fetch(`/admin/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Request failed');

            if (button) {
                loadNotifications();
            }
        })
        .catch(error => console.error(error));
    }

    function markAllNotificationsRead() {
        fetch("{{ route('admin.notifications.read-all') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Request failed');
            loadNotifications();
        })
        .catch(error => console.error(error));
    }

    // KEYBOARD AND OUTSIDE CLICK SUPPORT
    document.addEventListener('click', function(event) {
        const notificationDropdown = document.getElementById('notificationDropdown');
        const notificationButton = document.getElementById('notificationButton');

        const profileDropdown = document.getElementById('profileDropdown');
        const profileButton = document.getElementById('profileButton');

        if (!notificationDropdown.contains(event.target) &&
            !notificationButton.contains(event.target)) {
            notificationDropdown.classList.add('hidden');
        }

        if (!profileDropdown.contains(event.target) &&
            !profileButton.contains(event.target)) {
            profileDropdown.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeAccountModal();
            closeSidebar();

            document.getElementById('notificationDropdown').classList.add('hidden');
            document.getElementById('profileDropdown').classList.add('hidden');
        }
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            closeSidebar();
        }
    });

    // INITIAL NOTIFICATION COUNT AND PERIODIC REFRESH
    document.addEventListener('DOMContentLoaded', function() {
        loadNotifications();
        setInterval(loadNotifications, 30000);
    });
</script>

</body>
</html>
