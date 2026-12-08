<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>Verify Ownership | FindIT Student Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7fb;
        }

        .brand-blue {
            background: #001B44;
        }

        .item-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .reporter-avatar {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid white;
            flex-shrink: 0;
        }

        .reporter-initial {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #001B44;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            flex-shrink: 0;
        }
    </style>
</head>

<body class="min-h-screen">

    <!-- Header -->
    <header class="brand-blue text-white shadow-lg">
        <div class="max-w-6xl mx-auto px-5 py-5 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-extrabold tracking-wide">FindIT</h1>
                <p class="text-xs text-blue-200">Student Portal</p>
            </div>

            <a href="{{ route('student.ai-matching') }}"
               class="text-sm font-semibold text-blue-100 hover:text-white">
                ← Back to AI Matching
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-5 py-10">

        <!-- Page Heading -->
        <div class="mb-8">
            <p class="text-sm font-bold text-blue-700 uppercase tracking-wider">
                Ownership Verification
            </p>

            <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                Review Your Potential Match
            </h2>

            <p class="text-slate-500 mt-2">
                Carefully review your lost item and the found item before
                submitting an ownership verification request.
            </p>
        </div>

        <!-- AI Match Confidence -->
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-8">
            <div class="flex items-center justify-between flex-wrap gap-3">

                <div>
                    <p class="text-sm font-bold text-blue-900">
                        AI Match Result
                    </p>

                    <p class="text-sm text-blue-700 mt-1">
                        Gemini AI identified these reports as a potential match.
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-3xl font-extrabold text-blue-800">
                        {{ number_format((float) $matchConfidence, 1) }}%
                    </p>

                    <p class="text-xs font-semibold text-blue-700">
                        Match Confidence
                    </p>
                </div>

            </div>
        </div>

        <!-- Item Comparison -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            <!-- Student's Lost Item -->
            <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="brand-blue text-white px-5 py-4">
                    <p class="text-xs uppercase tracking-wider text-blue-200 font-bold">
                        Your Report
                    </p>

                    <h3 class="text-lg font-extrabold">
                        Lost Item
                    </h3>
                </div>

                @if($lostItem->image_url)
                    <img
                        src="{{ $lostItem->image_url }}"
                        alt="Your lost item"
                        class="item-image"
                    >
                @else
                    <div class="item-image bg-slate-100 flex items-center justify-center">
                        <span class="text-slate-400 text-sm">
                            No image available
                        </span>
                    </div>
                @endif

                <div class="p-5 space-y-4">

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Item Name
                        </p>

                        <p class="font-bold text-slate-900">
                            {{ $lostItem->item_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Category
                        </p>

                        <p class="text-slate-700">
                            {{ $lostItem->category }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Brand
                        </p>

                        <p class="text-slate-700">
                            {{ $lostItem->brand ?: 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Last Seen Location
                        </p>

                        <p class="text-slate-700">
                            {{ $lostItem->last_seen_location }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Date Lost
                        </p>

                        <p class="text-slate-700">
                            {{ $lostItem->date }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Description
                        </p>

                        <p class="text-slate-700 whitespace-pre-line">
                            {{ $lostItem->description ?: 'No description provided.' }}
                        </p>
                    </div>

                </div>
            </section>

            <!-- Found Item -->
            <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="bg-emerald-700 text-white px-5 py-4">
                    <p class="text-xs uppercase tracking-wider text-emerald-100 font-bold">
                        Potential Match
                    </p>

                    <h3 class="text-lg font-extrabold">
                        Found Item
                    </h3>
                </div>

                @if($foundItem->image_url)
                    <img
                        src="{{ $foundItem->image_url }}"
                        alt="Potential found item"
                        class="item-image"
                    >
                @else
                    <div class="item-image bg-slate-100 flex items-center justify-center">
                        <span class="text-slate-400 text-sm">
                            No image available
                        </span>
                    </div>
                @endif

                <div class="p-5 space-y-4">

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Item Name
                        </p>

                        <p class="font-bold text-slate-900">
                            {{ $foundItem->item_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Category
                        </p>

                        <p class="text-slate-700">
                            {{ $foundItem->category }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Brand
                        </p>

                        <p class="text-slate-700">
                            {{ $foundItem->brand ?: 'Not specified' }}
                        </p>
                    </div>

                    <!-- Person Who Reported the Found Item -->
                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">

                        <p class="text-xs text-blue-700 font-extrabold uppercase tracking-wider mb-3">
                            Reported By
                        </p>

                        <div class="flex items-center gap-3">

                            <!-- Reporter Profile Picture -->
                            @if($foundItem->user && $foundItem->user->profile_picture)

                                <img
                                    src="{{ $foundItem->user->profile_picture }}"
                                    alt="{{ $foundItem->user->name }}"
                                    class="reporter-avatar"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <!-- Fallback Avatar -->
                                <div
                                    class="reporter-initial"
                                    style="display:none;"
                                >
                                    {{ strtoupper(substr($foundItem->user->name ?? 'U', 0, 1)) }}
                                </div>

                            @else

                                <!-- Initials When No Profile Picture -->
                                <div class="reporter-initial">
                                    {{ strtoupper(substr($foundItem->user->name ?? 'U', 0, 1)) }}
                                </div>

                            @endif

                            <!-- Reporter Information -->
                            <div class="min-w-0">

                                <p class="font-extrabold text-slate-900 text-base break-words">
                                    {{ $foundItem->user?->name ?? 'Unknown Reporter' }}
                                </p>

                                <p class="text-xs text-slate-500 mt-1">
                                    Person who reported this found item
                                </p>

                            </div>

                        </div>

                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Found Location
                        </p>

                        <p class="text-slate-700">
                            {{ $foundItem->found_location }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Date Found
                        </p>

                        <p class="text-slate-700">
                            {{ $foundItem->date }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase">
                            Description
                        </p>

                        <p class="text-slate-700 whitespace-pre-line">
                            {{ $foundItem->description ?: 'No description provided.' }}
                        </p>
                    </div>

                </div>
            </section>

        </div>

        <!-- Confirmation Form -->
        <form
            action="{{ route('student.ai-matching.verify.submit') }}"
            method="POST"
            class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6"
        >

            @csrf

            <input
                type="hidden"
                name="lost_item_id"
                value="{{ $lostItem->id }}"
            >

            <input
                type="hidden"
                name="found_item_id"
                value="{{ $foundItem->id }}"
            >

            <input
                type="hidden"
                name="match_confidence"
                value="{{ $matchConfidence }}"
            >

            <input
                type="hidden"
                name="match_status"
                value="{{ $matchStatus }}"
            >

            <div class="mb-6">
                <h3 class="text-lg font-extrabold text-slate-900">
                    Ownership Confirmation
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Please confirm that you recognize the found item as
                    potentially belonging to you.
                </p>
            </div>

            <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">

                <input
                    type="checkbox"
                    name="ownership_confirmation"
                    value="1"
                    required
                    class="mt-1 w-5 h-5 accent-blue-900"
                >

                <span class="text-sm text-slate-700 leading-relaxed">
                    I confirm that I have reviewed both reports and believe
                    that the found item may be the item I reported as lost.
                    I understand that the Admin must review and approve my
                    ownership verification request.
                </span>

            </label>

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mt-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">

                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- Form Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 mt-7">

                <a
                    href="{{ route('student.ai-matching') }}"
                    class="flex-1 text-center px-6 py-3 rounded-xl border border-slate-300 text-slate-700 font-bold hover:bg-slate-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="flex-1 px-6 py-3 rounded-xl bg-blue-900 text-white font-bold hover:bg-blue-800 transition"
                >
                    Submit Verification Request
                </button>

            </div>

        </form>

        <p class="text-xs text-center text-slate-400 mt-6">
            FindIT CampusTrace · Ownership Verification
        </p>

    </main>

</body>
</html>