
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AI Matching | CampusTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .match-card {
            animation: fadeUp .4s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loader-ring {
            border: 4px solid #dbeafe;
            border-top-color: #2563eb;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .progress-fill {
            transition: width .8s ease;
        }

        select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
        }

        .soft-scroll {
            scroll-margin-top: 24px;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<main class="max-w-7xl mx-auto px-5 py-8 md:px-8 md:py-10">

    <!-- HEADER -->
    <header class="mb-8">

        <a href="{{ route('student.dashboard') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 transition mb-5">
            <span>←</span>
            Back to Dashboard
        </a>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-100 text-blue-700">
                        🤖
                    </span>

                    <span class="text-xs font-bold uppercase tracking-widest text-blue-700">
                        CampusTrace Intelligence
                    </span>
                </div>

                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900">
                    AI Item Matching
                </h1>

                <p class="text-sm text-slate-500 mt-2 max-w-2xl leading-relaxed">
                    Let Gemini AI analyze your lost item against found item reports submitted by other students.
                    Discover potential matches ranked by similarity.
                </p>
            </div>

            <div class="hidden md:flex items-center gap-3 bg-white border border-slate-200 rounded-2xl px-5 py-4 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-xl">
                    ✨
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-800">
                        AI-Powered Analysis
                    </p>

                    <p class="text-[11px] text-slate-400 mt-1">
                        Automated report comparison
                    </p>
                </div>
            </div>

        </div>
    </header>

    <!-- HOW IT WORKS -->
    <section class="bg-white border border-slate-200 rounded-2xl p-5 md:p-6 mb-7 shadow-sm">

        <div class="flex items-center gap-2 mb-5">
            <span class="text-lg">💡</span>

            <h2 class="font-bold text-slate-900 text-sm">
                How AI Matching Works
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <div class="flex gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-extrabold text-sm">
                    01
                </div>

                <div>
                    <p class="text-sm font-bold text-slate-800">
                        Select your report
                    </p>

                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Choose one of your submitted Lost Item reports.
                    </p>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-violet-50 text-violet-700 flex items-center justify-center font-extrabold text-sm">
                    02
                </div>

                <div>
                    <p class="text-sm font-bold text-slate-800">
                        AI analyzes reports
                    </p>

                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Gemini compares it with eligible Found Item reports.
                    </p>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-extrabold text-sm">
                    03
                </div>

                <div>
                    <p class="text-sm font-bold text-slate-800">
                        Review possible matches
                    </p>

                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Verify ownership or reject a result that is not yours.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- SELECT LOST ITEM -->
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8 mb-7">

        <div class="flex items-start gap-4 mb-6">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl flex-shrink-0">
                🔎
            </div>

            <div>
                <h2 class="text-lg font-extrabold text-slate-900">
                    Find a Possible Match
                </h2>

                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Select your Lost Item report. The system will automatically search and compare it with other students' Found Item reports.
                </p>
            </div>
        </div>

        @if($lostItems->isEmpty())

            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <div class="flex gap-3">
                    <span class="text-xl">⚠️</span>

                    <div>
                        <h3 class="text-sm font-bold text-amber-900">
                            No eligible Lost Item reports
                        </h3>

                        <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                            You need to submit a Lost Item report before using AI Matching.
                        </p>

                        <a href="{{ route('student.dashboard') }}"
                           class="inline-flex items-center gap-2 mt-4 text-xs font-bold text-amber-900 hover:underline">
                            Return to Dashboard →
                        </a>
                    </div>
                </div>
            </div>

        @else

            <div class="max-w-2xl">

                <label for="lost_item_id"
                       class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                    Select Your Lost Item Report
                </label>

                <select
                    id="lost_item_id"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-sm text-slate-800 transition"
                >
                    <option value="">
                        Choose a Lost Item report...
                    </option>

                    @foreach($lostItems as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->item_name }} — Report #{{ $item->id }}
                        </option>
                    @endforeach

                </select>

                <p class="text-[11px] text-slate-400 mt-2">
                    Only your own eligible Lost Item reports are displayed.
                </p>
            </div>

            <div class="mt-6 rounded-xl bg-blue-50/70 border border-blue-100 p-4">
                <div class="flex items-start gap-3">
                    <span class="text-lg">🌐</span>

                    <div>
                        <p class="text-xs font-bold text-blue-900">
                            Automatic Found Item Search
                        </p>

                        <p class="text-xs text-blue-800 mt-1 leading-relaxed">
                            You do not need to select a Found Item. CampusTrace will automatically compare your report against eligible Found Item reports submitted by other students.
                        </p>
                    </div>
                </div>
            </div>

            <div
                id="errorMessage"
                role="alert"
                aria-live="polite"
                class="hidden mt-5 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold"
            ></div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-7 pt-6 border-t border-slate-100">

                <button
                    type="button"
                    id="compareButton"
                    onclick="compareItems()"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white font-bold text-sm px-7 py-3.5 rounded-xl shadow-sm transition"
                >
                    <span>✨</span>
                    Find Matches with AI
                </button>

                <p class="text-[11px] text-slate-400 leading-relaxed sm:max-w-xs">
                    AI-generated similarity scores are estimates and do not legally establish ownership.
                </p>

            </div>

        @endif

    </section>

    <!-- LOADING -->
    <section
        id="loadingSection"
        class="hidden bg-white border border-slate-200 rounded-2xl shadow-sm p-8 md:p-12 mb-7 text-center"
    >

        <div class="loader-ring w-12 h-12 rounded-full mx-auto"></div>

        <h3 class="font-extrabold text-slate-900 text-lg mt-6">
            Analyzing Found Item Reports
        </h3>

        <p class="text-xs text-slate-500 mt-2 max-w-md mx-auto leading-relaxed">
            Gemini AI is comparing your report against eligible Found Item reports using item descriptions, categories, brands, locations, dates, and available images.
        </p>

        <div class="mt-6 max-w-xs mx-auto">
            <div class="flex justify-between text-[10px] text-slate-400 mb-2">
                <span>AI analysis in progress</span>
                <span class="animate-pulse">Please wait...</span>
            </div>

            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-blue-600 rounded-full animate-pulse w-2/3"></div>
            </div>
        </div>

        <p class="text-[11px] text-slate-400 mt-5">
            Processing time depends on the number of eligible reports.
        </p>

    </section>

    <!-- RESULTS -->
    <section id="resultSection" class="hidden soft-scroll space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">

            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>

                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-700">
                        Analysis Completed
                    </span>
                </div>

                <h2 class="text-xl md:text-2xl font-extrabold text-slate-900">
                    Matching Results
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Found Item reports ranked by their AI similarity score.
                </p>
            </div>

            <button
                type="button"
                onclick="resetResults()"
                class="text-xs font-bold text-blue-600 hover:text-blue-800 transition"
            >
                ↻ Run Another Search
            </button>

        </div>

        <!-- SUMMARY -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Reports Checked
                </p>

                <p id="totalCandidates" class="text-3xl font-extrabold text-slate-900 mt-2">
                    0
                </p>

                <p class="text-[11px] text-slate-400 mt-1">
                    Eligible Found Item reports
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Possible Matches
                </p>

                <p id="totalMatches" class="text-3xl font-extrabold text-emerald-600 mt-2">
                    0
                </p>

                <p class="text-[11px] text-slate-400 mt-1">
                    Results with at least 60% confidence
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Failed Comparisons
                </p>

                <p id="failedComparisons" class="text-3xl font-extrabold text-slate-700 mt-2">
                    0
                </p>

                <p class="text-[11px] text-slate-400 mt-1">
                    Reports that could not be analyzed
                </p>
            </div>

        </div>

        <!-- SELECTED LOST ITEM -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 md:p-6 shadow-sm">

            <div class="flex items-center gap-2 mb-4">
                <span class="text-lg">📦</span>

                <h3 class="text-sm font-extrabold text-slate-900">
                    Your Selected Lost Item
                </h3>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">

                <img
                    id="selectedLostImage"
                    class="hidden w-full sm:w-28 h-28 object-cover rounded-xl border border-slate-200"
                    alt="Selected lost item"
                >

                <div class="min-w-0">
                    <h4 id="selectedLostName" class="font-bold text-slate-900">
                        -
                    </h4>

                    <p id="selectedLostDetails" class="text-xs text-slate-500 mt-2 leading-relaxed"></p>
                </div>

            </div>

        </div>

        <!-- NO MATCHES -->
        <div
            id="noMatchesMessage"
            class="hidden bg-white border border-slate-200 rounded-2xl p-8 md:p-10 text-center"
        >

            <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center text-3xl mx-auto">
                🔍
            </div>

            <h3 class="text-lg font-extrabold text-slate-900 mt-5">
                No Strong Matches Found
            </h3>

            <p class="text-xs text-slate-500 mt-2 max-w-md mx-auto leading-relaxed">
                AI did not find any Found Item reports with at least 60% similarity. This does not necessarily mean your item has not been found. You can try again when new Found Item reports are submitted.
            </p>

        </div>

        <!-- MATCH LIST -->
        <div id="matchesContainer" class="space-y-5"></div>

        <!-- NOTICE -->
        <div class="bg-slate-100 border border-slate-200 rounded-xl p-4">
            <div class="flex gap-3">
                <span class="text-lg">ℹ️</span>

                <p id="resultNotice" class="text-[11px] text-slate-600 leading-relaxed">
                    AI results are estimates and do not legally prove ownership. All potential matches must undergo the official ownership verification process.
                </p>
            </div>
        </div>

    </section>

</main>

<script>

    const compareUrl = @json(route('student.ai-matching.compare'));
    const verifyUrl = @json(route('student.ai-matching.verify'));
    const rejectUrl = @json(route('student.ai-matching.reject'));

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    // HTML ESCAPING
    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    // FORMAT CONFIDENCE
    function getConfidence(value) {
        let score = Number(value) || 0;
        return Math.max(0, Math.min(100, score));
    }

    // CONFIDENCE COLORS
    function getScoreStyle(score) {

        if (score >= 80) {
            return {
                text: 'text-emerald-700',
                background: 'bg-emerald-50',
                border: 'border-emerald-200',
                bar: 'bg-emerald-500',
                label: 'High Match'
            };
        }

        if (score >= 60) {
            return {
                text: 'text-blue-700',
                background: 'bg-blue-50',
                border: 'border-blue-200',
                bar: 'bg-blue-600',
                label: 'Possible Match'
            };
        }

        return {
            text: 'text-slate-600',
            background: 'bg-slate-100',
            border: 'border-slate-200',
            bar: 'bg-slate-500',
            label: 'Low Similarity'
        };
    }

    // DISPLAY SELECTED LOST ITEM
    function displaySelectedLostItem(item) {

        const name = document.getElementById('selectedLostName');
        const details = document.getElementById('selectedLostDetails');
        const image = document.getElementById('selectedLostImage');

        name.textContent = item?.name || 'Unknown item';

        details.textContent = [
            item?.category || 'Category not provided',
            item?.brand || 'Brand not provided',
            item?.location || 'Location not provided',
            item?.date || 'Date not provided'
        ].join(' • ');

        if (item?.image_url) {

            image.onerror = () => {
                image.classList.add('hidden');
                image.removeAttribute('src');
            };

            image.src = item.image_url;
            image.classList.remove('hidden');

        } else {

            image.removeAttribute('src');
            image.classList.add('hidden');

        }
    }

    // DISPLAY COMPARISON CRITERIA
    function buildCriteria(criteria) {

        if (!Array.isArray(criteria) || criteria.length === 0) {
            return `
                <p class="text-xs text-slate-400">
                    No detailed comparison criteria were returned.
                </p>
            `;
        }

        return criteria.map(criterion => {

            const percentage = Math.round(
                Math.max(
                    0,
                    Math.min(1, Number(criterion.confidence) || 0)
                ) * 100
            );

            return `
                <div class="border border-slate-200 rounded-xl p-4 bg-white">

                    <div class="flex items-center justify-between gap-3 mb-2">

                        <h5 class="text-xs font-bold text-slate-800">
                            ${escapeHtml(criterion.title || 'AI Analysis')}
                        </h5>

                        <span class="text-xs font-bold text-blue-700">
                            ${percentage}%
                        </span>

                    </div>

                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-3">
                        <div
                            class="h-full bg-blue-600 rounded-full"
                            style="width:${percentage}%"
                        ></div>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        ${escapeHtml(criterion.description || 'No explanation available.')}
                    </p>

                    <p class="text-[10px] text-slate-400 mt-2 uppercase tracking-wider font-bold">
                        ${escapeHtml(criterion.status || 'Not specified')}
                    </p>

                </div>
            `;

        }).join('');
    }

    // DISPLAY ITEM DETAILS
    function buildItemDetails(item, type) {

        const location = item?.location || 'Not provided';

        const details = [
            ['Category', item?.category],
            ['Brand', item?.brand],
            ['Location', location],
            ['Date', item?.date],
            ['Description', item?.description]
        ];

        // REPORTER NAME: MATCHES THE CONTROLLER'S "found_by" KEY
        if (type === 'Found') {
            details.unshift([
                'Reported By',
                item?.found_by ||
                item?.reporter_name ||
                item?.user?.name ||
                'Name not available'
            ]);
        }

        const imageUrl = item?.image_url;

        return `
            <div class="mt-4">

                ${
                    imageUrl
                        ? `
                            <img
                                src="${escapeHtml(imageUrl)}"
                                alt="${type} item"
                                class="w-full h-44 object-cover rounded-xl border border-slate-200"
                                onerror="this.style.display='none'"
                            >
                        `
                        : `
                            <div class="w-full h-28 rounded-xl bg-slate-50 border border-dashed border-slate-200 flex items-center justify-center text-xs text-slate-400">
                                No image provided
                            </div>
                        `
                }

                <div class="mt-4 space-y-3">

                    ${details.map(([label, value]) => `
                        <div class="text-xs">

                            <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">
                                ${escapeHtml(label)}
                            </p>

                            <p class="text-slate-700 mt-1 break-words leading-relaxed">
                                ${escapeHtml(value || 'Not provided')}
                            </p>

                        </div>
                    `).join('')}

                </div>

            </div>
        `;
    }

    // BUILD ONE MATCH CARD
    function buildMatchCard(match, index) {

        const score = getConfidence(match.match_confidence);
        const style = getScoreStyle(score);

        const found = match.found_item || {};
        const lost = match.lost_item || {};

        const isTopMatch = index === 0 && score >= 60;
        const canVerify = score >= 60;

        const lostItemId = Number(
            lost.id || document.getElementById('lost_item_id')?.value
        );

        const foundItemId = Number(found.id);

        const hasValidIds = lostItemId > 0 && foundItemId > 0;

        const matchStatus = match.match_status || style.label;

        const actions = canVerify && hasValidIds
            ? `

                <div class="border-t border-slate-100 p-5 md:p-6 bg-slate-50/70">

                    <div class="mb-4">

                        <h4 class="text-sm font-extrabold text-slate-900">
                            Is this your missing item?
                        </h4>

                        <p class="text-xs text-slate-500 mt-1">
                            Review this possible match. If you believe it belongs to you,
                            proceed with ownership verification.
                        </p>

                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <a
                            href="${verifyUrl}?lost_item_id=${encodeURIComponent(lostItemId)}&found_item_id=${encodeURIComponent(foundItemId)}&match_confidence=${encodeURIComponent(score)}&match_status=${encodeURIComponent(matchStatus)}"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-3 rounded-xl transition"
                        >
                            <span>✓</span>
                            Verify Ownership
                        </a>

                        <button
                            type="button"
                            onclick="rejectMatch(${lostItemId}, ${foundItemId}, this)"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold px-5 py-3 rounded-xl transition"
                        >
                            <span>✕</span>
                            No, It's Not Mine
                        </button>

                    </div>

                    <p class="text-[10px] text-slate-400 mt-3">
                        AI matching is only a preliminary assessment. Ownership must still be verified.
                    </p>

                </div>

            `
            : `

                <div class="border-t border-slate-100 px-5 md:px-6 py-4 bg-slate-50/70">

                    <p class="text-xs text-slate-500">
                        ${
                            !hasValidIds
                                ? 'This result is missing its report IDs, so no verification action is available.'
                                : 'This result is below the 60% possible-match threshold and cannot proceed to ownership verification.'
                        }
                    </p>

                </div>

            `;

        return `

            <article
                class="match-card bg-white border ${isTopMatch ? 'border-blue-300' : 'border-slate-200'} rounded-2xl shadow-sm overflow-hidden"
                style="animation-delay:${index * 80}ms"
                data-lost-item-id="${lostItemId}"
                data-found-item-id="${foundItemId}"
            >

                <!-- CARD HEADER -->
                <div class="p-5 md:p-6">

                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                        <div class="flex items-start gap-3">

                            <div class="w-9 h-9 flex-shrink-0 rounded-xl bg-slate-100 flex items-center justify-center font-extrabold text-sm text-slate-700">
                                #${index + 1}
                            </div>

                            <div>

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="font-extrabold text-slate-900">
                                        ${escapeHtml(found.name || 'Unknown Found Item')}
                                    </h3>

                                    ${
                                        isTopMatch
                                            ? `
                                                <span class="text-[9px] font-extrabold uppercase tracking-wider px-2 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                                    Top Result
                                                </span>
                                            `
                                            : ''
                                    }

                                </div>

                                <p class="text-[11px] text-slate-400 mt-1">
                                    Found Item Report #${escapeHtml(found.id || 'N/A')}
                                </p>

                            </div>

                        </div>

                        <!-- SCORE -->
                        <div class="flex-shrink-0">

                            <div class="inline-flex flex-col items-start sm:items-end">

                                <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">
                                    Match Confidence
                                </span>

                                <span class="text-3xl font-extrabold ${style.text} mt-1">
                                    ${score.toFixed(1)}%
                                </span>

                                <span class="text-[10px] font-bold ${style.text} ${style.background} ${style.border} border rounded-full px-2.5 py-1 mt-1">
                                    ${escapeHtml(matchStatus)}
                                </span>

                            </div>

                        </div>

                    </div>

                    <!-- SCORE BAR -->
                    <div class="mt-5">

                        <div class="flex justify-between text-[10px] text-slate-400 mb-2">

                            <span>Similarity Score</span>

                            <span class="font-bold">
                                ${score.toFixed(1)}%
                            </span>

                        </div>

                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">

                            <div
                                class="progress-fill h-full ${style.bar} rounded-full"
                                style="width:${score}%"
                            ></div>

                        </div>

                    </div>

                    <!-- AI EXPLANATION -->
                    <div class="mt-5 rounded-xl ${style.background} border ${style.border} p-4">

                        <div class="flex items-center gap-2 mb-2">

                            <span>✨</span>

                            <h4 class="text-xs font-bold ${style.text}">
                                AI Analysis
                            </h4>

                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed">
                            ${escapeHtml(match.explanation || 'No explanation was provided.')}
                        </p>

                    </div>

                </div>

                <!-- ITEM COMPARISON -->
                <div class="border-t border-slate-100 p-5 md:p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- LOST -->
                        <div class="rounded-xl border border-rose-100 bg-rose-50/30 p-4">

                            <div class="flex items-center gap-2">

                                <span>📦</span>

                                <h4 class="text-xs font-extrabold text-rose-800">
                                    Your Lost Item
                                </h4>

                            </div>

                            <h5 class="font-bold text-slate-900 text-sm mt-3">
                                ${escapeHtml(lost.name || 'Unknown item')}
                            </h5>

                            ${buildItemDetails(lost, 'Lost')}

                        </div>

                        <!-- FOUND -->
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/30 p-4">

                            <div class="flex items-center gap-2">

                                <span>🔎</span>

                                <h4 class="text-xs font-extrabold text-emerald-800">
                                    Other Student's Found Item
                                </h4>

                            </div>

                            <h5 class="font-bold text-slate-900 text-sm mt-3">
                                ${escapeHtml(found.name || 'Unknown item')}
                            </h5>

                            ${buildItemDetails(found, 'Found')}

                        </div>

                    </div>

                </div>

                <!-- CRITERIA -->
                <div class="border-t border-slate-100 px-5 md:px-6 py-4">

                    <details>

                        <summary class="cursor-pointer list-none flex items-center justify-between gap-3">

                            <span class="text-xs font-bold text-slate-700">
                                View AI Comparison Breakdown
                            </span>

                            <span class="text-xs text-blue-600 font-bold">
                                Expand +
                            </span>

                        </summary>

                        <div class="mt-4 space-y-3">
                            ${buildCriteria(match.criteria)}
                        </div>

                    </details>

                </div>

                <!-- VERIFICATION AND REJECTION ACTIONS -->
                ${actions}

            </article>

        `;
    }

    // REJECT A SPECIFIC MATCH
    async function rejectMatch(lostItemId, foundItemId, button) {

        const confirmed = confirm(
            "Are you sure this Found Item is not yours? It will be excluded from future AI matching for this Lost Item."
        );

        if (!confirmed) {
            return;
        }

        const originalContent = button.innerHTML;

        button.disabled = true;
        button.textContent = 'Saving...';

        button.classList.add('opacity-60', 'cursor-not-allowed');

        try {

            const response = await fetch(rejectUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({
                    lost_item_id: lostItemId,
                    found_item_id: foundItemId
                })

            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Unable to reject this match.'
                );
            }

            const card = button.closest('article');

            if (card) {
                card.remove();
            }

            const remainingCards = document.querySelectorAll(
                '#matchesContainer article.match-card'
            );

            if (remainingCards.length === 0) {
                document.getElementById('noMatchesMessage')
                    ?.classList.remove('hidden');
            }

            alert(
                data.message ||
                'This match has been rejected successfully.'
            );

        } catch (error) {

            alert(
                error.message ||
                'Something went wrong while rejecting this match.'
            );

            button.disabled = false;
            button.innerHTML = originalContent;

            button.classList.remove('opacity-60', 'cursor-not-allowed');

        }
    }

    // SHOW ERROR
    function showError(message) {

        const errorMessage = document.getElementById('errorMessage');

        if (!errorMessage) {
            alert(message);
            return;
        }

        errorMessage.textContent = message;
        errorMessage.classList.remove('hidden');
    }

    // RESET RESULTS
    function resetResults() {

        document.getElementById('resultSection').classList.add('hidden');

        document.getElementById('errorMessage')?.classList.add('hidden');

        document.getElementById('lost_item_id')?.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    // RUN AUTOMATIC AI MATCHING
    async function compareItems() {

        const lostSelect = document.getElementById('lost_item_id');
        const button = document.getElementById('compareButton');
        const loading = document.getElementById('loadingSection');
        const results = document.getElementById('resultSection');
        const errorMessage = document.getElementById('errorMessage');

        if (!lostSelect || !button || !loading || !results) {
            return;
        }

        const lostItemId = lostSelect.value;

        errorMessage?.classList.add('hidden');
        results.classList.add('hidden');

        if (!lostItemId) {

            showError('Please select one of your Lost Item reports first.');

            lostSelect.focus();

            return;
        }

        // BUTTON LOADING STATE
        button.disabled = true;

        button.innerHTML = `
            <span class="animate-pulse">🤖</span>
            Analyzing Reports...
        `;

        button.classList.add('opacity-70', 'cursor-not-allowed');

        loading.classList.remove('hidden');

        loading.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        try {

            const response = await fetch(compareUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({
                    lost_item_id: Number(lostItemId)
                })

            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Unable to complete AI matching.'
                );
            }

            // RESPONSE DATA
            const allResults = Array.isArray(data.all_results)
                ? data.all_results
                : [];

            const matches = Array.isArray(data.matches)
                ? data.matches
                : [];

            // SUMMARY
            document.getElementById('totalCandidates').textContent =
                data.total_candidates ?? allResults.length;

            document.getElementById('totalMatches').textContent =
                matches.length;

            document.getElementById('failedComparisons').textContent =
                data.failed_comparisons ?? 0;

            // SELECTED LOST ITEM
            displaySelectedLostItem(data.lost_item || {});

            // SHOW RESULTS
            const container = document.getElementById('matchesContainer');

            container.innerHTML = '';

            const noMatches = document.getElementById('noMatchesMessage');

            if (matches.length > 0) {

                noMatches.classList.add('hidden');

                matches.forEach((match, index) => {

                    container.insertAdjacentHTML(
                        'beforeend',
                        buildMatchCard(match, index)
                    );

                });

            } else {

                noMatches.classList.remove('hidden');

                // Display lower-confidence results too, if available.
                if (allResults.length > 0) {

                    container.insertAdjacentHTML(
                        'beforeend',
                        `
                            <div class="mb-4">

                                <h3 class="text-sm font-extrabold text-slate-800">
                                    Other Analyzed Reports
                                </h3>

                                <p class="text-xs text-slate-500 mt-1">
                                    These reports scored below the possible-match threshold of 60%.
                                </p>

                            </div>
                        `
                    );

                    allResults.forEach((match, index) => {

                        container.insertAdjacentHTML(
                            'beforeend',
                            buildMatchCard(match, index)
                        );

                    });

                }
            }

            // RESULT NOTICE
            document.getElementById('resultNotice').textContent =
                data.notice ||
                'AI similarity scores are estimates and do not legally establish ownership. Possible matches must undergo the official verification process.';

            loading.classList.add('hidden');

            results.classList.remove('hidden');

            results.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        } catch (error) {

            showError(
                error.message ||
                'Something went wrong while analyzing the reports.'
            );

        } finally {

            loading.classList.add('hidden');

            button.disabled = false;

            button.innerHTML = `
                <span>✨</span>
                Find Matches with AI
            `;

            button.classList.remove('opacity-70', 'cursor-not-allowed');

        }
    }

</script>

</body>
</html>
