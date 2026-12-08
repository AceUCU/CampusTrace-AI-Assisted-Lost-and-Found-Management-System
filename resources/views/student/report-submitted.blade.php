<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Report Submitted | FindIT</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#F0F2F5] flex items-center justify-center p-4">

    <main class="bg-white max-w-lg w-full rounded-3xl shadow-sm p-7 sm:p-9 text-center">

        <div class="w-20 h-20 rounded-full bg-green-100
                    flex items-center justify-center mx-auto">

            <span class="text-green-500 text-5xl">✓</span>

        </div>

        <h1 class="text-2xl font-extrabold text-[#001B44] mt-6">
            {{ $reportType }} Item Report Submitted!
        </h1>

        <p class="text-gray-500 text-sm mt-3">
            Your report has been successfully saved to FindIT.
        </p>

        @if ($reportType === 'Found')
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mt-6 text-sm text-blue-900 leading-relaxed">
                Please bring the found item to the Guard at the Front Gate so it can be safely kept and returned to its rightful owner.

                <p class="font-bold mt-3">
                    Thank you for your cooperation!
                </p>
            </div>
        @endif

        <div class="text-left bg-gray-50 border border-gray-100 rounded-xl p-5 mt-6 space-y-4">

            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase">
                    Report ID
                </p>

                <p class="font-bold text-[#001B44] mt-1">
                    #{{ $item->id }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase">
                    Report Type
                </p>

                <p class="font-semibold text-gray-800 mt-1">
                    {{ $reportType }} Item
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase">
                    Item Name
                </p>

                <p class="font-semibold text-gray-800 mt-1">
                    {{ $item->item_name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase">
                    Location
                </p>

                <p class="font-semibold text-gray-800 mt-1">
                    {{ $location }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase">
                    Date
                </p>

                <p class="font-semibold text-gray-800 mt-1">
                    {{ \Carbon\Carbon::parse($item->date)->format('m/d/y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase">
                    Status
                </p>

                <p class="font-semibold text-gray-800 mt-1">
                    {{ $item->status }}
                </p>
            </div>

        </div>

        <div class="mt-7 space-y-3">

            <a href="{{ route('student.my-reports') }}"
               class="block w-full bg-[#002DE3] hover:bg-blue-800
                      text-white font-bold py-4 rounded-xl transition">
                View My Reports
            </a>

            <a href="{{ route('student.dashboard') }}"
               class="block w-full bg-gray-100 hover:bg-gray-200
                      text-[#001B44] font-bold py-4 rounded-xl transition">
                Back to Dashboard
            </a>

        </div>

    </main>

</body>
</html>
