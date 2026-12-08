<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>Claim Schedules | CampusTrace Admin</title>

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

        .modal-show {
            animation: modalFadeIn 0.2s ease-out;
        }

        .modal-card-show {
            animation: modalSlideIn 0.25s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            transform: translateX(3px);
        }

        body.sidebar-open {
            overflow: hidden;
        }

        .custom-scrollbar::-webkit-scrollbar {
            height: 7px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 20px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* RESPONSIVE TABLE FIX */
        .table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .responsive-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .responsive-table th,
        .responsive-table td {
            overflow-wrap: anywhere;
            word-break: normal;
            vertical-align: top;
        }

        .responsive-table th {
            padding: 12px 9px;
            font-size: 9px;
        }

        .responsive-table td {
            padding: 14px 9px;
        }

        .responsive-table .table-content {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        @media (max-width: 1200px) {
            .responsive-table {
                min-width: 1050px;
            }
        }

        @media (max-width: 767px) {
            #adminSidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 60;
                width: 280px;
                transform: translateX(-100%);
            }

            #adminSidebar.sidebar-open {
                transform: translateX(0);
            }

            .responsive-table {
                min-width: 1000px;
            }

            .responsive-table th,
            .responsive-table td {
                padding: 11px 8px;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

<div class="min-h-screen flex">

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div
        id="sidebarOverlay"
        class="hidden fixed inset-0 bg-slate-950/60 z-50 md:hidden"
        onclick="closeSidebar()">
    </div>

    <!-- SIDEBAR -->
    <aside
        id="adminSidebar"
        class="sidebar w-72 shrink-0 bg-slate-900 text-slate-300 p-5 hidden md:flex flex-col border-r border-slate-800">

        <!-- BRAND -->
        <div class="flex items-center gap-3 px-2 mb-9 mt-2">
            <div class="w-11 h-11 shrink-0">
                <img
                    src="<?php echo e(asset('images/campustrace-logo.png')); ?>"
                    alt="CampusTrace Logo"
                    class="w-full h-full object-contain">
            </div>

            <div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">
                    CampusTrace
                </h1>

                <p class="text-[10px] text-blue-400 font-bold tracking-[2px] uppercase">
                    Admin Portal
                </p>
            </div>

            <button
                id="closeSidebar"
                type="button"
                onclick="closeSidebar()"
                aria-label="Close navigation"
                class="md:hidden ml-auto text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- NAVIGATION LABEL -->
        <div class="mb-3 px-4 text-[10px] uppercase tracking-[2px] font-bold text-slate-500">
            Main Menu
        </div>

        <!-- NAVIGATION -->
        <nav class="space-y-1.5 text-sm font-semibold">

            <a
                href="<?php echo e(route('admin.dashboard')); ?>"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                Dashboard
            </a>

            <a
                href="<?php echo e(route('admin.verifications')); ?>"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-shield-halved w-5 text-center"></i>
                Verification Requests
            </a>

            <a
                href="<?php echo e(route('admin.claim-schedules.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-900/30">
                <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                Claim Schedules
            </a>

            <a
                href="<?php echo e(route('admin.users.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-users w-5 text-center"></i>
                User Management
            </a>

        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0 min-h-screen">

        <!-- TOP HEADER -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 px-5 md:px-10 py-4">

            <div class="flex items-center justify-between gap-4">

                <!-- LEFT SIDE -->
                <div class="flex items-center gap-4 min-w-0">

                    <button
                        id="openSidebar"
                        type="button"
                        onclick="openSidebar()"
                        class="md:hidden w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition shrink-0"
                        aria-label="Open sidebar">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>

                    <div class="min-w-0">
                        <h2 class="text-lg md:text-xl font-extrabold text-slate-900 truncate">
                            Claim Schedules
                        </h2>

                        <p class="hidden sm:block text-xs text-slate-500 mt-0.5">
                            Manage approved verification requests and student pickup schedules.
                        </p>
                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="flex items-center gap-3">

                    <a
                        href="<?php echo e(route('admin.claim-schedules.index')); ?>"
                        class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-3 md:px-4 py-2.5 rounded-xl text-xs md:text-sm font-bold shadow-sm transition">
                        <i class="fa-solid fa-rotate"></i>
                        <span class="hidden sm:inline">Refresh</span>
                    </a>

                    <!-- PROFILE DROPDOWN -->
                    <div class="relative">

                        <button
                            type="button"
                            id="profileButton"
                            onclick="toggleProfileDropdown()"
                            class="flex items-center gap-2 p-1.5 pl-2 rounded-xl hover:bg-slate-100 transition">

                            <div class="w-9 h-9 rounded-full overflow-hidden bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm shrink-0">

                                <?php if(auth()->user()->profile_picture): ?>

                                    <img
                                        src="<?php echo e(\Illuminate\Support\Str::startsWith(auth()->user()->profile_picture, ['http://', 'https://'])
                                            ? auth()->user()->profile_picture
                                            : asset('storage/' . auth()->user()->profile_picture)); ?>"
                                        alt="Admin Profile"
                                        class="w-full h-full object-cover">

                                <?php else: ?>

                                    <?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?>


                                <?php endif; ?>

                            </div>

                            <div class="hidden lg:block text-left">
                                <p class="text-xs font-bold text-slate-800 max-w-[130px] truncate">
                                    <?php echo e(auth()->user()->name ?? 'Administrator'); ?>

                                </p>

                                <p class="text-[10px] text-slate-500">
                                    Administrator
                                </p>
                            </div>

                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-1"></i>
                        </button>

                        <!-- PROFILE MENU -->
                        <div
                            id="profileDropdown"
                            class="hidden absolute right-0 top-full mt-3 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">

                            <div class="p-4 border-b border-slate-100">

                                <p class="text-sm font-bold text-slate-900 truncate">
                                    <?php echo e(auth()->user()->name ?? 'Administrator'); ?>

                                </p>

                                <p class="text-xs text-slate-500 truncate mt-1">
                                    <?php echo e(auth()->user()->email ?? ''); ?>

                                </p>

                                <span class="inline-flex mt-2 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-wider">
                                    Administrator
                                </span>
                            </div>

                            <div class="p-2">

                                <a
                                    href="<?php echo e(route('admin.profile.edit')); ?>"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-user-pen text-slate-400 w-4"></i>
                                    Edit Profile
                                </a>

                                <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                                    <?php echo csrf_field(); ?>

                                    <button
                                        type="submit"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-rose-600 hover:bg-rose-50 transition">
                                        <i class="fa-solid fa-right-from-bracket w-4"></i>
                                        Logout
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="p-5 md:p-8 lg:p-10">

            <!-- PAGE INTRODUCTION -->
            <div class="mb-8">

                <div class="bg-gradient-to-r from-blue-700 to-blue-600 rounded-2xl p-6 md:p-8 text-white shadow-lg shadow-blue-900/10 relative overflow-hidden">

                    <div class="relative z-10 max-w-2xl">

                        <div class="inline-flex items-center gap-2 bg-white/15 border border-white/20 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider mb-4">
                            <i class="fa-solid fa-calendar-check"></i>
                            Claim Management
                        </div>

                        <h3 class="text-xl md:text-2xl font-extrabold mb-2">
                            Manage Student Pickup Schedules
                        </h3>

                        <p class="text-blue-100 text-xs md:text-sm leading-relaxed">
                            Monitor approved verification requests, review scheduled
                            pickups, track missed appointments and reschedules, and
                            confirm when students have successfully received their items.
                        </p>

                    </div>

                    <i class="fa-solid fa-calendar-days absolute -right-5 -bottom-8 text-[150px] md:text-[190px] text-white/10 rotate-[-10deg]"></i>

                </div>
            </div>

            <!-- SUCCESS / ERROR MESSAGES -->
            <?php if(session('success')): ?>
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl text-sm font-semibold flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-0.5"></i>
                    <span><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-xl text-sm font-semibold flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <span><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <!-- ================================================== -->
            <!-- WAITING FOR PICKUP SCHEDULE -->
            <!-- ================================================== -->

            <section class="mb-10">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

                    <div>
                        <div class="flex items-center gap-2">
                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-900">
                                Waiting for Pickup Schedule
                            </h3>
                        </div>

                        <p class="text-xs text-slate-500 mt-2 ml-11">
                            Approved requests that are waiting for students to schedule pickup.
                        </p>
                    </div>

                    <span class="self-start sm:self-auto bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1.5 rounded-full border border-amber-200">
                        <?php echo e($waiting->count()); ?> Requests
                    </span>

                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <?php if($waiting->count()): ?>

                        <div class="table-wrapper custom-scrollbar">

                            <table class="responsive-table min-w-[900px] text-left">

                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr class="text-[10px] uppercase tracking-wider text-slate-500 font-extrabold">
                                        <th class="px-6 py-4">Verification ID</th>
                                        <th class="px-6 py-4">Student Information</th>
                                        <th class="px-6 py-4">Item Details</th>
                                        <th class="px-6 py-4">Date Lost</th>
                                        <th class="px-6 py-4">Lost Location</th>
                                        <th class="px-6 py-4">Status</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100">

                                    <?php $__currentLoopData = $waiting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <tr class="hover:bg-slate-50 transition">

                                            <td class="px-6 py-5">
                                                <span class="inline-flex items-center bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold">
                                                    #<?php echo e($verification->id); ?>

                                                </span>
                                            </td>

                                            <td class="px-6 py-5">
                                                <?php if($verification->user): ?>
                                                    <div class="table-content">
                                                        <p class="text-sm font-bold text-slate-800">
                                                            <?php echo e($verification->user->name); ?>

                                                        </p>

                                                        <p class="text-xs text-slate-500 mt-1 break-all">
                                                            <?php echo e($verification->user->email); ?>

                                                        </p>

                                                        <p class="text-[11px] text-blue-600 font-semibold mt-1">
                                                            ID: <?php echo e($verification->user->student_id ?? 'Not available'); ?>

                                                        </p>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-xs text-slate-400 italic">
                                                        No student account linked
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="px-6 py-5">
                                                <div class="table-content">
                                                    <p class="text-sm font-extrabold text-slate-800">
                                                        <?php echo e($verification->item_name); ?>

                                                    </p>

                                                    <p class="text-xs text-slate-500 mt-1">
                                                        Brand: <?php echo e($verification->brand ?: 'Not specified'); ?>

                                                    </p>
                                                </div>
                                            </td>

                                            <td class="px-6 py-5">
                                                <span class="text-xs font-semibold text-slate-700">
                                                    <?php echo e($verification->date_lost
                                                        ? \Illuminate\Support\Carbon::parse($verification->date_lost)->format('M d, Y')
                                                        : 'Not specified'); ?>

                                                </span>
                                            </td>

                                            <td class="px-6 py-5">
                                                <span class="text-xs text-slate-600 block">
                                                    <?php echo e($verification->lost_location ?: 'Not specified'); ?>

                                                </span>
                                            </td>

                                            <td class="px-6 py-5">
                                                <span class="inline-flex items-center gap-2 bg-amber-50 text-amber-700 border border-amber-200 px-3 py-2 rounded-full text-[10px] font-extrabold">
                                                    <i class="fa-solid fa-hourglass-half"></i>
                                                    Waiting for Schedule
                                                </span>
                                            </td>

                                        </tr>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                            <p class="text-[11px] text-slate-400">
                                <i class="fa-solid fa-arrows-left-right mr-1"></i>
                                Scroll horizontally when needed to view all table columns.
                            </p>
                        </div>

                    <?php else: ?>

                        <div class="p-10 md:p-12 text-center">

                            <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl mx-auto mb-4">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                            <h3 class="text-base md:text-lg font-extrabold text-slate-800">
                                No Requests Waiting for Pickup
                            </h3>

                            <p class="text-slate-500 text-xs md:text-sm mt-2 max-w-sm mx-auto leading-relaxed">
                                Approved verification requests will appear here
                                until a student schedules a pickup.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>
            </section>

            <!-- ================================================== -->
            <!-- SCHEDULED PICKUPS -->
            <!-- ================================================== -->

            <section class="mb-10">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

                    <div>
                        <div class="flex items-center gap-2">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-900">
                                Scheduled
                            </h3>
                        </div>

                        <p class="text-xs text-slate-500 mt-2 ml-11">
                            View pickup schedules, missed appointments, reschedules, and claim history.
                        </p>
                    </div>

                    <span class="self-start sm:self-auto bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-full border border-emerald-200">
                        <?php echo e($scheduled->count()); ?> Requests
                    </span>

                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <?php if($scheduled->count()): ?>

                        <div class="table-wrapper custom-scrollbar">

                            <table class="responsive-table min-w-[1200px] text-left">

                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr class="text-[10px] uppercase tracking-wider text-slate-500 font-extrabold">
                                        <th class="px-6 py-4">Verification / Claim ID</th>
                                        <th class="px-6 py-4">Student Information</th>
                                        <th class="px-6 py-4">Item Details</th>
                                        <th class="px-6 py-4">Confirmation Code</th>
                                        <th class="px-6 py-4">Meeting Point</th>
                                        <th class="px-6 py-4">Current Pickup</th>
                                        <th class="px-6 py-4">Reschedule History</th>
                                        <th class="px-6 py-4">Found Location</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4 text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100">

                                    <?php $__currentLoopData = $scheduled; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <?php
                                            $claim = $verification->claim;

                                            $student = $claim->user ?? $verification->user;

                                            $foundItem = $claim->foundItem ?? $verification->foundItem;

                                            $claimStatus = strtolower(trim((string) ($claim->claim_status ?? 'scheduled')));

                                            $isReceived = $claimStatus === 'received';

                                            $isCompleted = in_array($claimStatus, [
                                                'completed',
                                                'complete',
                                                'returned',
                                                'claimed',
                                            ], true);

                                            $isMissed = $claimStatus === 'missed';

                                            $itemName = $foundItem->item_name
                                                ?? $claim->item_name
                                                ?? $verification->item_name;

                                            $scheduleHistories = $claim->scheduleHistories
                                                ?? collect();

                                            $currentHistory = $scheduleHistories->last();

                                            $latestHistoryStatus = strtolower(trim(
                                                (string) ($currentHistory->status ?? '')
                                            ));

                                            $isRescheduled = !$isMissed
                                                && !$isCompleted
                                                && $latestHistoryStatus === 'rescheduled';

                                            $currentSchedule = $claim->schedule;
                                        ?>

                                        <tr class="hover:bg-slate-50 transition">

                                            <!-- IDs -->
                                            <td class="px-6 py-5">
                                                <div class="space-y-2">
                                                    <span class="block text-xs font-bold text-slate-700">
                                                        Verification #<?php echo e($verification->id); ?>

                                                    </span>

                                                    <span class="inline-flex text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-100 px-2 py-1 rounded-md">
                                                        Claim #<?php echo e($claim->id); ?>

                                                    </span>
                                                </div>
                                            </td>

                                            <!-- STUDENT -->
                                            <td class="px-6 py-5">
                                                <?php if($student): ?>
                                                    <div class="table-content">
                                                        <p class="text-sm font-bold text-slate-800">
                                                            <?php echo e($student->name); ?>

                                                        </p>

                                                        <p class="text-xs text-slate-500 mt-1 break-all">
                                                            <?php echo e($student->email); ?>

                                                        </p>

                                                        <p class="text-[11px] text-blue-600 font-semibold mt-1">
                                                            ID: <?php echo e($student->student_id ?? 'Not available'); ?>

                                                        </p>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-xs text-slate-400 italic">
                                                        No student account linked
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- ITEM DETAILS -->
                                            <td class="px-6 py-5">
                                                <div class="table-content">
                                                    <p class="text-sm font-extrabold text-slate-800">
                                                        <?php echo e($itemName); ?>

                                                    </p>

                                                    <p class="text-xs text-slate-500 mt-1">
                                                        Brand: <?php echo e($foundItem->brand ?? $verification->brand ?? 'Not specified'); ?>

                                                    </p>
                                                </div>
                                            </td>

                                            <!-- CONFIRMATION CODE -->
                                            <td class="px-6 py-5">
                                                <span class="inline-flex bg-slate-100 text-slate-800 px-3 py-2 rounded-lg text-xs font-extrabold tracking-wider">
                                                    <?php echo e($claim->confirmation_code ?? 'Not available'); ?>

                                                </span>
                                            </td>

                                            <!-- MEETING POINT -->
                                            <td class="px-6 py-5">
                                                <span class="text-xs text-slate-700 block">
                                                    <i class="fa-solid fa-location-dot text-blue-500 mr-1"></i>
                                                    <?php echo e($claim->meeting_point ?? 'Not available'); ?>

                                                </span>
                                            </td>

                                            <!-- CURRENT PICKUP SCHEDULE -->
                                            <td class="px-6 py-5">

                                                <?php if($currentSchedule): ?>

                                                    <div class="table-content">

                                                        <p class="text-xs font-bold text-slate-800">
                                                            <i class="fa-regular fa-calendar text-emerald-600 mr-1"></i>
                                                            <?php echo e(\Illuminate\Support\Carbon::parse($currentSchedule)->format('M d, Y')); ?>

                                                        </p>

                                                        <p class="text-[11px] text-slate-500 mt-1">
                                                            <i class="fa-regular fa-clock mr-1"></i>
                                                            <?php echo e(\Illuminate\Support\Carbon::parse($currentSchedule)->format('h:i A')); ?>

                                                        </p>

                                                    </div>

                                                <?php else: ?>

                                                    <span class="text-xs text-slate-400">
                                                        Not available
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <!-- PICKUP HISTORY -->
                                            <td class="px-6 py-5">

                                                <div class="table-content space-y-2">

                                                    <?php if($scheduleHistories->count()): ?>

                                                        <?php $__currentLoopData = $scheduleHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                                            <?php
                                                                $historyStatus = strtolower(trim((string) $history->status));

                                                                $historyBadge = match ($historyStatus) {
                                                                    'missed' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                                    'completed', 'complete' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                                    'rescheduled' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                                                                };

                                                                $historyIcon = match ($historyStatus) {
                                                                    'missed' => 'fa-circle-xmark',
                                                                    'completed', 'complete' => 'fa-circle-check',
                                                                    'rescheduled' => 'fa-rotate',
                                                                    default => 'fa-calendar-check',
                                                                };
                                                            ?>

                                                            <div class="rounded-xl border border-slate-200 bg-white p-3">

                                                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">

                                                                    <span class="text-[10px] font-extrabold text-slate-700">
                                                                        Attempt <?php echo e($history->attempt_number); ?>

                                                                    </span>

                                                                    <span class="inline-flex items-center gap-1 border px-2 py-1 rounded-full text-[9px] font-extrabold <?php echo e($historyBadge); ?>">
                                                                        <i class="fa-solid <?php echo e($historyIcon); ?>"></i>
                                                                        <?php echo e(ucfirst($history->status)); ?>

                                                                    </span>

                                                                </div>

                                                                <p class="text-[11px] font-semibold text-slate-700">
                                                                    <?php echo e(\Illuminate\Support\Carbon::parse($history->schedule)->format('M d, Y')); ?>

                                                                </p>

                                                                <p class="text-[10px] text-slate-500 mt-0.5">
                                                                    <?php echo e(\Illuminate\Support\Carbon::parse($history->schedule)->format('h:i A')); ?>

                                                                </p>

                                                            </div>

                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                    <?php else: ?>

                                                        <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-3">
                                                            <p class="text-[11px] text-slate-400 italic">
                                                                No reschedule history recorded.
                                                            </p>
                                                        </div>

                                                    <?php endif; ?>

                                                </div>

                                            </td>

                                            <!-- FOUND LOCATION -->
                                            <td class="px-6 py-5">
                                                <span class="text-xs text-slate-600 block">
                                                    <?php echo e($foundItem->found_location ?? 'Not available'); ?>

                                                </span>
                                            </td>

                                            <!-- STATUS -->
                                            <td class="px-6 py-5">

                                                <?php if($isCompleted): ?>

                                                    <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-2 rounded-full text-[10px] font-extrabold">
                                                        <i class="fa-solid fa-check-double"></i>
                                                        Completed
                                                    </span>

                                                <?php elseif($isMissed): ?>

                                                    <span class="inline-flex items-center gap-2 bg-rose-50 text-rose-700 border border-rose-200 px-3 py-2 rounded-full text-[10px] font-extrabold">
                                                        <i class="fa-solid fa-circle-xmark"></i>
                                                        Missed
                                                    </span>

                                                <?php elseif($isReceived): ?>

                                                    <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 border border-blue-200 px-3 py-2 rounded-full text-[10px] font-extrabold">
                                                        <i class="fa-solid fa-circle-check"></i>
                                                        Received
                                                    </span>

                                                <?php elseif($isRescheduled): ?>

                                                    <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 border border-blue-200 px-3 py-2 rounded-full text-[10px] font-extrabold">
                                                        <i class="fa-solid fa-rotate"></i>
                                                        Rescheduled
                                                    </span>

                                                <?php else: ?>

                                                    <span class="inline-flex items-center gap-2 bg-amber-50 text-amber-700 border border-amber-200 px-3 py-2 rounded-full text-[10px] font-extrabold">
                                                        <i class="fa-solid fa-calendar-check"></i>
                                                        Scheduled
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <!-- ACTION -->
                                            <td class="px-6 py-5 text-center">

                                                <?php if($isCompleted): ?>

                                                    <span class="inline-flex items-center gap-2 text-emerald-700 text-xs font-bold">
                                                        <i class="fa-solid fa-circle-check"></i>
                                                        Completed
                                                    </span>

                                                <?php elseif($isMissed): ?>

                                                    <div class="table-content">

                                                        <span class="inline-flex items-center gap-2 text-rose-700 text-xs font-bold">
                                                            <i class="fa-solid fa-clock"></i>
                                                            Waiting for Reschedule
                                                        </span>

                                                        <p class="text-[10px] text-slate-400 mt-1">
                                                            Student must select a new pickup date.
                                                        </p>

                                                    </div>

                                                <?php else: ?>

                                                    <form
                                                        method="POST"
                                                        action="<?php echo e(route('admin.claim-schedules.complete', $claim->id)); ?>"
                                                        onsubmit="return submitCompletionForm(event);"
                                                        data-item-name="<?php echo e($itemName); ?>">

                                                        <?php echo csrf_field(); ?>

                                                        <button
                                                            type="button"
                                                            onclick="openCompletionModal(this)"
                                                            class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-bold py-2.5 px-3 rounded-xl shadow-sm transition">

                                                            <i class="fa-solid fa-check"></i>
                                                            Pickup Completed

                                                        </button>

                                                    </form>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </tbody>

                            </table>
                        </div>

                        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                            <p class="text-[11px] text-slate-400">
                                <i class="fa-solid fa-arrows-left-right mr-1"></i>
                                Scroll horizontally when needed to view all columns and pickup history.
                            </p>
                        </div>

                    <?php else: ?>

                        <div class="p-10 md:p-12 text-center">

                            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-2xl mx-auto mb-4">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>

                            <h3 class="text-base md:text-lg font-extrabold text-slate-800">
                                No Scheduled Pickups Yet
                            </h3>

                            <p class="text-slate-500 text-xs md:text-sm mt-2 max-w-sm mx-auto leading-relaxed">
                                Student pickup schedules will appear here
                                after they schedule their claim.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>
            </section>

            <!-- ================================================== -->
            <!-- REJECTED REQUESTS -->
            <!-- ================================================== -->

            <section class="mb-10">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

                    <div>
                        <div class="flex items-center gap-2">

                            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-900">
                                Rejected
                            </h3>

                        </div>

                        <p class="text-xs text-slate-500 mt-2 ml-11">
                            Verification requests that were rejected by the administrator.
                        </p>
                    </div>

                    <span class="self-start sm:self-auto bg-rose-50 text-rose-700 text-xs font-bold px-3 py-1.5 rounded-full border border-rose-200">
                        <?php echo e($rejected->count()); ?> Requests
                    </span>

                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <?php if($rejected->count()): ?>

                        <div class="table-wrapper custom-scrollbar">

                            <table class="responsive-table min-w-[900px] text-left">

                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr class="text-[10px] uppercase tracking-wider text-slate-500 font-extrabold">
                                        <th class="px-6 py-4">Verification ID</th>
                                        <th class="px-6 py-4">Student Information</th>
                                        <th class="px-6 py-4">Item Details</th>
                                        <th class="px-6 py-4">Date Lost</th>
                                        <th class="px-6 py-4">Lost Location</th>
                                        <th class="px-6 py-4">Status</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100">

                                    <?php $__currentLoopData = $rejected; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <tr class="hover:bg-slate-50 transition">

                                            <td class="px-6 py-5">
                                                <span class="inline-flex items-center bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold">
                                                    #<?php echo e($verification->id); ?>

                                                </span>
                                            </td>

                                            <td class="px-6 py-5">
                                                <?php if($verification->user): ?>
                                                    <div class="table-content">
                                                        <p class="text-sm font-bold text-slate-800">
                                                            <?php echo e($verification->user->name); ?>

                                                        </p>

                                                        <p class="text-xs text-slate-500 mt-1 break-all">
                                                            <?php echo e($verification->user->email); ?>

                                                        </p>

                                                        <p class="text-[11px] text-blue-600 font-semibold mt-1">
                                                            ID: <?php echo e($verification->user->student_id ?? 'Not available'); ?>

                                                        </p>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-xs text-slate-400 italic">
                                                        No student account linked
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="px-6 py-5">
                                                <div class="table-content">
                                                    <p class="text-sm font-extrabold text-slate-800">
                                                        <?php echo e($verification->item_name); ?>

                                                    </p>

                                                    <p class="text-xs text-slate-500 mt-1">
                                                        Brand: <?php echo e($verification->brand ?: 'Not specified'); ?>

                                                    </p>
                                                </div>
                                            </td>

                                            <td class="px-6 py-5">
                                                <span class="text-xs font-semibold text-slate-700">
                                                    <?php echo e($verification->date_lost
                                                        ? \Illuminate\Support\Carbon::parse($verification->date_lost)->format('M d, Y')
                                                        : 'Not specified'); ?>

                                                </span>
                                            </td>

                                            <td class="px-6 py-5">
                                                <span class="text-xs text-slate-600 block">
                                                    <?php echo e($verification->lost_location ?: 'Not specified'); ?>

                                                </span>
                                            </td>

                                            <td class="px-6 py-5">
                                                <span class="inline-flex items-center gap-2 bg-rose-50 text-rose-700 border border-rose-200 px-3 py-2 rounded-full text-[10px] font-extrabold">
                                                    <i class="fa-solid fa-circle-xmark"></i>
                                                    Rejected
                                                </span>
                                            </td>

                                        </tr>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                            <p class="text-[11px] text-slate-400">
                                <i class="fa-solid fa-arrows-left-right mr-1"></i>
                                Scroll horizontally when needed to view all table columns.
                            </p>
                        </div>

                    <?php else: ?>

                        <div class="p-10 md:p-12 text-center">

                            <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-2xl mx-auto mb-4">
                                <i class="fa-solid fa-folder-open"></i>
                            </div>

                            <h3 class="text-base md:text-lg font-extrabold text-slate-800">
                                No Rejected Requests
                            </h3>

                            <p class="text-slate-500 text-xs md:text-sm mt-2 max-w-sm mx-auto leading-relaxed">
                                Rejected verification requests will appear here.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>
            </section>

            <!-- FOOTER -->
            <footer class="border-t border-slate-200 pt-6 mt-10">

                <div class="flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-slate-400">

                    <p>
                        © <?php echo e(date('Y')); ?> CampusTrace. All rights reserved.
                    </p>

                    <p>
                        AI-Assisted Lost-and-Found Management System
                    </p>

                </div>

            </footer>

        </div>
    </main>
</div>

<!-- ================================================== -->
<!-- ITEM COMPLETION CONFIRMATION MODAL -->
<!-- ================================================== -->

<div
    id="completionModal"
    class="hidden fixed inset-0 z-[70] bg-slate-950/60 backdrop-blur-sm items-center justify-center p-4"
    onclick="closeCompletionModal()">

    <div
        class="modal-card-show bg-white w-full max-w-md rounded-2xl shadow-2xl border border-slate-200 overflow-hidden"
        onclick="event.stopPropagation()">

        <!-- MODAL HEADER -->
        <div class="p-6 pb-4 text-center">

            <div class="w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl mb-4 bg-emerald-50 text-emerald-600 border border-emerald-100">
                <i class="fa-solid fa-check"></i>
            </div>

            <h3 class="text-xl font-extrabold text-slate-900">
                Mark Item as Completed?
            </h3>

            <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                Are you sure the student has successfully received this item?
            </p>

        </div>

        <!-- ITEM INFORMATION -->
        <div class="mx-6 mb-5 p-4 rounded-xl bg-slate-50 border border-slate-200">

            <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400 mb-1">
                Item Name
            </p>

            <p
                id="completionItemName"
                class="text-sm font-bold text-slate-800 break-words">
            </p>

        </div>

        <!-- ACTION DETAILS -->
        <div class="mx-6 mb-5 bg-amber-50 border border-amber-200 rounded-xl p-4">

            <p class="text-xs font-extrabold text-amber-800 mb-3">
                Please confirm before continuing:
            </p>

            <ul class="text-xs text-amber-800 space-y-2">

                <li>
                    <i class="fa-solid fa-check mr-1"></i>
                    The claim will be marked as Completed.
                </li>

                <li>
                    <i class="fa-solid fa-check mr-1"></i>
                    The latest pickup appointment will be marked as Completed.
                </li>

                <li>
                    <i class="fa-solid fa-check mr-1"></i>
                    The verification will be marked as Completed.
                </li>

                <li>
                    <i class="fa-solid fa-check mr-1"></i>
                    The lost and found reports will be marked as Completed.
                </li>

                <li>
                    <i class="fa-solid fa-check mr-1"></i>
                    Both students will be notified.
                </li>

            </ul>

            <p class="text-[11px] font-bold text-amber-700 mt-4">
                This action cannot be undone.
            </p>

        </div>

        <!-- MODAL BUTTONS -->
        <div class="flex flex-col-reverse sm:flex-row gap-3 p-6 pt-0">

            <button
                type="button"
                onclick="closeCompletionModal()"
                class="flex-1 px-4 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-bold transition">
                Cancel
            </button>

            <button
                id="confirmCompletionButton"
                type="button"
                onclick="confirmCompletion()"
                class="flex-1 px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition">
                Yes, Mark as Completed
            </button>

        </div>

    </div>
</div>

<!-- ================================================== -->
<!-- JAVASCRIPT -->
<!-- ================================================== -->

<script>
    let selectedCompletionForm = null;

    // MOBILE SIDEBAR
    function openSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.remove('hidden');
        sidebar.classList.add('sidebar-open');

        overlay.classList.remove('hidden');

        document.body.classList.add('sidebar-open');
    }

    function closeSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.remove('sidebar-open');

        overlay.classList.add('hidden');

        document.body.classList.remove('sidebar-open');

        if (window.innerWidth < 768) {
            sidebar.classList.add('hidden');
        }
    }

    // Close mobile sidebar after selecting a navigation link.
    document.querySelectorAll('#adminSidebar nav a').forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth < 768) {
                closeSidebar();
            }
        });
    });

    // PROFILE DROPDOWN
    function toggleProfileDropdown() {
        const dropdown = document.getElementById('profileDropdown');
        dropdown.classList.toggle('hidden');
    }

    // Close profile dropdown when clicking outside.
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('profileDropdown');
        const button = document.getElementById('profileButton');

        if (
            dropdown &&
            button &&
            !dropdown.contains(event.target) &&
            !button.contains(event.target)
        ) {
            dropdown.classList.add('hidden');
        }
    });

    // OPEN COMPLETION MODAL
    function openCompletionModal(button) {
        selectedCompletionForm = button.closest('form');

        if (!selectedCompletionForm) {
            return;
        }

        const itemName =
            selectedCompletionForm.dataset.itemName || 'Selected Item';

        document.getElementById('completionItemName').textContent = itemName;

        const modal = document.getElementById('completionModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.classList.add('modal-show');

        document.body.classList.add('sidebar-open');
    }

    // CLOSE COMPLETION MODAL
    function closeCompletionModal() {
        const modal = document.getElementById('completionModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.classList.remove('modal-show');

        selectedCompletionForm = null;

        document.body.classList.remove('sidebar-open');

        const button = document.getElementById('confirmCompletionButton');

        button.disabled = false;
        button.innerHTML = 'Yes, Mark as Completed';

        button.classList.remove('opacity-60', 'cursor-not-allowed');
    }

    // CONFIRM COMPLETION
    function confirmCompletion() {
        if (!selectedCompletionForm) {
            return;
        }

        const form = selectedCompletionForm;
        const button = document.getElementById('confirmCompletionButton');

        button.disabled = true;

        button.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Processing...';

        button.classList.add('opacity-60', 'cursor-not-allowed');

        const originalButton = form.querySelector('button[type="button"]');

        if (originalButton) {
            originalButton.disabled = true;

            originalButton.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Processing...';

            originalButton.classList.add('opacity-60', 'cursor-not-allowed');
        }

        // Submit the original Laravel form with its CSRF token.
        form.submit();
    }

    // PREVENT ACCIDENTAL FORM SUBMISSION
    function submitCompletionForm(event) {
        event.preventDefault();
        return false;
    }

    // ESCAPE KEY SUPPORT
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeCompletionModal();
            closeSidebar();

            const dropdown = document.getElementById('profileDropdown');

            if (dropdown) {
                dropdown.classList.add('hidden');
            }
        }
    });

    // RESPONSIVE SIDEBAR RESET
    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (window.innerWidth >= 768) {
            sidebar.classList.remove('hidden', 'sidebar-open');

            overlay.classList.add('hidden');

            document.body.classList.remove('sidebar-open');
        } else {
            sidebar.classList.remove('sidebar-open');

            sidebar.classList.add('hidden');

            overlay.classList.add('hidden');

            document.body.classList.remove('sidebar-open');
        }
    });
</script>

</body>
</html><?php /**PATH C:\Users\tacer\Desktop\campustrace-api\resources\views/admin/claim-schedules.blade.php ENDPATH**/ ?>