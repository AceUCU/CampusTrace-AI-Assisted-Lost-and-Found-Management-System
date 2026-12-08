
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>View All Items | CampusTrace Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .stat-card {
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }

        .table-row {
            transition: background-color 0.2s ease;
        }

        .table-row:hover {
            background-color: #f8fafc;
        }

        .item-image {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 12px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .search-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        .modal-overlay {
            display: none;
        }

        .modal-overlay.active {
            display: flex;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

@php
    $lostItems = $lostItems ?? collect();
    $foundItems = $foundItems ?? collect();

    $totalLost = $lostItems->count();
    $totalFound = $foundItems->count();
    $totalItems = $totalLost + $totalFound;
@endphp

<div class="min-h-screen">

    <!-- TOP HEADER -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-[1600px] mx-auto px-5 sm:px-8 py-4">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center overflow-hidden">
                        <img
                            src="{{ asset('images/campustrace-logo.png') }}"
                            alt="CampusTrace Logo"
                            class="w-full h-full object-contain"
                        >
                    </div>

                    <div>
                        <h1 class="text-lg font-extrabold text-slate-900 tracking-tight">
                            CampusTrace
                        </h1>

                        <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">
                            Admin Portal
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">

                    <span class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                        <i class="fa-solid fa-shield-halved text-blue-600"></i>
                        Administrator
                    </span>

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition shadow-sm"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Dashboard
                    </a>

                </div>
            </div>
        </div>
    </header>


    <!-- MAIN CONTENT -->
    <main class="max-w-[1600px] mx-auto px-5 sm:px-8 py-8">

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if (session('error'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
                <i class="fa-solid fa-circle-exclamation text-lg"></i>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        @endif


        <!-- PAGE TITLE -->
        <div class="mb-8">

            <div class="flex items-center gap-2 text-xs text-slate-400 font-medium mb-3">
                <i class="fa-solid fa-house"></i>
                <span>Admin</span>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <span class="text-blue-600">View All Items</span>
            </div>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">

                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        View All Items
                    </h2>

                    <p class="text-sm text-slate-500 mt-2 max-w-2xl">
                        Manage and monitor all lost and found item reports submitted by students.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">

                    <!-- ADD FOUND ITEM BUTTON -->
                    <button
                        type="button"
                        id="openAddFoundModal"
                        class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl text-sm font-bold transition shadow-sm"
                    >
                        <i class="fa-solid fa-plus"></i>
                        Add Found Item
                    </button>

                    <div class="flex items-center justify-center gap-2 text-xs text-slate-500 bg-white border border-slate-200 rounded-xl px-4 py-3">
                        <i class="fa-regular fa-calendar text-blue-600"></i>
                        <span>Today:</span>
                        <span class="font-bold text-slate-800">{{ now()->format('M d, Y') }}</span>
                    </div>

                </div>
            </div>
        </div>


        <!-- STATISTICS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">

            <div class="stat-card bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                            Total Reports
                        </p>

                        <h3 class="text-3xl font-extrabold text-slate-900 mt-3">
                            {{ $totalItems }}
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            All item submissions
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                            Lost Items
                        </p>

                        <h3 class="text-3xl font-extrabold text-amber-600 mt-3">
                            {{ $totalLost }}
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Reports of missing items
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                            Found Items
                        </p>

                        <h3 class="text-3xl font-extrabold text-emerald-600 mt-3">
                            {{ $totalFound }}
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Reports of recovered items
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
            </div>

        </div>


        <!-- SEARCH -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-8 shadow-sm">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">
                        Item Report Directory
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Search for an item, student, category, or location.
                    </p>
                </div>

                <div class="relative w-full lg:w-[400px]">

                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>

                    <input
                        type="text"
                        id="itemSearch"
                        placeholder="Search item reports..."
                        class="search-input w-full border border-slate-200 rounded-xl pl-11 pr-10 py-3 text-sm text-slate-700 bg-slate-50 focus:bg-white transition"
                    >

                    <button
                        type="button"
                        id="clearSearch"
                        class="hidden absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"
                        aria-label="Clear search"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                </div>
            </div>
        </div>


        <!-- LOST ITEMS TABLE -->
        <section class="mb-10">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">
                            Lost Items
                        </h3>

                        <p class="text-xs text-slate-500">
                            Items reported missing by students.
                        </p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-2 bg-amber-50 text-amber-700 border border-amber-100 rounded-full px-3 py-1.5 text-xs font-bold w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    {{ $totalLost }} Reports
                </span>

            </div>


            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1200px] text-left">

                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr class="text-[10px] uppercase tracking-wider text-slate-500 font-extrabold">
                                <th class="px-5 py-4">Item Information</th>
                                <th class="px-5 py-4">Category / Brand</th>
                                <th class="px-5 py-4">Last Seen Location</th>
                                <th class="px-5 py-4">Date Lost</th>
                                <th class="px-5 py-4">Reported By</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Submitted</th>
                                <th class="px-5 py-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($lostItems as $item)

                                @php
                                    $status = strtolower($item->status ?? 'pending');

                                    $statusClass = match($status) {
                                        'found', 'approved', 'completed', 'released' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                        'matched' => 'bg-blue-50 text-blue-700 border border-blue-100',
                                        'rejected' => 'bg-rose-50 text-rose-700 border border-rose-100',
                                        default => 'bg-amber-50 text-amber-700 border border-amber-100',
                                    };

                                    $studentName = $item->user->name ?? 'Unavailable';
                                    $studentEmail = $item->user->email ?? 'No email';
                                    $studentId = $item->user->student_id ?? 'Not available';
                                @endphp

                                <tr class="table-row item-record" data-item-type="lost">

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">

                                            @if (!empty($item->image_url))
                                                <img
                                                    src="{{ $item->image_url }}"
                                                    alt="{{ $item->item_name }}"
                                                    class="item-image border border-slate-200"
                                                    loading="lazy"
                                                >
                                            @else
                                                <div class="item-image bg-slate-100 flex items-center justify-center text-slate-400">
                                                    <i class="fa-solid fa-image text-lg"></i>
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-800">
                                                    {{ $item->item_name ?? 'Unnamed Item' }}
                                                </p>

                                                <p class="text-[11px] text-slate-400 mt-1">
                                                    Lost Item Report
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-slate-700">
                                            {{ $item->category ?? 'Not specified' }}
                                        </p>

                                        <p class="text-[11px] text-slate-400 mt-1">
                                            {{ $item->brand ?? 'No brand' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2 text-xs text-slate-600 max-w-[190px]">
                                            <i class="fa-solid fa-location-dot text-slate-400"></i>
                                            <span>{{ $item->last_seen_location ?? 'Not provided' }}</span>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-semibold text-slate-700">
                                            {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('M d, Y') : 'Not provided' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-slate-700">
                                            {{ $studentName }}
                                        </p>

                                        <p class="text-[10px] text-slate-400 mt-1">
                                            {{ $studentId }}
                                        </p>

                                        <p class="text-[10px] text-slate-400">
                                            {{ $studentEmail }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="status-badge {{ $statusClass }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-semibold text-slate-700">
                                            {{ $item->created_at ? $item->created_at->format('M d, Y') : 'Not available' }}
                                        </p>

                                        <p class="text-[10px] text-slate-400 mt-1">
                                            {{ $item->created_at ? $item->created_at->format('h:i A') : '' }}
                                        </p>
                                    </td>

                                    <!-- DELETE LOST ITEM -->
                                    <td class="px-5 py-4 text-center">
                                        <form
                                            action="{{ route('admin.items.lost.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this lost item report? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold transition"
                                                title="Delete Lost Item"
                                            >
                                                <i class="fa-solid fa-trash-can"></i>
                                                Delete
                                            </button>
                                        </form>
                                    </td>

                                </tr>

                            @empty

                                <tr class="empty-row">
                                    <td colspan="8" class="px-5 py-14 text-center">
                                        <div class="w-14 h-14 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-4 text-xl">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                        </div>

                                        <h4 class="font-bold text-slate-800 text-sm">
                                            No Lost Item Reports
                                        </h4>

                                        <p class="text-xs text-slate-400 mt-2">
                                            Lost item reports submitted by students will appear here.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                            <tr class="no-search-results hidden">
                                <td colspan="8" class="px-5 py-10 text-center text-sm text-slate-400">
                                    No matching lost item reports found.
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-[11px] text-slate-500">
                        Total lost reports:
                        <span class="font-bold text-slate-700">{{ $totalLost }}</span>
                    </p>

                    <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                        Lost Items
                    </span>
                </div>
            </div>
        </section>


        <!-- FOUND ITEMS TABLE -->
        <section class="mb-10">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">
                            Found Items
                        </h3>

                        <p class="text-xs text-slate-500">
                            Items reported found by students and administrators.
                        </p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-full px-3 py-1.5 text-xs font-bold w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ $totalFound }} Reports
                </span>

            </div>


            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1200px] text-left">

                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr class="text-[10px] uppercase tracking-wider text-slate-500 font-extrabold">
                                <th class="px-5 py-4">Item Information</th>
                                <th class="px-5 py-4">Category / Brand</th>
                                <th class="px-5 py-4">Found Location</th>
                                <th class="px-5 py-4">Date Found</th>
                                <th class="px-5 py-4">Reported By</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Submitted</th>
                                <th class="px-5 py-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($foundItems as $item)

                                @php
                                    $status = strtolower($item->status ?? 'pending');

                                    $statusClass = match($status) {
                                        'found', 'approved', 'completed', 'released', 'active' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                        'matched' => 'bg-blue-50 text-blue-700 border border-blue-100',
                                        'rejected' => 'bg-rose-50 text-rose-700 border border-rose-100',
                                        default => 'bg-amber-50 text-amber-700 border border-amber-100',
                                    };

                                    $reporter = $item->user;
                                    $reporterName = $reporter->name ?? 'Unavailable';
                                    $reporterEmail = $reporter->email ?? 'No email';
                                    $reporterId = $reporter->student_id ?? 'Not available';
                                    $isAdminReporter = in_array(strtolower($reporter->role ?? ''), ['admin', 'super_admin']);
                                @endphp

                                <tr class="table-row item-record" data-item-type="found">

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">

                                            @if (!empty($item->image_url))
                                                <img
                                                    src="{{ $item->image_url }}"
                                                    alt="{{ $item->item_name }}"
                                                    class="item-image border border-slate-200"
                                                    loading="lazy"
                                                >
                                            @else
                                                <div class="item-image bg-slate-100 flex items-center justify-center text-slate-400">
                                                    <i class="fa-solid fa-image text-lg"></i>
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-800">
                                                    {{ $item->item_name ?? 'Unnamed Item' }}
                                                </p>

                                                <p class="text-[11px] text-slate-400 mt-1">
                                                    {{ $isAdminReporter ? 'Added by Administrator' : 'Found Item Report' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-slate-700">
                                            {{ $item->category ?? 'Not specified' }}
                                        </p>

                                        <p class="text-[11px] text-slate-400 mt-1">
                                            {{ $item->brand ?? 'No brand' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2 text-xs text-slate-600 max-w-[190px]">
                                            <i class="fa-solid fa-location-dot text-slate-400"></i>
                                            <span>{{ $item->found_location ?? 'Not provided' }}</span>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-semibold text-slate-700">
                                            {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('M d, Y') : 'Not provided' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-slate-700">
                                            {{ $reporterName }}
                                        </p>

                                        <p class="text-[10px] text-slate-400 mt-1">
                                            {{ $reporterId }}
                                        </p>

                                        <p class="text-[10px] text-slate-400">
                                            {{ $reporterEmail }}
                                        </p>

                                        @if ($isAdminReporter)
                                            <span class="inline-flex mt-1 text-[9px] font-bold uppercase tracking-wide text-blue-600 bg-blue-50 px-2 py-1 rounded-md">
                                                Admin
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="status-badge {{ $statusClass }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-semibold text-slate-700">
                                            {{ $item->created_at ? $item->created_at->format('M d, Y') : 'Not available' }}
                                        </p>

                                        <p class="text-[10px] text-slate-400 mt-1">
                                            {{ $item->created_at ? $item->created_at->format('h:i A') : '' }}
                                        </p>
                                    </td>

                                    <!-- DELETE FOUND ITEM -->
                                    <td class="px-5 py-4 text-center">
                                        <form
                                            action="{{ route('admin.items.found.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this found item report? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold transition"
                                                title="Delete Found Item"
                                            >
                                                <i class="fa-solid fa-trash-can"></i>
                                                Delete
                                            </button>
                                        </form>
                                    </td>

                                </tr>

                            @empty

                                <tr class="empty-row">
                                    <td colspan="8" class="px-5 py-14 text-center">
                                        <div class="w-14 h-14 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-4 text-xl">
                                            <i class="fa-solid fa-box-open"></i>
                                        </div>

                                        <h4 class="font-bold text-slate-800 text-sm">
                                            No Found Item Reports
                                        </h4>

                                        <p class="text-xs text-slate-400 mt-2">
                                            Found item reports submitted by students or administrators will appear here.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                            <tr class="no-search-results hidden">
                                <td colspan="8" class="px-5 py-10 text-center text-sm text-slate-400">
                                    No matching found item reports found.
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-[11px] text-slate-500">
                        Total found reports:
                        <span class="font-bold text-slate-700">{{ $totalFound }}</span>
                    </p>

                    <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                        Found Items
                    </span>
                </div>
            </div>
        </section>


        <!-- FOOTER -->
        <footer class="mt-12 border-t border-slate-200 pt-6 pb-4 text-center">
            <p class="text-xs font-semibold text-slate-500">
                © {{ date('Y') }} CampusTrace. All rights reserved.
            </p>

            <p class="text-[11px] text-slate-400 mt-1">
                AI-Assisted Lost-and-Found Management System
            </p>
        </footer>

    </main>
</div>


<!-- ADD FOUND ITEM MODAL -->
<div
    id="addFoundModal"
    class="modal-overlay fixed inset-0 z-[100] items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4"
    aria-hidden="true"
>
    <div
        class="bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl shadow-2xl"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
    >

        <!-- MODAL HEADER -->
        <div class="sticky top-0 z-10 bg-white border-b border-slate-100 px-6 py-5 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-box-open"></i>
                </div>

                <div>
                    <h3 id="modalTitle" class="text-lg font-extrabold text-slate-900">
                        Add Found Item
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Enter the details of an item recovered on campus.
                    </p>
                </div>
            </div>

            <button
                type="button"
                id="closeAddFoundModal"
                class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 transition"
                aria-label="Close modal"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>


        <!-- MODAL FORM -->
        <form
            action="{{ route('admin.items.found.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6"
        >
            @csrf

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4">
                    <div class="flex items-center gap-2 text-sm font-bold text-rose-700 mb-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Please correct the following:
                    </div>

                    <ul class="list-disc pl-5 text-xs text-rose-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <!-- ITEM NAME -->
                <div class="sm:col-span-2">
                    <label for="item_name" class="block text-xs font-bold text-slate-700 mb-2">
                        Item Name <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="item_name"
                        name="item_name"
                        value="{{ old('item_name') }}"
                        required
                        maxlength="255"
                        placeholder="e.g. Black Nike Backpack"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >

                    @error('item_name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- CATEGORY -->
                <div>
                    <label for="category" class="block text-xs font-bold text-slate-700 mb-2">
                        Category <span class="text-rose-500">*</span>
                    </label>

                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >
                        <option value="">Select Category</option>
                        @foreach (['Electronics', 'Bags', 'Clothing', 'Accessories', 'Documents', 'Books', 'Keys', 'Wallet', 'Others'] as $category)
                            <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    @error('category')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- BRAND -->
                <div>
                    <label for="brand" class="block text-xs font-bold text-slate-700 mb-2">
                        Brand
                    </label>

                    <input
                        type="text"
                        id="brand"
                        name="brand"
                        value="{{ old('brand') }}"
                        maxlength="255"
                        placeholder="e.g. Nike, Samsung, Apple"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >

                    @error('brand')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- FOUND LOCATION -->
                <div>
                    <label for="found_location" class="block text-xs font-bold text-slate-700 mb-2">
                        Found Location <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="found_location"
                        name="found_location"
                        value="{{ old('found_location') }}"
                        required
                        maxlength="255"
                        placeholder="e.g. Library, Room 201"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >

                    @error('found_location')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- DATE FOUND -->
                <div>
                    <label for="date" class="block text-xs font-bold text-slate-700 mb-2">
                        Date Found <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ old('date', now()->format('Y-m-d')) }}"
                        max="{{ now()->format('Y-m-d') }}"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >

                    @error('date')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- DESCRIPTION -->
                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-bold text-slate-700 mb-2">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Provide additional details about the found item..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none resize-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- IMAGE -->
                <div class="sm:col-span-2">
                    <label for="image" class="block text-xs font-bold text-slate-700 mb-2">
                        Item Image
                    </label>

                    <label
                        for="image"
                        class="flex flex-col items-center justify-center w-full min-h-[145px] border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 hover:bg-emerald-50 hover:border-emerald-400 transition cursor-pointer p-5"
                    >
                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-400 mb-3"></i>

                        <span class="text-sm font-bold text-slate-700">
                            Click to upload an image
                        </span>

                        <span class="text-xs text-slate-400 mt-1">
                            JPG, JPEG, PNG, or WEBP (maximum 5MB)
                        </span>

                        <span id="imageFileName" class="text-xs font-semibold text-emerald-600 mt-2"></span>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/jpeg,image/png,image/webp"
                            class="hidden"
                        >
                    </label>

                    @error('image')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror

                    <div id="imagePreviewContainer" class="hidden mt-3">
                        <img
                            id="imagePreview"
                            src=""
                            alt="Selected item preview"
                            class="w-28 h-28 rounded-xl object-cover border border-slate-200"
                        >
                    </div>
                </div>

            </div>


            <!-- MODAL ACTIONS -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-7 pt-5 border-t border-slate-100">

                <button
                    type="button"
                    id="cancelAddFound"
                    class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 text-sm font-bold hover:bg-slate-50 transition"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition shadow-sm"
                >
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Found Item
                </button>

            </div>

        </form>
    </div>
</div>


<!-- SEARCH AND MODAL FUNCTIONALITY -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // SEARCH
    const searchInput = document.getElementById('itemSearch');
    const clearButton = document.getElementById('clearSearch');

    const records = document.querySelectorAll('.item-record');

    const lostEmptySearch = document.querySelectorAll('.no-search-results')[0];
    const foundEmptySearch = document.querySelectorAll('.no-search-results')[1];

    function filterItems() {

        const searchValue = searchInput.value.toLowerCase().trim();

        let lostVisible = 0;
        let foundVisible = 0;

        records.forEach(function (row) {

            const rowText = row.textContent.toLowerCase();
            const matches = rowText.includes(searchValue);

            row.style.display = matches ? '' : 'none';

            if (matches) {
                if (row.dataset.itemType === 'lost') {
                    lostVisible++;
                } else if (row.dataset.itemType === 'found') {
                    foundVisible++;
                }
            }
        });

        if (lostEmptySearch) {
            lostEmptySearch.classList.toggle(
                'hidden',
                searchValue === '' || lostVisible > 0
            );
        }

        if (foundEmptySearch) {
            foundEmptySearch.classList.toggle(
                'hidden',
                searchValue === '' || foundVisible > 0
            );
        }

        clearButton.classList.toggle('hidden', searchValue === '');
    }

    searchInput.addEventListener('input', filterItems);

    clearButton.addEventListener('click', function () {
        searchInput.value = '';
        filterItems();
        searchInput.focus();
    });


    // ADD FOUND ITEM MODAL
    const modal = document.getElementById('addFoundModal');

    const openButton = document.getElementById('openAddFoundModal');
    const closeButton = document.getElementById('closeAddFoundModal');
    const cancelButton = document.getElementById('cancelAddFound');

    function openModal() {
        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        setTimeout(function () {
            document.getElementById('item_name').focus();
        }, 100);
    }

    function closeModal() {
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
    }

    openButton.addEventListener('click', openModal);
    closeButton.addEventListener('click', closeModal);
    cancelButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });


    // IMAGE PREVIEW
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const imageFileName = document.getElementById('imageFileName');

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            imagePreviewContainer.classList.add('hidden');
            imageFileName.textContent = '';
            imagePreview.src = '';
            return;
        }

        imageFileName.textContent = file.name;

        const reader = new FileReader();

        reader.onload = function (event) {
            imagePreview.src = event.target.result;
            imagePreviewContainer.classList.remove('hidden');
        };

        reader.readAsDataURL(file);
    });


    // Reopen modal if Laravel validation fails.
    @if ($errors->any())
        openModal();
    @endif

});
</script>

</body>
</html>
