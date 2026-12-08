
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>Notifications | CampusTrace Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #f4f7fb;
        }

        .stat-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(15, 23, 42, .08);
        }

        .table-row {
            transition: background .15s ease;
        }

        .table-row:hover {
            background: #f8fafc;
        }

        .icon-box {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
        }

        .dashboard-btn {
            transition: all .2s ease;
        }

        .dashboard-btn:hover {
            transform: translateY(-1px);
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }

        .profile-fallback {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #001B44;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            border: 2px solid #e2e8f0;
        }
    </style>
</head>

<body>

@php
    $admin = auth()->user();
@endphp

<div class="min-h-screen">

    <!-- TOP HEADER -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">

        <div class="px-5 md:px-8 py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">

            <!-- PAGE TITLE -->
            <div>

                <div class="flex items-center gap-2 text-xs text-gray-400 mb-1">
                    <span>Admin</span>
                    <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    <span class="text-blue-900 font-semibold">Notifications</span>
                </div>

                <h2 class="text-xl md:text-2xl font-extrabold text-gray-900">
                    Notifications
                </h2>

                <p class="text-gray-500 text-xs md:text-sm mt-1">
                    Monitor and manage system notifications.
                </p>

            </div>


            <!-- HEADER ACTIONS -->
            <div class="flex flex-wrap items-center gap-4">

                <!-- RETURN TO DASHBOARD -->
                <a href="{{ route('admin.dashboard') }}"
                   class="dashboard-btn inline-flex items-center gap-2 bg-blue-950 hover:bg-blue-900 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm">

                    <i data-lucide="arrow-left" class="w-4 h-4"></i>

                    Return to Dashboard

                </a>


                <!-- ADMIN PROFILE -->
                <div class="flex items-center gap-3 border-l border-gray-200 pl-4">

                    <!-- ADMIN NAME -->
                    <div class="hidden sm:block text-right">

                        <p class="text-sm font-bold text-gray-800">
                            {{ $admin->name ?? 'Administrator' }}
                        </p>

                        <p class="text-xs text-gray-500">
                            System Administrator
                        </p>

                    </div>


                    <!-- SYNCHRONIZED PROFILE IMAGE -->
                    <div class="relative flex-shrink-0">

                        @if($admin && $admin->profile_picture)

                            <img
                                src="{{ $admin->profile_picture }}"
                                alt="{{ $admin->name ?? 'Administrator' }}"
                                class="profile-avatar"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <!-- FALLBACK IF IMAGE FAILS -->
                            <div class="profile-fallback" style="display: none;">
                                {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                            </div>

                        @else

                            <!-- FALLBACK IF NO PROFILE IMAGE -->
                            <div class="profile-fallback">
                                {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </header>


    <!-- MAIN CONTENT -->
    <main class="w-full">

        <div class="p-5 md:p-8 max-w-[1600px] mx-auto">


            <!-- SUCCESS MESSAGE -->
            @if(session('success'))

                <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl mb-6">

                    <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>

                    <p class="text-sm font-semibold">
                        {{ session('success') }}
                    </p>

                </div>

            @endif


            <!-- PAGE INTRODUCTION -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-7">

                <div>

                    <h3 class="text-lg font-extrabold text-gray-900">
                        Notification Overview
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Keep track of important activities and updates from CampusTrace.
                    </p>

                </div>


                @if($unreadCount > 0)

                    <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-900 border border-blue-100 px-4 py-2.5 rounded-xl text-sm font-semibold w-fit">

                        <i data-lucide="bell-ring" class="w-4 h-4"></i>

                        {{ $unreadCount }} unread notification(s)

                    </div>

                @else

                    <div class="inline-flex items-center gap-2 bg-green-50 text-green-700 border border-green-100 px-4 py-2.5 rounded-xl text-sm font-semibold w-fit">

                        <i data-lucide="check-check" class="w-4 h-4"></i>

                        All caught up

                    </div>

                @endif

            </div>



            <!-- STATISTICS CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">


                <!-- TOTAL NOTIFICATIONS -->
                <div class="stat-card bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

                    <div class="flex justify-between items-start">

                        <div>

                            <p class="text-sm font-semibold text-gray-500">
                                Total Notifications
                            </p>

                            <h3 class="text-3xl font-extrabold text-gray-900 mt-3">
                                {{ $notifications->total() }}
                            </h3>

                            <p class="text-xs text-gray-400 mt-2">
                                Recorded in the system
                            </p>

                        </div>

                        <div class="icon-box bg-blue-50 text-blue-900">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                        </div>

                    </div>

                </div>



                <!-- UNREAD NOTIFICATIONS -->
                <div class="stat-card bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

                    <div class="flex justify-between items-start">

                        <div>

                            <p class="text-sm font-semibold text-gray-500">
                                Unread Notifications
                            </p>

                            <h3 class="text-3xl font-extrabold text-red-600 mt-3">
                                {{ $unreadCount }}
                            </h3>

                            <p class="text-xs text-gray-400 mt-2">
                                Awaiting administrator review
                            </p>

                        </div>

                        <div class="icon-box bg-red-50 text-red-600">
                            <i data-lucide="bell-ring" class="w-6 h-6"></i>
                        </div>

                    </div>

                </div>



                <!-- LATEST NOTIFICATION -->
                <div class="stat-card bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:col-span-2 xl:col-span-1">

                    <div class="flex justify-between items-start">

                        <div>

                            <p class="text-sm font-semibold text-gray-500">
                                Latest Notification
                            </p>

                            <h3 class="text-xl font-extrabold text-gray-900 mt-3">

                                @if($notifications->count() > 0)

                                    {{ $notifications->first()->created_at
                                        ? $notifications->first()->created_at->format('M d, Y')
                                        : 'N/A' }}

                                @else

                                    No notifications yet

                                @endif

                            </h3>

                            <p class="text-xs text-gray-400 mt-2">
                                Most recent notification date
                            </p>

                        </div>

                        <div class="icon-box bg-purple-50 text-purple-700">
                            <i data-lucide="calendar-days" class="w-6 h-6"></i>
                        </div>

                    </div>

                </div>

            </div>



            <!-- NOTIFICATIONS TABLE CARD -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">


                <!-- TABLE CARD HEADER -->
                <div class="px-5 md:px-7 py-6 border-b border-gray-100">

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

                        <div>

                            <div class="flex items-center gap-2">

                                <h3 class="text-lg font-extrabold text-gray-900">
                                    All Notifications
                                </h3>

                                <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2.5 py-1 rounded-full">
                                    {{ $notifications->total() }}
                                </span>

                            </div>

                            <p class="text-sm text-gray-500 mt-1">
                                View notification details and update their read status.
                            </p>

                        </div>


                        <!-- MARK ALL AS READ -->
                        @if($unreadCount > 0)

                            <form action="{{ route('admin.notifications.read-all') }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to mark all notifications as read?')">

                                @csrf

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 bg-blue-950 hover:bg-blue-900 text-white px-5 py-3 rounded-xl text-sm font-bold transition shadow-sm">

                                    <i data-lucide="check-check" class="w-4 h-4"></i>

                                    Mark All as Read

                                </button>

                            </form>

                        @endif

                    </div>

                </div>



                <!-- NOTIFICATIONS TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 border-b border-gray-100">

                            <tr class="text-[11px] uppercase tracking-wider text-gray-500 font-bold">

                                <th class="px-6 py-4 whitespace-nowrap">
                                    ID
                                </th>

                                <th class="px-6 py-4 whitespace-nowrap">
                                    Notification Type
                                </th>

                                <th class="px-6 py-4 min-w-[160px]">
                                    Title
                                </th>

                                <th class="px-6 py-4 min-w-[250px]">
                                    Message
                                </th>

                                <th class="px-6 py-4 whitespace-nowrap">
                                    Date Created
                                </th>

                                <th class="px-6 py-4 whitespace-nowrap">
                                    Status
                                </th>

                                <th class="px-6 py-4 whitespace-nowrap">
                                    Action
                                </th>

                            </tr>

                        </thead>



                        <tbody class="divide-y divide-gray-100">

                            @forelse($notifications as $notification)

                                <tr class="table-row">


                                    <!-- ID -->
                                    <td class="px-6 py-5 text-sm text-gray-500 font-semibold">

                                        #{{ $notification->id }}

                                    </td>



                                    <!-- NOTIFICATION TYPE -->
                                    <td class="px-6 py-5">

                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 bg-gray-100 px-3 py-2 rounded-lg whitespace-nowrap">

                                            <i data-lucide="tag" class="w-3.5 h-3.5"></i>

                                            {{ ucfirst(str_replace('_', ' ', $notification->type ?? 'General')) }}

                                        </span>

                                    </td>



                                    <!-- TITLE -->
                                    <td class="px-6 py-5">

                                        <p class="text-sm font-bold text-gray-800">
                                            {{ $notification->title }}
                                        </p>

                                    </td>



                                    <!-- MESSAGE -->
                                    <td class="px-6 py-5">

                                        <p class="text-sm text-gray-600 leading-relaxed max-w-md">
                                            {{ $notification->message }}
                                        </p>

                                    </td>



                                    <!-- DATE CREATED -->
                                    <td class="px-6 py-5 whitespace-nowrap">

                                        <p class="text-sm font-semibold text-gray-700">

                                            {{ $notification->created_at
                                                ? $notification->created_at->format('M d, Y')
                                                : 'N/A' }}

                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">

                                            {{ $notification->created_at
                                                ? $notification->created_at->format('h:i A')
                                                : '' }}

                                        </p>

                                    </td>



                                    <!-- STATUS -->
                                    <td class="px-6 py-5">

                                        @if($notification->is_read)

                                            <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-600 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap">

                                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>

                                                Read

                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-800 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap">

                                                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full"></span>

                                                Unread

                                            </span>

                                        @endif

                                    </td>



                                    <!-- ACTION -->
                                    <td class="px-6 py-5">

                                        @if(!$notification->is_read)

                                            <form action="{{ route('admin.notifications.read', $notification->id) }}"
                                                  method="POST">

                                                @csrf

                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 text-blue-800 hover:text-blue-950 text-xs font-bold whitespace-nowrap transition">

                                                    <i data-lucide="check" class="w-4 h-4"></i>

                                                    Mark as Read

                                                </button>

                                            </form>

                                        @else

                                            <span class="inline-flex items-center gap-1.5 text-gray-400 text-xs font-semibold whitespace-nowrap">

                                                <i data-lucide="check-circle" class="w-4 h-4"></i>

                                                Completed

                                            </span>

                                        @endif

                                    </td>

                                </tr>


                            @empty

                                <!-- EMPTY STATE -->
                                <tr>

                                    <td colspan="7" class="px-6 py-16 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-900 flex items-center justify-center mb-4">

                                                <i data-lucide="bell-off" class="w-8 h-8"></i>

                                            </div>

                                            <h4 class="text-base font-extrabold text-gray-800">
                                                No Notifications Found
                                            </h4>

                                            <p class="text-sm text-gray-500 mt-2 max-w-sm">
                                                There are currently no notifications available. New system activities will appear here.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>



                <!-- PAGINATION -->
                @if($notifications->hasPages())

                    <div class="px-5 md:px-7 py-5 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">

                        <p class="text-xs text-gray-500">

                            Showing

                            <span class="font-bold text-gray-800">
                                {{ $notifications->firstItem() ?? 0 }}
                            </span>

                            to

                            <span class="font-bold text-gray-800">
                                {{ $notifications->lastItem() ?? 0 }}
                            </span>

                            of

                            <span class="font-bold text-gray-800">
                                {{ $notifications->total() }}
                            </span>

                            notifications

                        </p>

                        <div>
                            {{ $notifications->links() }}
                        </div>

                    </div>

                @endif

            </div>



            <!-- FOOTER -->
            <div class="mt-7 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-gray-400">

                <p>
                    © {{ date('Y') }} CampusTrace. All rights reserved.
                </p>

                <p class="flex items-center gap-1.5">

                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>

                    CampusTrace Administration Panel

                </p>

            </div>

        </div>

    </main>

</div>


<!-- ICON INITIALIZATION -->
<script>
    lucide.createIcons();
</script>

</body>
</html>
