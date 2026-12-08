
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>Verification Requests | CampusTrace Admin</title>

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

        /* COMPACT VERIFICATION TABLE */
        .verification-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .verification-table th,
        .verification-table td {
            padding: 12px 10px;
            overflow-wrap: anywhere;
            word-wrap: break-word;
            vertical-align: middle;
        }

        .verification-table thead th {
            white-space: normal;
        }

        .verification-table tbody tr {
            transition: background .2s ease;
        }

        .verification-table tbody tr:hover {
            background: #f8fafc;
        }

        /* TABLE COLUMN WIDTHS */
        .verification-table th:nth-child(1) { width: 7%; }
        .verification-table th:nth-child(2) { width: 14%; }
        .verification-table th:nth-child(3) { width: 10%; }
        .verification-table th:nth-child(4) { width: 9%; }
        .verification-table th:nth-child(5) { width: 9%; }
        .verification-table th:nth-child(6) { width: 10%; }
        .verification-table th:nth-child(7) { width: 8%; }
        .verification-table th:nth-child(8) { width: 7%; }
        .verification-table th:nth-child(9) { width: 8%; }
        .verification-table th:nth-child(10) { width: 8%; }
        .verification-table th:nth-child(11) { width: 10%; }

        @media (max-width: 1200px) {
            .verification-table {
                min-width: 1200px;
            }
        }

        @media (min-width: 1201px) {
            .verification-table {
                min-width: 100%;
            }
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

    $isSuperAdmin = $currentAdmin && $currentAdmin->role === 'super_admin';

    $adminRoleLabel = $isSuperAdmin
        ? 'Super Administrator'
        : 'Administrator';

    $totalVerifications = $verifications->count();

    $pendingCount = $verifications->filter(function ($verification) {
        $status = strtolower(trim((string) ($verification->status ?? 'pending')));
        return $status === 'pending';
    })->count();

    $approvedCount = $verifications->filter(function ($verification) {
        $status = strtolower(trim((string) ($verification->status ?? '')));
        return in_array($status, ['approved', 'completed'], true);
    })->count();

    $rejectedCount = $verifications->filter(function ($verification) {
        $status = strtolower(trim((string) ($verification->status ?? '')));
        return $status === 'rejected';
    })->count();

    $completedCount = $verifications->filter(function ($verification) {
        $status = strtolower(trim((string) ($verification->status ?? '')));
        return $status === 'completed';
    })->count();
?>

<div class="min-h-screen flex">

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebarOverlay"
         class="hidden fixed inset-0 bg-slate-950/60 z-50 md:hidden">
    </div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="sidebar w-72 shrink-0 bg-slate-900 text-slate-300 p-5 hidden md:flex flex-col border-r border-slate-800">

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

            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                Dashboard
            </a>

            <a href="<?php echo e(route('admin.verifications')); ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-900/30">
                <i class="fa-solid fa-shield-halved w-5 text-center"></i>
                Verification Requests

                <?php if($pendingCount > 0): ?>
                    <span class="ml-auto min-w-5 h-5 px-1 rounded-full bg-white/20 text-white text-[10px] flex items-center justify-center">
                        <?php echo e($pendingCount > 99 ? '99+' : $pendingCount); ?>

                    </span>
                <?php endif; ?>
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
                        aria-label="Open navigation"
                        class="md:hidden mt-1 w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">
                        CampusTrace Administration
                    </p>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Verification Requests
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Review and manage student item ownership verification requests.
                    </p>
                </div>
            </div>

            <!-- PROFILE DROPDOWN -->
            <div class="flex items-center justify-end">

                <div class="relative" id="profileDropdownContainer">

                    <button id="profileButton"
                            type="button"
                            aria-expanded="false"
                            aria-controls="profileMenu"
                            class="flex items-center gap-2 sm:gap-3 bg-white border border-slate-200 px-2 sm:px-3 py-2 rounded-xl shadow-sm hover:bg-slate-50 transition">

                        <?php if($currentAdmin && $currentAdmin->profile_picture): ?>

                            <img
                                src="<?php echo e($currentAdmin->profile_picture); ?>"
                                alt="Admin Profile"
                                class="w-9 h-9 rounded-full object-cover border border-slate-200"
                            >

                        <?php else: ?>

                            <div class="w-9 h-9 rounded-full
                                <?php echo e($isSuperAdmin ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'); ?>

                                font-extrabold flex items-center justify-center text-sm">

                                <?php echo e(strtoupper(substr($currentAdmin->name ?? 'A', 0, 1))); ?>


                            </div>

                        <?php endif; ?>

                        <div class="text-left hidden sm:block">

                            <p class="text-[9px] uppercase font-extrabold tracking-wider
                                <?php echo e($isSuperAdmin ? 'text-purple-600' : 'text-slate-400'); ?>">
                                <?php echo e($adminRoleLabel); ?>

                            </p>

                            <p class="font-bold text-xs text-slate-800 max-w-32 truncate">
                                <?php echo e($currentAdmin->name ?? 'Administrator'); ?>

                            </p>

                        </div>

                        <i id="profileArrow"
                           class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform">
                        </i>

                    </button>

                    <!-- PROFILE MENU -->
                    <div id="profileMenu"
                         class="hidden absolute right-0 mt-3 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">

                        <div class="px-5 py-4 border-b border-slate-100">

                            <p class="font-extrabold text-slate-900 text-sm">
                                <?php echo e($currentAdmin->name ?? 'Administrator'); ?>

                            </p>

                            <p class="text-xs text-slate-500 mt-1 break-all">
                                <?php echo e($currentAdmin->email ?? ''); ?>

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

        <!-- FLASH MESSAGES -->
        <?php if(session('success')): ?>
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800">
                <i class="fa-solid fa-circle-check mt-0.5"></i>
                <div class="text-sm font-semibold">
                    <?php echo e(session('success')); ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800">
                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                <div class="text-sm font-semibold">
                    <?php echo e(session('error')); ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800">

                <div class="flex items-center gap-2 font-bold text-sm mb-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Please check the following:
                </div>

                <ul class="list-disc pl-5 text-xs space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

            </div>
        <?php endif; ?>

        <!-- WELCOME BANNER -->
        <section class="mb-7">

            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 rounded-2xl p-5 sm:p-7 text-white shadow-lg shadow-blue-900/10">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>

                        <p class="text-blue-100 text-xs font-semibold mb-1">
                            Verification Management
                        </p>

                        <h3 class="text-xl sm:text-2xl font-extrabold">
                            Review Student Requests
                        </h3>

                        <p class="text-blue-100 text-xs sm:text-sm mt-2 max-w-xl">
                            Check the submitted item information, AI match confidence, and supporting photos before approving or rejecting ownership verification requests.
                        </p>

                    </div>

                    <div class="hidden sm:flex w-14 h-14 rounded-2xl bg-white/15 items-center justify-center shrink-0">
                        <i class="fa-solid fa-shield-halved text-2xl"></i>
                    </div>

                </div>
            </div>
        </section>

        <!-- STATISTICS -->
        <section class="mb-8">

            <div class="mb-4">
                <h3 class="font-extrabold text-slate-900 text-base">
                    Verification Overview
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Current status of submitted verification requests.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                <!-- TOTAL -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Total Requests
                            </p>

                            <h3 class="text-3xl font-extrabold text-slate-900 mt-3">
                                <?php echo e($totalVerifications); ?>

                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="fa-solid fa-clipboard-list text-xl"></i>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-3">
                        All submitted requests
                    </p>
                </div>

                <!-- PENDING -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Pending
                            </p>

                            <h3 class="text-3xl font-extrabold text-amber-600 mt-3">
                                <?php echo e($pendingCount); ?>

                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fa-solid fa-clock text-xl"></i>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-3">
                        Waiting for admin review
                    </p>
                </div>

                <!-- APPROVED -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Approved
                            </p>

                            <h3 class="text-3xl font-extrabold text-emerald-600 mt-3">
                                <?php echo e($approvedCount); ?>

                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-xl"></i>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-3">
                        Includes completed claims
                    </p>
                </div>

                <!-- REJECTED -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Rejected
                            </p>

                            <h3 class="text-3xl font-extrabold text-rose-600 mt-3">
                                <?php echo e($rejectedCount); ?>

                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <i class="fa-solid fa-circle-xmark text-xl"></i>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-3">
                        Requests not approved
                    </p>
                </div>

                <!-- COMPLETED -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Completed
                            </p>

                            <h3 class="text-3xl font-extrabold text-blue-600 mt-3">
                                <?php echo e($completedCount); ?>

                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="fa-solid fa-check-double text-xl"></i>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-3">
                        Successfully claimed by students
                    </p>
                </div>

            </div>
        </section>

        <!-- VERIFICATION REQUESTS TABLE -->
        <section>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">

                <div>
                    <h3 class="text-base font-extrabold text-slate-900">
                        Submitted Verification Requests
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Review student information, AI match confidence, and submitted item details.
                    </p>
                </div>

                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-white border border-slate-200 px-3 py-2 rounded-lg w-fit">
                    <?php echo e($totalVerifications); ?> Requests
                </span>

            </div>

            <?php if($verifications->isEmpty()): ?>

                <!-- EMPTY STATE -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 sm:p-14 text-center">

                    <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-shield-halved text-2xl"></i>
                    </div>

                    <h3 class="text-base font-extrabold text-slate-800">
                        No Verification Requests
                    </h3>

                    <p class="text-xs text-slate-500 mt-2 max-w-sm mx-auto leading-relaxed">
                        There are currently no student verification requests to review. New requests will appear here when submitted.
                    </p>

                </div>

            <?php else: ?>

                <!-- TABLE CONTAINER -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                    <!-- TABLE TOP INFORMATION -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 p-4 sm:px-5 border-b border-slate-100">

                        <div>
                            <p class="text-sm font-extrabold text-slate-800">
                                Verification Records
                            </p>

                            <p class="text-[11px] text-slate-400 mt-1">
                                All submitted student ownership requests
                            </p>
                        </div>

                        <div class="flex items-center gap-2 text-[10px] text-slate-500 font-semibold">
                            <i class="fa-solid fa-table text-blue-500"></i>
                            Table View
                        </div>

                    </div>

                    <!-- RESPONSIVE TABLE -->
                    <div class="overflow-x-auto custom-scrollbar">

                        <table class="verification-table text-left">

                            <thead class="bg-slate-50 border-b border-slate-200">

                                <tr class="text-[10px] uppercase tracking-wider text-slate-500">

                                    <th class="font-extrabold">Request ID</th>
                                    <th class="font-extrabold">Student Information</th>
                                    <th class="font-extrabold">Item Name</th>
                                    <th class="font-extrabold">AI Match</th>
                                    <th class="font-extrabold">Brand / Color</th>
                                    <th class="font-extrabold">Last Seen Location</th>
                                    <th class="font-extrabold">Date Lost</th>
                                    <th class="font-extrabold">Item Image</th>
                                    <th class="font-extrabold">Status</th>
                                    <th class="font-extrabold">Date Submitted</th>
                                    <th class="font-extrabold text-center">Actions</th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                <?php $__currentLoopData = $verifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <?php
                                        $status = strtolower(trim((string) ($verification->status ?? 'pending')));

                                        $imagePath = $verification->photo_url ?: $verification->image_url;

                                        if (
                                            $imagePath &&
                                            !\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://'])
                                        ) {
                                            $imagePath = \Illuminate\Support\Facades\Storage::url($imagePath);
                                        }

                                        $studentName = $verification->user->name ?? 'Unknown Student';

                                        $rawConfidence = $verification->match_confidence ?? null;

                                        $matchPercentage = is_numeric($rawConfidence)
                                            ? (float) $rawConfidence
                                            : null;

                                        if ($matchPercentage !== null && $matchPercentage > 0 && $matchPercentage <= 1) {
                                            $matchPercentage *= 100;
                                        }

                                        $matchPercentage = $matchPercentage !== null
                                            ? max(0, min(100, $matchPercentage))
                                            : null;

                                        if ($matchPercentage !== null) {
                                            $matchPercentage = round($matchPercentage, 1);
                                        }

                                        $matchColor = $matchPercentage === null
                                            ? 'text-slate-500 bg-slate-50 border-slate-200'
                                            : ($matchPercentage >= 80
                                                ? 'text-emerald-700 bg-emerald-50 border-emerald-200'
                                                : ($matchPercentage >= 50
                                                    ? 'text-amber-700 bg-amber-50 border-amber-200'
                                                    : 'text-rose-700 bg-rose-50 border-rose-200'));

                                        $progressColor = $matchPercentage === null
                                            ? 'bg-slate-300'
                                            : ($matchPercentage >= 80
                                                ? 'bg-emerald-500'
                                                : ($matchPercentage >= 50
                                                    ? 'bg-amber-500'
                                                    : 'bg-rose-500'));

                                        $matchLabel = $matchPercentage === null
                                            ? 'Not available'
                                            : ($matchPercentage >= 80
                                                ? 'High Match'
                                                : ($matchPercentage >= 50
                                                    ? 'Moderate Match'
                                                    : 'Low Match'));

                                        $statusStyles = [
                                            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        ];

                                        $statusIcons = [
                                            'pending' => 'fa-clock',
                                            'approved' => 'fa-circle-check',
                                            'rejected' => 'fa-circle-xmark',
                                            'completed' => 'fa-check-double',
                                        ];

                                        $statusLabels = [
                                            'pending' => 'Pending Review',
                                            'approved' => 'Approved',
                                            'rejected' => 'Rejected',
                                            'completed' => 'Completed',
                                        ];

                                        $statusClass = $statusStyles[$status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                                        $statusIcon = $statusIcons[$status] ?? 'fa-circle-info';
                                        $statusLabel = $statusLabels[$status] ?? ucfirst($status);
                                    ?>

                                    <tr>

                                        <!-- REQUEST ID -->
                                        <td>
                                            <span class="inline-flex items-center px-2 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-extrabold">
                                                #<?php echo e($verification->id); ?>

                                            </span>
                                        </td>

                                        <!-- STUDENT INFORMATION -->
                                        <td>
                                            <div class="flex items-center gap-2 min-w-0">

                                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-extrabold text-xs shrink-0">
                                                    <?php echo e(strtoupper(substr($studentName, 0, 1))); ?>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-[11px] font-extrabold text-slate-800 break-words">
                                                        <?php echo e($studentName); ?>

                                                    </p>

                                                    <p class="text-[10px] text-slate-500 mt-1 break-all">
                                                        <?php echo e($verification->user->email ?? 'No email available'); ?>

                                                    </p>

                                                    <?php if(!empty($verification->user->student_id)): ?>
                                                        <p class="text-[9px] text-slate-400 mt-1 break-all">
                                                            ID: <?php echo e($verification->user->student_id); ?>

                                                        </p>
                                                    <?php endif; ?>

                                                </div>
                                            </div>
                                        </td>

                                        <!-- ITEM NAME -->
                                        <td>
                                            <p class="text-[11px] font-extrabold text-slate-800 break-words">
                                                <?php echo e($verification->item_name ?? 'Unnamed Item'); ?>

                                            </p>
                                        </td>

                                        <!-- AI MATCH PERCENTAGE -->
                                        <td>
                                            <div>

                                                <?php if($matchPercentage !== null): ?>

                                                    <span class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg border text-[10px] font-extrabold <?php echo e($matchColor); ?>">
                                                        <i class="fa-solid fa-robot"></i>
                                                        <?php echo e(number_format($matchPercentage, 1)); ?>%
                                                    </span>

                                                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2 overflow-hidden">
                                                        <div
                                                            class="h-full rounded-full transition-all duration-500 <?php echo e($progressColor); ?>"
                                                            style="width: <?php echo e($matchPercentage); ?>%">
                                                        </div>
                                                    </div>

                                                    <p class="text-[9px] font-bold mt-1 <?php echo e($matchPercentage >= 80 ? 'text-emerald-600' : ($matchPercentage >= 50 ? 'text-amber-600' : 'text-rose-600')); ?>">
                                                        <?php echo e($matchLabel); ?>

                                                    </p>

                                                <?php else: ?>

                                                    <span class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg border text-[9px] font-bold text-slate-500 bg-slate-50 border-slate-200">
                                                        <i class="fa-solid fa-circle-info"></i>
                                                        Not available
                                                    </span>

                                                    <p class="text-[9px] text-slate-400 mt-1">
                                                        No AI score saved
                                                    </p>

                                                <?php endif; ?>

                                            </div>
                                        </td>

                                        <!-- BRAND / COLOR -->
                                        <td>
                                            <div class="space-y-1">
                                                <p class="text-[11px] font-bold text-slate-700">
                                                    <?php echo e($verification->brand ?: 'No brand'); ?>

                                                </p>

                                                <p class="text-[10px] text-slate-500">
                                                    Color: <?php echo e($verification->color ?: 'Not specified'); ?>

                                                </p>
                                            </div>
                                        </td>

                                        <!-- LOCATION -->
                                        <td>
                                            <div class="flex items-start gap-1.5">

                                                <i class="fa-solid fa-location-dot text-blue-500 mt-0.5 text-xs shrink-0"></i>

                                                <span class="text-[11px] text-slate-600 leading-relaxed">
                                                    <?php echo e($verification->lost_location ?: 'Not specified'); ?>

                                                </span>

                                            </div>
                                        </td>

                                        <!-- DATE LOST -->
                                        <td>
                                            <p class="text-[10px] font-semibold text-slate-700">
                                                <?php echo e($verification->date_lost
                                                    ? \Illuminate\Support\Carbon::parse($verification->date_lost)->format('M j, Y')
                                                    : 'Not specified'); ?>

                                            </p>
                                        </td>

                                        <!-- ITEM IMAGE -->
                                        <td>

                                            <?php if($imagePath): ?>

                                                <button
                                                    type="button"
                                                    class="preview-image-button group relative w-12 h-12 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 block"
                                                    data-image="<?php echo e($imagePath); ?>"
                                                    data-name="<?php echo e($verification->item_name ?? 'Verification Item'); ?>"
                                                    aria-label="Preview item image"
                                                >

                                                    <img
                                                        src="<?php echo e($imagePath); ?>"
                                                        alt="<?php echo e($verification->item_name ?? 'Verification Item'); ?>"
                                                        loading="lazy"
                                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-300"
                                                        onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                                    >

                                                    <div class="hidden absolute inset-0 flex items-center justify-center text-slate-400">
                                                        <i class="fa-regular fa-image text-xl"></i>
                                                    </div>

                                                    <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/30 flex items-center justify-center transition">
                                                        <i class="fa-solid fa-magnifying-glass-plus text-white opacity-0 group-hover:opacity-100 text-sm"></i>
                                                    </div>

                                                </button>

                                            <?php else: ?>

                                                <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                                    <i class="fa-regular fa-image text-lg"></i>
                                                </div>

                                                <p class="text-[9px] text-slate-400 mt-1">
                                                    No image
                                                </p>

                                            <?php endif; ?>

                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <span class="inline-flex items-center gap-1 px-2 py-1.5 rounded-full border text-[9px] font-extrabold <?php echo e($statusClass); ?>">
                                                <i class="fa-solid <?php echo e($statusIcon); ?>"></i>
                                                <?php echo e($statusLabel); ?>

                                            </span>
                                        </td>

                                        <!-- DATE SUBMITTED -->
                                        <td>
                                            <div>

                                                <p class="text-[10px] font-bold text-slate-700">
                                                    <?php echo e($verification->created_at
                                                        ? $verification->created_at->format('M j, Y')
                                                        : 'Unavailable'); ?>

                                                </p>

                                                <p class="text-[9px] text-slate-400 mt-1">
                                                    <?php echo e($verification->created_at
                                                        ? $verification->created_at->format('g:i A')
                                                        : ''); ?>

                                                </p>

                                            </div>
                                        </td>

                                        <!-- ACTIONS -->
                                        <td>

                                            <div class="flex items-center justify-center gap-1 flex-wrap">

                                                <?php if($status === 'pending'): ?>

                                                    <button
                                                        type="button"
                                                        class="decision-button w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white border border-emerald-200 flex items-center justify-center transition"
                                                        title="Approve verification"
                                                        aria-label="Approve verification"
                                                        data-action="<?php echo e(route('admin.verifications.approve', $verification->id)); ?>"
                                                        data-decision="approve"
                                                        data-item="<?php echo e($verification->item_name ?? 'this item'); ?>"
                                                    >
                                                        <i class="fa-solid fa-check text-xs"></i>
                                                    </button>

                                                    <button
                                                        type="button"
                                                        class="decision-button w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 flex items-center justify-center transition"
                                                        title="Reject verification"
                                                        aria-label="Reject verification"
                                                        data-action="<?php echo e(route('admin.verifications.reject', $verification->id)); ?>"
                                                        data-decision="reject"
                                                        data-item="<?php echo e($verification->item_name ?? 'this item'); ?>"
                                                    >
                                                        <i class="fa-solid fa-xmark text-xs"></i>
                                                    </button>

                                                <?php elseif($status === 'approved'): ?>

                                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold text-emerald-700 bg-emerald-50 px-2 py-2 rounded-lg border border-emerald-100">
                                                        <i class="fa-solid fa-circle-check"></i>
                                                        Approved
                                                    </span>

                                                <?php elseif($status === 'rejected'): ?>

                                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold text-rose-700 bg-rose-50 px-2 py-2 rounded-lg border border-rose-100">
                                                        <i class="fa-solid fa-circle-xmark"></i>
                                                        Rejected
                                                    </span>

                                                <?php elseif($status === 'completed'): ?>

                                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold text-blue-700 bg-blue-50 px-2 py-2 rounded-lg border border-blue-100">
                                                        <i class="fa-solid fa-check-double"></i>
                                                        Completed
                                                    </span>

                                                <?php else: ?>

                                                    <span class="text-[9px] font-bold text-slate-500 bg-slate-100 px-2 py-2 rounded-lg">
                                                        <?php echo e(ucfirst($status)); ?>

                                                    </span>

                                                <?php endif; ?>

                                            </div>
                                        </td>

                                    </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>

                        </table>

                    </div>

                    <!-- TABLE FOOTER -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-5 py-4 border-t border-slate-100 bg-slate-50">

                        <p class="text-[11px] text-slate-500">
                            Showing <span class="font-extrabold text-slate-700"><?php echo e($totalVerifications); ?></span> verification request(s)
                        </p>

                        <p class="text-[10px] text-slate-400">
                            <i class="fa-solid fa-arrows-left-right mr-1"></i>
                            Scroll horizontally to view all columns when necessary
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </section>

        <!-- FOOTER -->
        <footer class="mt-8 pt-5 border-t border-slate-200 text-center">

            <p class="text-[11px] text-slate-400">
                © <?php echo e(date('Y')); ?> CampusTrace. All rights reserved.
            </p>

        </footer>

    </main>

</div>

<!-- APPROVE / REJECT CONFIRMATION MODAL -->

<div id="decisionModal"
     class="hidden fixed inset-0 z-[80] modal-backdrop flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">

        <div class="p-6 text-center">

            <div id="decisionIcon"
                 class="w-14 h-14 rounded-2xl mx-auto mb-4 flex items-center justify-center">

                <i id="decisionIconElement" class="text-2xl"></i>

            </div>

            <h3 id="decisionTitle"
                class="text-lg font-extrabold text-slate-900">
                Confirm Decision
            </h3>

            <p id="decisionMessage"
               class="text-xs text-slate-500 leading-relaxed mt-2">
                Are you sure you want to continue?
            </p>

            <p id="decisionItem"
               class="text-sm font-extrabold text-slate-800 mt-3 break-words">
            </p>

        </div>

        <form id="decisionForm" method="POST">

            <?php echo csrf_field(); ?>

            <div class="flex items-center gap-3 px-6 pb-6">

                <button id="cancelDecision"
                        type="button"
                        class="flex-1 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Cancel
                </button>

                <button id="confirmDecision"
                        type="submit"
                        class="flex-1 px-4 py-3 rounded-xl text-white text-xs font-extrabold transition">
                    Confirm
                </button>

            </div>

        </form>

    </div>

</div>

<!-- IMAGE PREVIEW MODAL -->

<div id="imagePreviewModal"
     class="hidden fixed inset-0 z-[90] modal-backdrop flex items-center justify-center p-3 sm:p-5">

    <div class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl overflow-hidden">

        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">

            <div class="min-w-0">

                <p class="text-[10px] font-extrabold text-blue-600 uppercase tracking-wider">
                    Verification Image
                </p>

                <h3 id="previewImageTitle"
                    class="text-sm font-extrabold text-slate-900 mt-1 truncate">
                    Item Image
                </h3>

            </div>

            <button id="closeImagePreview"
                    type="button"
                    aria-label="Close image preview"
                    class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-800 flex items-center justify-center transition">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <div class="p-3 sm:p-5 bg-slate-50">

            <img id="previewImage"
                 src=""
                 alt="Verification item preview"
                 class="w-full max-h-[70vh] object-contain rounded-xl">

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

// MOBILE SIDEBAR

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

openSidebarButton?.addEventListener('click', openSidebar);
closeSidebarButton?.addEventListener('click', closeSidebar);
sidebarOverlay?.addEventListener('click', closeSidebar);

window.addEventListener('resize', function () {

    if (window.innerWidth >= 768) {

        sidebar.classList.remove('hidden', 'sidebar-open');
        sidebarOverlay.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');

    } else {

        sidebar.classList.add('hidden');

    }

});

// PROFILE DROPDOWN

const profileButton = document.getElementById('profileButton');
const profileMenu = document.getElementById('profileMenu');

const profileDropdownContainer = document.getElementById('profileDropdownContainer');
const profileArrow = document.getElementById('profileArrow');

profileButton?.addEventListener('click', function (event) {

    event.stopPropagation();

    profileMenu.classList.toggle('hidden');

    const isOpen = !profileMenu.classList.contains('hidden');

    profileButton.setAttribute('aria-expanded', String(isOpen));

    profileArrow.classList.toggle('rotate-180', isOpen);

});

document.addEventListener('click', function (event) {

    if (
        profileDropdownContainer &&
        !profileDropdownContainer.contains(event.target)
    ) {

        profileMenu.classList.add('hidden');

        profileButton.setAttribute('aria-expanded', 'false');

        profileArrow.classList.remove('rotate-180');

    }

});

// DECISION MODAL

const decisionModal = document.getElementById('decisionModal');
const decisionForm = document.getElementById('decisionForm');

const decisionIcon = document.getElementById('decisionIcon');
const decisionIconElement = document.getElementById('decisionIconElement');

const decisionTitle = document.getElementById('decisionTitle');
const decisionMessage = document.getElementById('decisionMessage');
const decisionItem = document.getElementById('decisionItem');

const confirmDecision = document.getElementById('confirmDecision');
const cancelDecision = document.getElementById('cancelDecision');

function openDecisionModal(button) {

    const action = button.dataset.action;
    const decision = button.dataset.decision;
    const itemName = button.dataset.item;

    decisionForm.action = action;

    decisionItem.textContent = itemName;

    if (decision === 'approve') {

        decisionTitle.textContent = 'Approve Verification?';

        decisionMessage.textContent =
            'Are you sure you want to approve this student verification request? The student will be notified of the decision.';

        decisionIcon.className =
            'w-14 h-14 rounded-2xl mx-auto mb-4 flex items-center justify-center bg-emerald-50 text-emerald-600';

        decisionIconElement.className =
            'fa-solid fa-check text-2xl';

        confirmDecision.textContent = 'Yes, Approve';

        confirmDecision.className =
            'flex-1 px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold transition';

    } else {

        decisionTitle.textContent = 'Reject Verification?';

        decisionMessage.textContent =
            'Are you sure you want to reject this student verification request? Please review the submitted information before proceeding.';

        decisionIcon.className =
            'w-14 h-14 rounded-2xl mx-auto mb-4 flex items-center justify-center bg-rose-50 text-rose-600';

        decisionIconElement.className =
            'fa-solid fa-xmark text-2xl';

        confirmDecision.textContent = 'Yes, Reject';

        confirmDecision.className =
            'flex-1 px-4 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold transition';

    }

    decisionModal.classList.remove('hidden');

    document.body.classList.add('overflow-hidden');

}

function closeDecisionModal() {

    decisionModal.classList.add('hidden');

    document.body.classList.remove('overflow-hidden');

}

document.querySelectorAll('.decision-button').forEach(button => {

    button.addEventListener('click', function () {

        openDecisionModal(this);

    });

});

cancelDecision.addEventListener('click', closeDecisionModal);

decisionModal.addEventListener('click', function (event) {

    if (event.target === decisionModal) {
        closeDecisionModal();
    }

});

// IMAGE PREVIEW MODAL

const imagePreviewModal = document.getElementById('imagePreviewModal');

const previewImage = document.getElementById('previewImage');
const previewImageTitle = document.getElementById('previewImageTitle');

const closeImagePreviewButton = document.getElementById('closeImagePreview');

function openImagePreview(button) {

    const image = button.dataset.image;
    const name = button.dataset.name;

    previewImage.src = image;

    previewImageTitle.textContent = name || 'Item Image';

    imagePreviewModal.classList.remove('hidden');

    document.body.classList.add('overflow-hidden');

}

function closeImagePreview() {

    imagePreviewModal.classList.add('hidden');

    previewImage.removeAttribute('src');

    document.body.classList.remove('overflow-hidden');

}

document.querySelectorAll('.preview-image-button').forEach(button => {

    button.addEventListener('click', function () {

        openImagePreview(this);

    });

});

closeImagePreviewButton.addEventListener('click', closeImagePreview);

imagePreviewModal.addEventListener('click', function (event) {

    if (event.target === imagePreviewModal) {
        closeImagePreview();
    }

});

// ESCAPE KEY

document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {

        closeSidebar();

        closeDecisionModal();

        closeImagePreview();

        profileMenu?.classList.add('hidden');

        profileButton?.setAttribute('aria-expanded', 'false');

        profileArrow?.classList.remove('rotate-180');

    }

});

</script>

</body>
</html>
<?php /**PATH C:\Users\tacer\Desktop\campustrace-api\resources\views/admin/verifications.blade.php ENDPATH**/ ?>