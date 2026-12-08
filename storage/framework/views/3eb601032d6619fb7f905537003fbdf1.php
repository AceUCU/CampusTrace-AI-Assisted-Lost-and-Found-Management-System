
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>CampusTrace Admin Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .sidebar {
            transition: transform .3s ease;
        }

        .modal-backdrop {
            background: rgba(15, 23, 42, .65);
            backdrop-filter: blur(4px);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

        @media (max-width: 767px) {
            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 60;
                width: 280px;
                transform: translateX(-100%);
            }

            .sidebar.sidebar-open {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

<?php
    $currentAdmin = auth()->user();

    $isSuperAdmin = $currentAdmin->role === 'super_admin';

    $adminRoleLabel = $isSuperAdmin
        ? 'Super Administrator'
        : 'Administrator';

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ANALYTICS
    |--------------------------------------------------------------------------
    */

    $analyticsLostItems = \App\Models\LostItem::count();
    $analyticsFoundItems = \App\Models\FoundItem::count();

    $analyticsTotalItems = $analyticsLostItems + $analyticsFoundItems;

    $lostPercentage = $analyticsTotalItems > 0
        ? round(($analyticsLostItems / $analyticsTotalItems) * 100, 1)
        : 0;

    $foundPercentage = $analyticsTotalItems > 0
        ? round(($analyticsFoundItems / $analyticsTotalItems) * 100, 1)
        : 0;

    $analyticsTotalUsers = \App\Models\User::count();

    $analyticsActiveUsers = \App\Models\User::where('is_active', true)->count();

    $analyticsDisabledUsers = \App\Models\User::where('is_active', false)->count();

    $activePercentage = $analyticsTotalUsers > 0
        ? round(($analyticsActiveUsers / $analyticsTotalUsers) * 100, 1)
        : 0;

    $disabledPercentage = $analyticsTotalUsers > 0
        ? round(($analyticsDisabledUsers / $analyticsTotalUsers) * 100, 1)
        : 0;
?>

<div class="min-h-screen flex">

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebarOverlay"
         class="hidden fixed inset-0 bg-slate-950/60 z-50 md:hidden">
    </div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="sidebar w-72 bg-slate-900 text-slate-300 p-5 hidden md:flex flex-col border-r border-slate-800">

        <!-- BRAND -->
        <div class="flex items-center gap-3 px-2 mb-9 mt-2">
            <div class="w-11 h-11 shrink-0">
                <img
                    src="<?php echo e(asset('images/campustrace-logo.png')); ?>"
                    alt="CampusTrace Logo"
                    class="w-full h-full object-contain"
                >
            </div>

            <div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">
                    CampusTrace
                </h1>
                <p class="text-[10px] text-blue-400 font-bold tracking-[2px] uppercase">
                    Admin Portal
                </p>
            </div>

            <button id="closeSidebar"
                    type="button"
                    class="md:hidden ml-auto text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- NAVIGATION -->
        <div class="mb-3 px-4 text-[10px] uppercase tracking-[2px] font-bold text-slate-500">
            Main Menu
        </div>

        <nav class="space-y-1.5 text-sm font-semibold">

            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-900/30">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                Dashboard
            </a>

            <a href="<?php echo e(route('admin.verifications')); ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-shield-halved w-5 text-center"></i>
                Verification Requests
            </a>

            <a href="<?php echo e(route('admin.claim-schedules.index')); ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                Claim Schedules
            </a>

            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-users w-5 text-center"></i>
                User Management
            </a>

        </nav>

        <!-- ACCOUNT ROLE -->
        <div class="mt-auto pt-6">
            <div class="rounded-2xl p-4
                <?php echo e($isSuperAdmin
                    ? 'bg-purple-500/10 border border-purple-400/20'
                    : 'bg-blue-500/10 border border-blue-400/20'); ?>">

                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid <?php echo e($isSuperAdmin ? 'fa-shield-halved text-purple-300' : 'fa-user-shield text-blue-300'); ?>"></i>

                    <p class="text-[10px] font-extrabold uppercase tracking-wider
                        <?php echo e($isSuperAdmin ? 'text-purple-300' : 'text-blue-300'); ?>">
                        Account Role
                    </p>
                </div>

                <p class="text-sm font-bold text-white">
                    <?php echo e($adminRoleLabel); ?>

                </p>

                <p class="text-[10px] text-slate-400 mt-1">
                    CampusTrace Administration
                </p>
            </div>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-10 overflow-y-auto">

        <!-- HEADER -->
        <header class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8 pb-6 border-b border-slate-200">

            <div class="flex items-start gap-3">

                <button id="openSidebar"
                        type="button"
                        class="md:hidden mt-1 w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">
                        CampusTrace Administration
                    </p>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Dashboard Overview
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Monitor campus lost-and-found reports and activities.
                    </p>
                </div>

            </div>

            <!-- HEADER ACTIONS -->
            <div class="flex items-center justify-between sm:justify-end gap-3">

                <!-- NOTIFICATIONS -->
                <div class="relative">

                    <button id="notificationButton"
                            type="button"
                            aria-expanded="false"
                            aria-controls="notificationPanel"
                            class="relative flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 sm:px-4 py-2.5 text-slate-700 hover:bg-slate-50 shadow-sm transition">

                        <i class="fa-regular fa-bell text-lg"></i>

                        <span class="font-semibold text-sm hidden sm:inline">
                            Notifications
                        </span>

                        <span id="unreadCount"
                              class="hidden absolute -top-1.5 -right-1.5 bg-rose-600 text-white text-[10px] font-bold rounded-full min-w-5 h-5 px-1 items-center justify-center shadow-sm">
                            0
                        </span>
                    </button>

                    <!-- NOTIFICATION DROPDOWN -->
                    <div id="notificationPanel"
                         class="hidden absolute right-0 mt-3 w-[min(90vw,380px)] bg-white rounded-2xl shadow-xl border border-slate-200 p-4 z-50">

                        <div class="flex justify-between items-center gap-3 mb-4 pb-3 border-b border-slate-100">

                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm">
                                    Notifications
                                </h3>
                                <p class="text-[11px] text-slate-500">
                                    Your latest CampusTrace updates
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <a href="<?php echo e(route('admin.notifications.index')); ?>"
                                   class="text-[11px] font-bold text-blue-600 hover:text-blue-800">
                                    View All
                                </a>

                                <button id="markAllReadButton"
                                        type="button"
                                        class="text-[11px] font-bold text-slate-500 hover:text-slate-900">
                                    Mark all read
                                </button>
                            </div>

                        </div>

                        <div id="notificationList"
                             class="space-y-2.5 max-h-80 overflow-y-auto custom-scrollbar pr-1">

                            <p class="text-center text-slate-400 py-6 text-xs">
                                Loading notifications...
                            </p>

                        </div>
                    </div>
                </div>

                <!-- PROFILE DROPDOWN -->
                <div class="relative" id="profileDropdownContainer">

                    <button id="profileButton"
                            type="button"
                            aria-expanded="false"
                            aria-controls="profileMenu"
                            class="flex items-center gap-2 sm:gap-3 bg-white border border-slate-200 px-2 sm:px-3 py-2 rounded-xl shadow-sm hover:bg-slate-50 transition">

                        <?php if($currentAdmin->profile_picture): ?>
                            <img src="<?php echo e($currentAdmin->profile_picture); ?>"
                                 alt="Admin Profile"
                                 class="w-9 h-9 rounded-full object-cover border border-slate-200">
                        <?php else: ?>
                            <div class="w-9 h-9 rounded-full
                                <?php echo e($isSuperAdmin ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'); ?>

                                font-extrabold flex items-center justify-center text-sm">
                                <?php echo e(strtoupper(substr($currentAdmin->name, 0, 1))); ?>

                            </div>
                        <?php endif; ?>

                        <div class="text-left hidden sm:block">
                            <p class="text-[9px] uppercase font-extrabold tracking-wider
                                <?php echo e($isSuperAdmin ? 'text-purple-600' : 'text-slate-400'); ?>">
                                <?php echo e($adminRoleLabel); ?>

                            </p>

                            <p class="font-bold text-xs text-slate-800 max-w-32 truncate">
                                <?php echo e($currentAdmin->name); ?>

                            </p>
                        </div>

                        <i id="profileArrow"
                           class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform"></i>

                    </button>

                    <!-- PROFILE MENU -->
                    <div id="profileMenu"
                         class="hidden absolute right-0 mt-3 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">

                        <div class="px-5 py-4 border-b border-slate-100">

                            <p class="font-extrabold text-slate-900 text-sm">
                                <?php echo e($currentAdmin->name); ?>

                            </p>

                            <p class="text-xs text-slate-500 mt-1 break-all">
                                <?php echo e($currentAdmin->email); ?>

                            </p>

                            <span class="inline-flex items-center gap-1.5 mt-3 px-2.5 py-1
                                <?php echo e($isSuperAdmin ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-blue-50 text-blue-700 border-blue-200'); ?>

                                border text-[10px] font-extrabold uppercase rounded-full">

                                <i class="fa-solid <?php echo e($isSuperAdmin ? 'fa-shield-halved' : 'fa-user-shield'); ?>"></i>
                                <?php echo e($adminRoleLabel); ?>


                            </span>
                        </div>

                        <div class="p-2">

                            <a href="<?php echo e(route('admin.profile.edit')); ?>"
                               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition">
                                <i class="fa-regular fa-user w-5"></i>
                                <span class="font-semibold">Edit Profile</span>
                            </a>

                            <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                                <?php echo csrf_field(); ?>

                                <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-rose-600 hover:bg-rose-50 transition">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-5"></i>
                                    <span class="font-semibold">Logout</span>
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- WELCOME MESSAGE -->
        <section class="mb-7">
            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 rounded-2xl p-5 sm:p-7 text-white shadow-lg shadow-blue-900/10">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <p class="text-blue-100 text-xs font-semibold mb-1">
                            Welcome back,
                        </p>

                        <h3 class="text-xl sm:text-2xl font-extrabold">
                            <?php echo e($currentAdmin->name); ?>

                        </h3>

                        <p class="text-blue-100 text-xs sm:text-sm mt-2 max-w-xl">
                            Here's an overview of the latest lost-and-found activities and account statistics across your campus.
                        </p>
                    </div>

                    <div class="hidden sm:flex w-14 h-14 rounded-2xl bg-white/15 items-center justify-center">
                        <i class="fa-solid fa-chart-line text-2xl"></i>
                    </div>

                </div>
            </div>
        </section>

        <!-- STATISTICS -->
        <section class="mb-8">

            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">
                        System Statistics
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Current overview of CampusTrace
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                <!-- TOTAL ITEMS -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Total Items
                            </p>
                            <h3 class="text-3xl font-extrabold text-slate-900 mt-3">
                                <?php echo e($totalItems ?? 0); ?>

                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="fa-solid fa-boxes-stacked text-xl"></i>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-3">
                        All lost and found reports
                    </p>
                </div>

                <!-- PENDING CLAIMS -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Pending Claims
                            </p>
                            <h3 class="text-3xl font-extrabold text-rose-600 mt-3">
                                <?php echo e($pendingClaims ?? 0); ?>

                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <i class="fa-solid fa-clock text-xl"></i>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-3">
                        Claims awaiting action
                    </p>
                </div>

                <!-- FOUND ITEMS -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Found Items
                            </p>
                            <h3 class="text-3xl font-extrabold text-emerald-600 mt-3">
                                <?php echo e($foundItems ?? 0); ?>

                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-box-open text-xl"></i>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-3">
                        Items reported as found
                    </p>
                </div>

                <!-- ACTIVE USERS -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Active Users
                            </p>
                            <h3 class="text-3xl font-extrabold text-purple-600 mt-3">
                                <?php echo e($analyticsActiveUsers); ?>

                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-3">
                        Active student and administrator accounts
                    </p>
                </div>

                <!-- NEW REPORTS -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                New Reports
                            </p>
                            <h3 class="text-3xl font-extrabold text-amber-600 mt-3">
                                <?php echo e($newReports ?? 0); ?>

                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fa-solid fa-file-circle-plus text-xl"></i>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-3">
                        Reports submitted in the last 7 days
                    </p>
                </div>

                <!-- PENDING VERIFICATIONS -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Pending Verifications
                            </p>
                            <h3 class="text-3xl font-extrabold text-yellow-600 mt-3">
                                <?php echo e($pendingVerifications ?? 0); ?>

                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center">
                            <i class="fa-solid fa-shield-halved text-xl"></i>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-3">
                        Requests awaiting verification
                    </p>
                </div>

            </div>
        </section>

        <!-- ITEMS AND ANALYTICS -->
        <section class="grid grid-cols-1 2xl:grid-cols-5 gap-6">

            <!-- COMBINED ITEMS TABLE -->
            <div class="2xl:col-span-3 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100">

                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">
                            Recent Items
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Latest lost and found reports in one place
                        </p>
                    </div>

                    <div class="flex items-center gap-2">

                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                            <?php echo e(count($recentItems ?? [])); ?> Recent
                        </span>

                        <a href="<?php echo e(route('admin.lost-items')); ?>"
                           class="inline-flex items-center gap-2 text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-2 rounded-lg transition">
                            View All Items
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>

                    </div>
                </div>

                <div class="overflow-x-auto custom-scrollbar">

                    <table class="w-full text-left min-w-[620px]">

                        <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 font-extrabold">
                            <tr>
                                <th class="px-5 py-4">Item</th>
                                <th class="px-5 py-4">Type</th>
                                <th class="px-5 py-4">Reported By</th>
                                <th class="px-5 py-4">Date</th>
                                <th class="px-5 py-4 text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            <?php $__empty_1 = true; $__currentLoopData = $recentItems ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                <?php
                                    $itemType = $item->dashboard_type ?? 'Item';

                                    $itemLocation = strtolower($itemType) === 'lost'
                                        ? ($item->last_seen_location ?? 'Not specified')
                                        : ($item->found_location ?? 'Not specified');

                                    $itemStatus = $item->status ?? 'Pending';

                                    $itemDate = $item->date ?? $item->created_at;

                                    $reporterName = data_get($item, 'reporter_name')
                                        ?? data_get($item, 'user.name')
                                        ?? 'Unknown User';
                                ?>

                                <tr class="hover:bg-slate-50 transition">

                                    <!-- ITEM NAME AND IMAGE -->
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">

                                            <?php if(!empty($item->image_url)): ?>
                                                <img
                                                    src="<?php echo e($item->image_url); ?>"
                                                    alt="<?php echo e($item->item_name ?? $item->name ?? 'Item image'); ?>"
                                                    loading="lazy"
                                                    class="w-10 h-10 rounded-xl object-cover shrink-0 border border-slate-200 bg-slate-100"
                                                    onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                                >

                                                <div class="hidden w-10 h-10 rounded-xl bg-slate-100 text-slate-500 items-center justify-center shrink-0">
                                                    <i class="fa-solid fa-box"></i>
                                                </div>
                                            <?php else: ?>
                                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                                                    <i class="fa-solid fa-box"></i>
                                                </div>
                                            <?php endif; ?>

                                            <div class="min-w-0">
                                                <p class="font-bold text-xs text-slate-800 truncate max-w-44">
                                                    <?php echo e($item->item_name ?? $item->name ?? 'Unknown Item'); ?>

                                                </p>

                                                <p class="text-[10px] text-slate-400 mt-1 truncate max-w-44">
                                                    <?php echo e($item->category ?? 'Uncategorized'); ?>

                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    <!-- LOST / FOUND TYPE -->
                                    <td class="px-5 py-4">

                                        <?php if(strtolower($itemType) === 'lost'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-100 text-[10px] font-bold">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                                Lost
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold">
                                                <i class="fa-solid fa-box-open"></i>
                                                Found
                                            </span>
                                        <?php endif; ?>

                                    </td>

                                    <!-- REPORTER -->
                                    <td class="px-5 py-4">
                                        <p class="text-xs font-semibold text-slate-700">
                                            <?php echo e($reporterName); ?>

                                        </p>
                                    </td>

                                    <!-- DATE -->
                                    <td class="px-5 py-4">
                                        <p class="text-xs text-slate-500 whitespace-nowrap">
                                            <?php echo e($itemDate ? \Illuminate\Support\Carbon::parse($itemDate)->format('M j, Y') : '—'); ?>

                                        </p>
                                    </td>

                                    <!-- VIEW DETAILS -->
                                    <td class="px-5 py-4 text-right">

                                        <button
                                            type="button"
                                            class="view-item-button inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-[11px] font-bold transition"

                                            data-name="<?php echo e($item->item_name ?? $item->name ?? 'Unknown Item'); ?>"
                                            data-type="<?php echo e($itemType); ?>"
                                            data-category="<?php echo e($item->category ?? 'Not specified'); ?>"
                                            data-brand="<?php echo e($item->brand ?? 'Not specified'); ?>"
                                            data-location="<?php echo e($itemLocation); ?>"
                                            data-date="<?php echo e($itemDate ? \Illuminate\Support\Carbon::parse($itemDate)->format('F j, Y') : 'Not specified'); ?>"
                                            data-description="<?php echo e($item->description ?? 'No description provided.'); ?>"
                                            data-image="<?php echo e($item->image_url ?? ''); ?>"
                                            data-reporter="<?php echo e($reporterName); ?>"
                                            data-status="<?php echo e($itemStatus); ?>"
                                        >
                                            <i class="fa-regular fa-eye"></i>
                                            View Details
                                        </button>

                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-box-open text-xl"></i>
                                        </div>

                                        <p class="font-bold text-sm text-slate-700">
                                            No items yet
                                        </p>

                                        <p class="text-xs text-slate-400 mt-1">
                                            Lost and found reports will appear here.
                                        </p>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/70">
                    <p class="text-[10px] text-slate-400">
                        Showing the latest <?php echo e(count($recentItems ?? [])); ?> reports.
                    </p>
                </div>

            </div>

            <!-- ANALYTICS -->
            <div class="2xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">

                <div class="mb-6">
                    <h3 class="text-base font-extrabold text-slate-900">
                        Analytics Overview
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Report and account distribution
                    </p>
                </div>

                <!-- REPORTED ITEMS -->
                <div class="mb-7">

                    <div class="flex items-center justify-between gap-3 mb-5">
                        <div>
                            <h4 class="font-bold text-sm text-slate-800">
                                Reported Items
                            </h4>
                            <p class="text-[11px] text-slate-400 mt-1">
                                Lost and found distribution
                            </p>
                        </div>

                        <span class="text-[10px] font-extrabold text-blue-700 bg-blue-50 px-3 py-2 rounded-lg whitespace-nowrap">
                            <?php echo e($analyticsTotalItems); ?> Total
                        </span>
                    </div>

                    <!-- LOST -->
                    <div class="mb-5">

                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                <span class="text-xs font-semibold text-slate-700">Lost Items</span>
                            </div>

                            <div class="text-right">
                                <span class="text-xs font-extrabold text-slate-900">
                                    <?php echo e(number_format($lostPercentage, 1)); ?>%
                                </span>
                                <span class="text-[10px] text-slate-400 ml-1">
                                    (<?php echo e($analyticsLostItems); ?>)
                                </span>
                            </div>
                        </div>

                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-500"
                                 style="width: <?php echo e($lostPercentage); ?>%">
                            </div>
                        </div>

                    </div>

                    <!-- FOUND -->
                    <div>

                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-semibold text-slate-700">Found Items</span>
                            </div>

                            <div class="text-right">
                                <span class="text-xs font-extrabold text-slate-900">
                                    <?php echo e(number_format($foundPercentage, 1)); ?>%
                                </span>
                                <span class="text-[10px] text-slate-400 ml-1">
                                    (<?php echo e($analyticsFoundItems); ?>)
                                </span>
                            </div>
                        </div>

                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-500"
                                 style="width: <?php echo e($foundPercentage); ?>%">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="border-t border-slate-100 my-6"></div>

                <!-- USER STATISTICS -->
                <div>

                    <div class="flex items-center justify-between gap-3 mb-5">
                        <div>
                            <h4 class="font-bold text-sm text-slate-800">
                                User Statistics
                            </h4>
                            <p class="text-[11px] text-slate-400 mt-1">
                                Active and disabled accounts
                            </p>
                        </div>

                        <span class="text-[10px] font-extrabold text-purple-700 bg-purple-50 px-3 py-2 rounded-lg whitespace-nowrap">
                            <?php echo e($analyticsTotalUsers); ?> Total
                        </span>
                    </div>

                    <!-- ACTIVE ACCOUNTS -->
                    <div class="mb-5">

                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                                <span class="text-xs font-semibold text-slate-700">Active Accounts</span>
                            </div>

                            <div class="text-right">
                                <span class="text-xs font-extrabold text-slate-900">
                                    <?php echo e(number_format($activePercentage, 1)); ?>%
                                </span>
                                <span class="text-[10px] text-slate-400 ml-1">
                                    (<?php echo e($analyticsActiveUsers); ?>)
                                </span>
                            </div>
                        </div>

                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-purple-500 h-2.5 rounded-full transition-all duration-500"
                                 style="width: <?php echo e($activePercentage); ?>%">
                            </div>
                        </div>

                    </div>

                    <!-- DISABLED ACCOUNTS -->
                    <div>

                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                <span class="text-xs font-semibold text-slate-700">Disabled Accounts</span>
                            </div>

                            <div class="text-right">
                                <span class="text-xs font-extrabold text-slate-900">
                                    <?php echo e(number_format($disabledPercentage, 1)); ?>%
                                </span>
                                <span class="text-[10px] text-slate-400 ml-1">
                                    (<?php echo e($analyticsDisabledUsers); ?>)
                                </span>
                            </div>
                        </div>

                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-rose-500 h-2.5 rounded-full transition-all duration-500"
                                 style="width: <?php echo e($disabledPercentage); ?>%">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="mt-7 pt-4 border-t border-slate-100">
                    <p class="text-[10px] text-slate-400 text-center">
                        Analytics are calculated from current database records.
                    </p>
                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="mt-8 pt-5 border-t border-slate-200 text-center">
            <p class="text-[11px] text-slate-400">
                © <?php echo e(date('Y')); ?> CampusTrace. All rights reserved.
            </p>
        </footer>

    </main>

</div>

<!-- ================================================= -->
<!-- ITEM DETAILS MODAL                                -->
<!-- ================================================= -->

<div id="itemDetailsModal"
     class="hidden fixed inset-0 z-[80] modal-backdrop flex items-center justify-center p-3 sm:p-5">

    <div class="bg-white w-full max-w-xl max-h-[92vh] overflow-y-auto custom-scrollbar rounded-2xl shadow-2xl">

        <!-- MODAL HEADER -->
        <div class="flex items-center justify-between p-5 sm:p-6 border-b border-slate-100">

            <div>
                <p class="text-[10px] font-extrabold text-blue-600 uppercase tracking-wider">
                    Item Information
                </p>

                <h3 class="text-lg font-extrabold text-slate-900 mt-1">
                    Item Details
                </h3>
            </div>

            <button id="closeItemModal"
                    type="button"
                    class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-800 transition flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <!-- MODAL BODY -->
        <div class="p-5 sm:p-6">

            <!-- ITEM IMAGE -->
            <div id="itemImageContainer"
                 class="hidden mb-5 rounded-xl overflow-hidden bg-slate-100">

                <img id="detailImage"
                     src=""
                     alt="Item image"
                     class="w-full max-h-64 object-contain">
            </div>

            <div class="flex items-start justify-between gap-3 mb-5">

                <div class="min-w-0">
                    <h4 id="detailName"
                        class="text-xl font-extrabold text-slate-900 break-words">
                    </h4>

                    <p id="detailCategory"
                       class="text-xs text-slate-500 mt-1">
                    </p>
                </div>

                <span id="detailType"
                      class="shrink-0 inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-extrabold">
                </span>

            </div>

            <!-- ITEM INFORMATION GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">

                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Brand
                    </p>
                    <p id="detailBrand"
                       class="text-sm font-semibold text-slate-800 mt-1 break-words">
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Reported By
                    </p>
                    <p id="detailReporter"
                       class="text-sm font-semibold text-slate-800 mt-1 break-words">
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Location
                    </p>
                    <p id="detailLocation"
                       class="text-sm font-semibold text-slate-800 mt-1 break-words">
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Date
                    </p>
                    <p id="detailDate"
                       class="text-sm font-semibold text-slate-800 mt-1">
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-4 sm:col-span-2">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Status
                    </p>
                    <p id="detailStatus"
                       class="text-sm font-semibold text-slate-800 mt-1">
                    </p>
                </div>

            </div>

            <!-- DESCRIPTION -->
            <div class="border border-slate-200 rounded-xl p-4">

                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-regular fa-file-lines text-blue-600"></i>

                    <h5 class="text-xs font-extrabold text-slate-800">
                        Item Description
                    </h5>
                </div>

                <p id="detailDescription"
                   class="text-sm text-slate-600 leading-relaxed whitespace-pre-line break-words">
                </p>

            </div>

        </div>

        <!-- MODAL FOOTER -->
        <div class="px-5 sm:px-6 py-4 border-t border-slate-100 flex justify-end">

            <button id="closeItemModalFooter"
                    type="button"
                    class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white text-xs font-bold transition">
                Close
            </button>

        </div>

    </div>
</div>

<!-- ================================================= -->
<!-- NOTIFICATION AND PROFILE JAVASCRIPT               -->
<!-- ================================================= -->

<script>

// =====================================================
// MOBILE SIDEBAR
// =====================================================

const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const openSidebarButton = document.getElementById('openSidebar');
const closeSidebarButton = document.getElementById('closeSidebar');

function openSidebar() {
    sidebar.classList.remove('hidden');
    sidebar.classList.add('sidebar-open');
    sidebarOverlay.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeSidebar() {
    sidebar.classList.remove('sidebar-open');
    sidebarOverlay.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');

    if (window.innerWidth < 768) {
        sidebar.classList.add('hidden');
    }
}

openSidebarButton.addEventListener('click', openSidebar);
closeSidebarButton.addEventListener('click', closeSidebar);
sidebarOverlay.addEventListener('click', closeSidebar);

window.addEventListener('resize', function () {
    if (window.innerWidth >= 768) {
        sidebar.classList.remove('hidden', 'sidebar-open');
        sidebarOverlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    } else {
        sidebar.classList.add('hidden');
    }
});


// =====================================================
// NOTIFICATION ELEMENTS
// =====================================================

const notificationButton = document.getElementById('notificationButton');
const notificationPanel = document.getElementById('notificationPanel');
const notificationList = document.getElementById('notificationList');
const unreadCount = document.getElementById('unreadCount');
const markAllReadButton = document.getElementById('markAllReadButton');


// =====================================================
// PROFILE DROPDOWN ELEMENTS
// =====================================================

const profileButton = document.getElementById('profileButton');
const profileMenu = document.getElementById('profileMenu');
const profileDropdownContainer = document.getElementById('profileDropdownContainer');
const profileArrow = document.getElementById('profileArrow');


// =====================================================
// ROUTES
// =====================================================

const notificationUrl = <?php echo json_encode(route('admin.notifications.latest'), 15, 512) ?>;
const markAllUrl = <?php echo json_encode(route('admin.notifications.read-all'), 15, 512) ?>;
const readUrl = <?php echo json_encode(url('/admin/notifications'), 15, 512) ?>;

const lostItemsUrl = <?php echo json_encode(route('admin.lost-items'), 15, 512) ?>;
const foundItemsUrl = <?php echo json_encode(route('admin.found-items'), 15, 512) ?>;
const verificationsUrl = <?php echo json_encode(route('admin.verifications'), 15, 512) ?>;
const claimSchedulesUrl = <?php echo json_encode(route('admin.claim-schedules.index'), 15, 512) ?>;
const allNotificationsUrl = <?php echo json_encode(route('admin.notifications.index'), 15, 512) ?>;

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;


// =====================================================
// PROFILE DROPDOWN
// =====================================================

profileButton.addEventListener('click', function (e) {

    e.stopPropagation();

    notificationPanel.classList.add('hidden');
    notificationButton.setAttribute('aria-expanded', 'false');

    notificationPanel.setAttribute('aria-hidden', 'true');

    profileMenu.classList.toggle('hidden');

    const isOpen = !profileMenu.classList.contains('hidden');

    profileButton.setAttribute('aria-expanded', String(isOpen));

    profileArrow.classList.toggle('rotate-180', isOpen);

});


// =====================================================
// ESCAPE NOTIFICATION TEXT
// =====================================================

function escapeHTML(value) {

    return String(value ?? '').replace(/[&<>"']/g, function (character) {

        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[character];

    });

}


// =====================================================
// FORMAT NOTIFICATION TYPE
// =====================================================

function formatNotificationType(type) {

    return String(type ?? 'notification')
        .replace(/_/g, ' ')
        .replace(/\b\w/g, character => character.toUpperCase());

}


// =====================================================
// GET NOTIFICATION DESTINATION
// =====================================================

function getNotificationDestination(type) {

    const normalizedType = String(type ?? '')
        .toLowerCase()
        .trim()
        .replace(/[\s-]+/g, '_');

    switch (normalizedType) {

        case 'lost_item':
        case 'lost':
        case 'new_lost_item':
            return lostItemsUrl;

        case 'found_item':
        case 'found':
        case 'new_found_item':
            return foundItemsUrl;

        case 'verification':
        case 'verification_request':
        case 'new_verification':
            return verificationsUrl;

        case 'claim':
        case 'claim_schedule':
        case 'new_claim':
        case 'claim_scheduled':
            return claimSchedulesUrl;

        default:
            return allNotificationsUrl;

    }

}


// =====================================================
// LOAD NOTIFICATIONS
// =====================================================

async function loadNotifications() {

    try {

        const response = await fetch(notificationUrl, {

            method: 'GET',

            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }

        });

        if (!response.ok) {
            throw new Error('Unable to load notifications.');
        }

        const data = await response.json();

        const count = Number(data.unread_count || 0);

        unreadCount.textContent = count > 99 ? '99+' : count;

        unreadCount.classList.toggle('hidden', count === 0);
        unreadCount.classList.toggle('flex', count > 0);

        const notifications = data.notifications || [];

        if (notifications.length === 0) {

            notificationList.innerHTML = `

                <div class="text-center py-8 text-slate-400">

                    <i class="fa-regular fa-bell text-2xl mb-2"></i>

                    <p class="text-xs">No notifications yet.</p>

                </div>

            `;

            return;

        }

        notificationList.innerHTML = notifications.map(notification => {

            const title = escapeHTML(notification.title);
            const message = escapeHTML(notification.message);
            const type = escapeHTML(formatNotificationType(notification.type));

            const date = notification.created_at
                ? new Date(notification.created_at).toLocaleString()
                : '';

            const isRead = Boolean(notification.is_read);

            const notificationId = Number(notification.id);

            const destination = getNotificationDestination(notification.type);

            const validId =
                Number.isSafeInteger(notificationId) && notificationId > 0;

            const cardClass = isRead
                ? 'bg-white border-slate-100 hover:bg-slate-50'
                : 'bg-blue-50/50 border-blue-100 hover:bg-blue-50';

            return `

                <div
                    role="button"
                    tabindex="0"
                    onclick="openNotification(${notificationId}, '${destination}', ${isRead})"
                    onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();openNotification(${notificationId}, '${destination}', ${isRead});}"
                    class="flex flex-col gap-2 p-3.5 rounded-xl border transition cursor-pointer ${cardClass}"
                    title="Click to open ${type}"
                >

                    <div class="flex items-start justify-between gap-2">

                        <div class="min-w-0">

                            <div class="flex items-center gap-1.5">

                                <h4 class="font-bold text-xs text-slate-900">
                                    ${title}
                                </h4>

                                ${!isRead
                                    ? '<span class="w-1.5 h-1.5 rounded-full bg-blue-600 shrink-0"></span>'
                                    : ''}

                            </div>

                            <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] bg-slate-100 text-slate-600 font-bold uppercase tracking-wide">
                                ${type}
                            </span>

                        </div>

                        ${!isRead && validId

                            ? `<button
                                type="button"
                                onclick="event.stopPropagation(); markNotificationRead(${notificationId})"
                                class="text-[11px] font-bold text-blue-600 hover:text-blue-800 whitespace-nowrap">

                                Mark read

                               </button>`

                            : '<span class="text-[10px] text-emerald-600 font-bold">Read</span>'}

                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed">
                        ${message}
                    </p>

                    <div class="flex items-center justify-between gap-2">

                        <p class="text-[10px] text-slate-400 font-medium">
                            ${escapeHTML(date)}
                        </p>

                        <span class="text-[10px] font-bold text-blue-600">
                            View details →
                        </span>

                    </div>

                </div>

            `;

        }).join('');

    } catch (error) {

        notificationList.innerHTML = `

            <p class="text-center text-rose-500 py-4 text-xs">
                Unable to load notifications.
            </p>

        `;

        console.error(error);

    }

}


// =====================================================
// OPEN NOTIFICATION AND NAVIGATE
// =====================================================

async function openNotification(id, destination, isRead) {

    try {

        if (!isRead) {

            const response = await fetch(`${readUrl}/${id}/read`, {

                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }

            });

            if (!response.ok) {
                throw new Error('Unable to mark notification as read.');
            }

        }

        window.location.href = destination;

    } catch (error) {

        console.error(error);

        alert('Unable to open this notification. Please try again.');

    }

}


// =====================================================
// OPEN AND CLOSE NOTIFICATION PANEL
// =====================================================

notificationButton.addEventListener('click', function (e) {

    e.stopPropagation();

    profileMenu.classList.add('hidden');

    profileButton.setAttribute('aria-expanded', 'false');

    profileArrow.classList.remove('rotate-180');

    notificationPanel.classList.toggle('hidden');

    const isOpen = !notificationPanel.classList.contains('hidden');

    notificationButton.setAttribute('aria-expanded', String(isOpen));

    if (isOpen) {
        loadNotifications();
    }

});


// =====================================================
// CLOSE DROPDOWNS WHEN CLICKING OUTSIDE
// =====================================================

document.addEventListener('click', function (e) {

    if (
        !notificationPanel.contains(e.target) &&
        !notificationButton.contains(e.target)
    ) {

        notificationPanel.classList.add('hidden');

        notificationButton.setAttribute('aria-expanded', 'false');

    }

    if (!profileDropdownContainer.contains(e.target)) {

        profileMenu.classList.add('hidden');

        profileButton.setAttribute('aria-expanded', 'false');

        profileArrow.classList.remove('rotate-180');

    }

});


// =====================================================
// CLOSE DROPDOWNS WITH ESCAPE KEY
// =====================================================

document.addEventListener('keydown', function (e) {

    if (e.key === 'Escape') {

        notificationPanel.classList.add('hidden');

        notificationButton.setAttribute('aria-expanded', 'false');

        profileMenu.classList.add('hidden');

        profileButton.setAttribute('aria-expanded', 'false');

        profileArrow.classList.remove('rotate-180');

        closeItemModal();

        closeSidebar();

    }

});


// =====================================================
// MARK ONE NOTIFICATION AS READ
// =====================================================

async function markNotificationRead(id) {

    try {

        const response = await fetch(`${readUrl}/${id}/read`, {

            method: 'POST',

            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }

        });

        if (!response.ok) {
            throw new Error();
        }

        await loadNotifications();

    } catch (error) {

        alert('Unable to mark notification as read.');

    }

}


// =====================================================
// MARK ALL NOTIFICATIONS AS READ
// =====================================================

markAllReadButton.addEventListener('click', async function () {

    try {

        const response = await fetch(markAllUrl, {

            method: 'POST',

            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }

        });

        if (!response.ok) {
            throw new Error();
        }

        await loadNotifications();

    } catch (error) {

        alert('Unable to mark all notifications as read.');

    }

});


// =====================================================
// ITEM DETAILS MODAL
// =====================================================

const itemDetailsModal = document.getElementById('itemDetailsModal');

const closeItemModalButton = document.getElementById('closeItemModal');
const closeItemModalFooter = document.getElementById('closeItemModalFooter');

const detailImage = document.getElementById('detailImage');
const itemImageContainer = document.getElementById('itemImageContainer');

function openItemModal(button) {

    const data = button.dataset;

    document.getElementById('detailName').textContent =
        data.name || 'Unknown Item';

    document.getElementById('detailCategory').textContent =
        data.category || 'Not specified';

    document.getElementById('detailBrand').textContent =
        data.brand || 'Not specified';

    document.getElementById('detailReporter').textContent =
        data.reporter || 'Unknown User';

    document.getElementById('detailLocation').textContent =
        data.location || 'Not specified';

    document.getElementById('detailDate').textContent =
        data.date || 'Not specified';

    document.getElementById('detailDescription').textContent =
        data.description || 'No description provided.';

    document.getElementById('detailStatus').textContent =
        data.status || 'Pending';

    const typeElement = document.getElementById('detailType');

    const isLost = String(data.type || '').toLowerCase() === 'lost';

    typeElement.textContent = isLost ? 'Lost Item' : 'Found Item';

    typeElement.className = isLost
        ? 'shrink-0 inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-100'
        : 'shrink-0 inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-100';

    if (data.image) {

        detailImage.src = data.image;

        itemImageContainer.classList.remove('hidden');

    } else {

        detailImage.removeAttribute('src');

        itemImageContainer.classList.add('hidden');

    }

    itemDetailsModal.classList.remove('hidden');

    document.body.classList.add('overflow-hidden');

}

function closeItemModal() {

    itemDetailsModal.classList.add('hidden');

    document.body.classList.remove('overflow-hidden');

}

document.querySelectorAll('.view-item-button').forEach(button => {

    button.addEventListener('click', function () {

        openItemModal(this);

    });

});

closeItemModalButton.addEventListener('click', closeItemModal);

closeItemModalFooter.addEventListener('click', closeItemModal);

itemDetailsModal.addEventListener('click', function (e) {

    if (e.target === itemDetailsModal) {
        closeItemModal();
    }

});


// =====================================================
// LOAD NOTIFICATIONS ON PAGE LOAD
// =====================================================

loadNotifications();


// REFRESH EVERY 10 SECONDS
setInterval(loadNotifications, 10000);

</script>

</body>
</html>
<?php /**PATH C:\Users\tacer\Desktop\campustrace-api\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>