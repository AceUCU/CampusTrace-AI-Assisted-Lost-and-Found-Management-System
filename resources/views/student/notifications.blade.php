<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifications | FindIT Student Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .notification-card {
            transition: all 0.2s ease;
        }

        .notification-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-70 bg-slate-900 text-slate-300 p-6 hidden md:flex flex-col justify-between border-r border-slate-800">

        <div>

            <!-- BRAND -->
            <div class="flex items-center gap-3 px-2 mb-8">

                <div class="w-10 h-10 shrink-0">
                    <img
                        src="{{ asset('images/campustrace-logo.png') }}"
                        alt="CampusTrace Logo"
                        class="w-full h-full object-contain"
                    >
                </div>

                <div>
                    <h1 class="text-xl font-bold text-white tracking-tight">
                        FindIT
                    </h1>

                    <p class="text-xs text-blue-400 font-medium tracking-wider uppercase">
                        Student Portal
                    </p>
                </div>

            </div>

            <!-- NAVIGATION -->
            <nav class="space-y-1.5 font-medium">

                <a
                    href="{{ route('student.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800/80 hover:text-white transition"
                >
                    <span class="text-lg">📊</span>
                    Dashboard
                </a>

                <a
                    href="{{ route('student.browse-items') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800/80 hover:text-white transition"
                >
                    <span class="text-lg">🔍</span>
                    Browse Items
                </a>

                <a
                    href="{{ route('student.my-reports') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800/80 hover:text-white transition"
                >
                    <span class="text-lg">📋</span>
                    My Reports
                </a>

                <a
                    href="{{ route('student.notifications') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white shadow-sm shadow-blue-600/20 transition"
                >
                    <span class="text-lg">🔔</span>

                    <span class="flex-1">
                        Notifications
                    </span>

                    @if($unreadNotificationCount > 0)
                        <span class="bg-rose-500 text-white text-[10px] font-bold min-w-5 h-5 px-1 rounded-full flex items-center justify-center">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

            </nav>

        </div>

        <!-- SIDEBAR FOOTER -->
        <div class="pt-6 border-t border-slate-800/80">

            <div class="px-3 py-2.5 rounded-xl bg-slate-800/50 border border-slate-800 text-xs text-slate-400">

                <p class="font-medium text-slate-300">
                    CampusTrace v1.0
                </p>

                <p class="mt-0.5">
                    Secure Student Portal
                </p>

            </div>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 md:p-10 overflow-y-auto">

        <!-- BACK TO DASHBOARD -->
        <div class="mb-6">

            <a
                href="{{ route('student.dashboard') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 transition"
            >
                <span class="text-lg">←</span>
                Back to Dashboard
            </a>

        </div>


        <!-- HEADER -->
        <header class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-8 gap-4 pb-6 border-b border-slate-200">

            <div>

                <p class="text-xs uppercase font-bold tracking-wider text-slate-400 mb-1">
                    Student Portal
                </p>

                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">
                    Notifications 🔔
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Stay updated with your lost and found reports.
                </p>

            </div>


            <!-- PROFILE -->
            <div class="flex items-center gap-3">

                <div class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 flex items-center gap-3 shadow-sm">

                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                    </div>

                    <div>
                        <p class="text-[10px] uppercase font-bold tracking-wider text-slate-400">
                            Student
                        </p>

                        <p class="font-bold text-sm text-slate-800">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                </div>

            </div>

        </header>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl mb-6 flex items-center gap-3 shadow-sm">

                <span class="text-lg">✅</span>

                <span class="text-sm font-semibold">
                    {{ session('success') }}
                </span>

            </div>

        @endif


        <!-- ERROR MESSAGE -->
        @if(session('error'))

            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-xl mb-6">

                <p class="text-sm font-semibold">
                    {{ session('error') }}
                </p>

            </div>

        @endif


        @if($errors->any())

            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-xl mb-6">

                @foreach($errors->all() as $error)
                    <p class="text-sm">{{ $error }}</p>
                @endforeach

            </div>

        @endif


        <!-- SUMMARY CARDS -->
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">

            <!-- TOTAL NOTIFICATIONS -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">

                <div class="flex items-center justify-between">

                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">
                        Total Notifications
                    </p>

                    <span class="p-2.5 rounded-xl bg-blue-50 text-blue-600 text-xl">
                        🔔
                    </span>

                </div>

                <h3 class="text-3xl font-extrabold text-slate-900 mt-4">
                    {{ $notifications->total() }}
                </h3>

            </div>


            <!-- UNREAD NOTIFICATIONS -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">

                <div class="flex items-center justify-between">

                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">
                        Unread Notifications
                    </p>

                    <span class="p-2.5 rounded-xl bg-rose-50 text-rose-600 text-xl">
                        📩
                    </span>

                </div>

                <h3 class="text-3xl font-extrabold text-rose-600 mt-4">
                    {{ $unreadNotificationCount }}
                </h3>

            </div>

        </section>


        <!-- NOTIFICATION SECTION -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">


            <!-- SECTION HEADER -->
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>

                    <h3 class="text-lg font-bold text-slate-900">
                        All Notifications
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Your latest CampusTrace account updates.
                    </p>

                </div>


                <!-- MARK ALL AS READ -->
                @if($unreadNotificationCount > 0)

                    <form
                        action="{{ route('student.notifications.mark-all-read') }}"
                        method="POST"
                        onsubmit="return confirm('Mark all notifications as read?');"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition"
                        >
                            <span>✓</span>
                            Mark All as Read
                        </button>

                    </form>

                @else

                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 border border-emerald-100 px-3 py-2 rounded-lg">
                        All caught up!
                    </span>

                @endif

            </div>


            <!-- NOTIFICATION LIST -->
            <div class="p-5 md:p-6">

                @forelse($notifications as $notification)

                    @php

                        $isUnread = !$notification->is_read;

                        $title = strtolower($notification->title ?? '');

                        // Determine notification icon.

                        if (str_contains($title, 'approved')) {

                            $icon = '✅';
                            $iconStyle = 'bg-emerald-100 text-emerald-700';

                        } elseif (str_contains($title, 'rejected')) {

                            $icon = '❌';
                            $iconStyle = 'bg-rose-100 text-rose-700';

                        } elseif (str_contains($title, 'claim')) {

                            $icon = '📦';
                            $iconStyle = 'bg-purple-100 text-purple-700';

                        } elseif (str_contains($title, 'match')) {

                            $icon = '🤖';
                            $iconStyle = 'bg-blue-100 text-blue-700';

                        } elseif (str_contains($title, 'lost')) {

                            $icon = '🔍';
                            $iconStyle = 'bg-rose-100 text-rose-700';

                        } elseif (str_contains($title, 'found')) {

                            $icon = '📦';
                            $iconStyle = 'bg-emerald-100 text-emerald-700';

                        } else {

                            $icon = '🔔';
                            $iconStyle = 'bg-slate-100 text-slate-700';

                        }


                        // Show pickup scheduling only for approved
                        // verification notifications with a verification ID.

                        $canSchedulePickup =
                            str_contains($title, 'approved')
                            && !empty($notification->verification_id);

                    @endphp


                    <div class="notification-card flex flex-col sm:flex-row sm:items-start gap-4 p-5 mb-3 rounded-2xl border

                        {{ $isUnread
                            ? 'bg-blue-50/60 border-blue-200'
                            : 'bg-white border-slate-100 hover:border-slate-200'
                        }}">


                        <!-- ICON -->
                        <div class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center text-xl {{ $iconStyle }}">
                            {{ $icon }}
                        </div>


                        <!-- NOTIFICATION DETAILS -->
                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h4 class="font-bold text-sm text-slate-900">
                                    {{ $notification->title ?? 'Notification' }}
                                </h4>

                                @if($isUnread)

                                    <span class="text-[10px] font-bold text-blue-700 bg-blue-100 px-2.5 py-1 rounded-full">
                                        NEW
                                    </span>

                                @else

                                    <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                                        READ
                                    </span>

                                @endif

                            </div>


                            <p class="text-sm text-slate-600 leading-relaxed mt-2">
                                {{ $notification->message }}
                            </p>


                            <p class="text-[11px] text-slate-400 font-medium mt-3">
                                🕒 {{ $notification->created_at?->format('M d, Y h:i A') }}
                            </p>


                            <!-- SCHEDULE PICKUP BUTTON -->
                            @if($canSchedulePickup)

                                <div class="mt-4">

                                    <a
                                        href="{{ route('student.claim-schedule.create', ['verification_id' => $notification->verification_id]) }}"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition"
                                    >

                                        <span>📅</span>

                                        Schedule Pickup

                                        <span>→</span>

                                    </a>

                                    <p class="text-xs text-emerald-700 mt-2">
                                        Your verification has been approved. You can now arrange your item pickup.
                                    </p>

                                </div>

                            @endif

                        </div>


                        <!-- ACTIONS -->
                        <div class="shrink-0 flex flex-col gap-2 w-full sm:w-auto">

                            @if($isUnread)

                                <form
                                    action="{{ route('student.notifications.read', $notification->id) }}"
                                    method="POST"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="w-full px-4 py-2.5 rounded-xl border border-blue-200 text-blue-700 hover:bg-blue-600 hover:text-white hover:border-blue-600 text-xs font-bold transition"
                                    >
                                        Mark as Read
                                    </button>

                                </form>

                            @else

                                <div class="text-xs text-slate-400 font-semibold flex items-center justify-center gap-1">
                                    <span>✓</span>
                                    Read
                                </div>

                            @endif

                        </div>

                    </div>


                @empty

                    <!-- EMPTY STATE -->
                    <div class="text-center py-16">

                        <div class="w-20 h-20 mx-auto rounded-2xl bg-blue-50 flex items-center justify-center text-4xl mb-5">
                            🔔
                        </div>

                        <h3 class="text-lg font-bold text-slate-900">
                            No Notifications Yet
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 max-w-sm mx-auto">
                            You don't have any notifications right now. Updates about your reports and claims will appear here.
                        </p>

                        <a
                            href="{{ route('student.dashboard') }}"
                            class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition"
                        >
                            Back to Dashboard →
                        </a>

                    </div>

                @endforelse

            </div>


            <!-- PAGINATION -->
            @if($notifications->hasPages())

                <div class="px-6 py-5 border-t border-slate-100">

                    {{ $notifications->links() }}

                </div>

            @endif

        </section>


        <!-- FOOTER -->
        <div class="text-center text-xs text-slate-400 mt-8">
            CampusTrace | FindIT Student Portal
        </div>

    </main>

</div>

</body>
</html>
