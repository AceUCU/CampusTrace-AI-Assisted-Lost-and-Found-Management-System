@php
    /*
     * The controller should attach progress_step, latestClaim,
     * and latestVerification to each report.
     */

    $currentStep = (int) ($item->progress_step ?? 1);
    $currentStep = max(1, min(5, $currentStep));

    $steps = [
        1 => 'Pending',
        2 => 'Matched',
        3 => 'Verification',
        4 => 'Claim Schedule',
        5 => 'Complete',
    ];

    $latestClaim = $item->latestClaim ?? null;
@endphp

<div class="mt-6 bg-white border border-slate-200 rounded-xl p-4 sm:p-5">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
        <div>
            <h5 class="text-xs font-extrabold text-slate-800">
                Report Progress
            </h5>

            <p class="text-[10px] text-slate-400 mt-1">
                Track the progress of this report.
            </p>
        </div>

        <span class="text-[10px] font-bold px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 w-fit">
            {{ $steps[$currentStep] }}
        </span>
    </div>

    {{-- PROGRESS BAR --}}
    <div class="relative">

        <div class="absolute top-4 left-[10%] right-[10%] h-1 bg-slate-200 rounded-full"></div>

        <div class="absolute top-4 left-[10%] h-1 bg-blue-600 rounded-full transition-all"
             style="width: {{ (($currentStep - 1) / 4) * 80 }}%;">
        </div>

        <div class="relative grid grid-cols-5 gap-1">

            @foreach ($steps as $number => $label)
                @php
                    $isCompleted = $number <= $currentStep;
                    $isCurrent = $number === $currentStep;
                @endphp

                <div class="flex flex-col items-center text-center min-w-0">

                    <div class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center border-2 text-[10px] font-extrabold
                        {{ $isCompleted
                            ? 'bg-blue-600 border-blue-600 text-white'
                            : 'bg-white border-slate-300 text-slate-400' }}">

                        @if ($number < $currentStep)
                            ✓
                        @elseif ($number === $currentStep)
                            {{ $number }}
                        @else
                            {{ $number }}
                        @endif

                    </div>

                    <p class="mt-2 text-[9px] sm:text-[10px] leading-tight font-bold
                        {{ $isCurrent ? 'text-blue-700' : ($isCompleted ? 'text-slate-700' : 'text-slate-400') }}">
                        {{ $label }}
                    </p>

                    @if ($isCurrent)
                        <span class="mt-1 text-[8px] text-blue-600 font-bold">
                            CURRENT
                        </span>
                    @endif

                </div>
            @endforeach

        </div>
    </div>

    {{-- CLAIM INFORMATION --}}
    @if ($latestClaim)

        <div class="mt-6 pt-4 border-t border-slate-100">

            <div class="flex items-center gap-2 mb-3">
                <span class="text-base">📅</span>

                <h6 class="text-xs font-extrabold text-slate-800">
                    Claim Schedule Details
                </h6>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                        Meeting Point
                    </p>

                    <p class="text-xs font-semibold text-slate-700 break-words">
                        {{ $latestClaim->meeting_point ?: 'Not provided' }}
                    </p>
                </div>

                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                        Scheduled Date and Time
                    </p>

                    <p class="text-xs font-semibold text-slate-700">
                        {{ $latestClaim->schedule
                            ? \Illuminate\Support\Carbon::parse($latestClaim->schedule)->format('M d, Y - h:i A')
                            : 'Not scheduled' }}
                    </p>
                </div>

                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                        Claim Status
                    </p>

                    @php
                        $claimStatus = strtolower($latestClaim->claim_status ?? 'scheduled');
                    @endphp

                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold
                        {{ in_array($claimStatus, ['completed', 'complete', 'received', 'claimed'])
                            ? 'text-emerald-700'
                            : (in_array($claimStatus, ['rejected', 'cancelled'])
                                ? 'text-red-700'
                                : 'text-blue-700') }}">

                        <span class="w-1.5 h-1.5 rounded-full
                            {{ in_array($claimStatus, ['completed', 'complete', 'received', 'claimed'])
                                ? 'bg-emerald-500'
                                : (in_array($claimStatus, ['rejected', 'cancelled'])
                                    ? 'bg-red-500'
                                    : 'bg-blue-500') }}">
                        </span>

                        {{ ucfirst($claimStatus) }}
                    </span>
                </div>

                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                        Confirmation Code
                    </p>

                    <p class="text-xs font-extrabold text-slate-700 tracking-wider">
                        {{ $latestClaim->confirmation_code ?: 'Not available' }}
                    </p>
                </div>

            </div>
        </div>

    @else

        <div class="mt-5 pt-4 border-t border-slate-100">
            <p class="text-[10px] text-slate-400 leading-relaxed">
                Claim schedule information will appear here once a claim has been scheduled.
            </p>
        </div>

    @endif

</div>