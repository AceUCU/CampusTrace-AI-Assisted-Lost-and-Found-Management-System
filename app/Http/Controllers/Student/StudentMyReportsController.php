<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentMyReportsController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        abort_unless(
            $userId,
            401,
            'You must log in to view your reports.'
        );

        // Get the student's Lost Item reports.
        $lostReports = LostItem::where('user_id', $userId)
            ->with([
                'verifications.claim',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        // Get the student's Found Item reports.
        $foundReports = FoundItem::where('user_id', $userId)
            ->with([
                'verifications.claim',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        // Calculate progress for both report types.
        $this->applyProgress($lostReports);
        $this->applyProgress($foundReports);

        $totalReports = $lostReports->count()
            + $foundReports->count();

        $allReports = $lostReports->concat($foundReports);

        // Calculate overall progress using every report.
        $overallCompletion = $totalReports > 0
            ? round($allReports->avg('progress_percentage'))
            : 0;

        $completedReports = $allReports->filter(function ($report) {
            return $report->progress_step === 5;
        })->count();

        return view('student.my-reports', compact(
            'lostReports',
            'foundReports',
            'totalReports',
            'overallCompletion',
            'completedReports'
        ));
    }

    /**
     * Calculate the current progress of each report.
     *
     * 1 = Pending
     * 2 = Matched
     * 3 = Verification
     * 4 = Claim Schedule
     * 5 = Completed
     */
    private function applyProgress($reports): void
    {
        $steps = [
            1 => [
                'name' => 'Pending',
                'description' => 'Your report has been submitted and is waiting for a possible match.',
            ],

            2 => [
                'name' => 'Matched',
                'description' => 'A possible matching lost and found item has been identified.',
            ],

            3 => [
                'name' => 'Verification',
                'description' => 'Ownership verification has been submitted and is being reviewed.',
            ],

            4 => [
                'name' => 'Claim Schedule',
                'description' => 'Your verification has been approved. You can proceed with pickup scheduling.',
            ],

            5 => [
                'name' => 'Completed',
                'description' => 'The item has been successfully received or returned.',
            ],
        ];

        foreach ($reports as $item) {

            /*
            |--------------------------------------------------------------------------
            | GET LATEST VERIFICATION
            |--------------------------------------------------------------------------
            */

            $verification = $item->verifications
                ->sortByDesc('created_at')
                ->first();

            /*
            |--------------------------------------------------------------------------
            | GET RELATED CLAIM
            |--------------------------------------------------------------------------
            */

            $claim = $verification?->claim;

            /*
            |--------------------------------------------------------------------------
            | NORMALIZE STATUSES
            |--------------------------------------------------------------------------
            */

            $itemStatus = strtolower(trim(
                (string) $item->status
            ));

            $verificationStatus = strtolower(trim(
                (string) ($verification?->status ?? '')
            ));

            $matchStatus = strtolower(trim(
                (string) ($verification?->match_status ?? '')
            ));

            $claimStatus = strtolower(trim(
                (string) ($claim?->claim_status ?? '')
            ));

            /*
            |--------------------------------------------------------------------------
            | DETECT EXPIRED PICKUP APPOINTMENTS
            |--------------------------------------------------------------------------
            |
            | This only changes the status displayed in My Reports.
            | It does not update the actual claim_status in the database.
            |
            */

            $claimSchedule = $claim?->schedule
                ? Carbon::parse($claim->schedule)
                : null;

            $claimWasMissed = $claimStatus === 'missed';

            $claimIsExpired = (
                $claimStatus === 'scheduled' &&
                $claimSchedule !== null &&
                $claimSchedule->isPast()
            );

            $claimWasMissed = $claimWasMissed || $claimIsExpired;

            /*
            |--------------------------------------------------------------------------
            | DISPLAY CLAIM STATUS
            |--------------------------------------------------------------------------
            */

            $displayClaimStatus = $claimStatus;

            if ($claimWasMissed) {
                $displayClaimStatus = 'missed';
            }

            /*
            |--------------------------------------------------------------------------
            | RESCHEDULING ELIGIBILITY
            |--------------------------------------------------------------------------
            */

            $canReschedule = (
                $claimWasMissed &&
                $verificationStatus === 'approved'
            );

            /*
            |--------------------------------------------------------------------------
            | DETERMINE REPORT PROGRESS
            |--------------------------------------------------------------------------
            */

            $currentStep = 1;

            /*
             * STAGE 5: COMPLETED
             */

            if (
                in_array($itemStatus, [
                    'completed',
                    'complete',
                ], true) ||

                in_array($claimStatus, [
                    'received',
                    'completed',
                    'complete',
                    'returned',
                    'claimed',
                ], true) ||

                $verificationStatus === 'completed'
            ) {
                $currentStep = 5;
            }

            /*
             * STAGE 4: CLAIM SCHEDULE
             *
             * An approved verification moves here
             * even if the student has not scheduled
             * the pickup yet.
             */

            elseif (
                $verificationStatus === 'approved' ||
                $claim !== null
            ) {
                $currentStep = 4;
            }

            /*
             * STAGE 3: VERIFICATION
             */

            elseif ($verification) {
                $currentStep = 3;
            }

            /*
             * STAGE 2: MATCHED
             */

            elseif (
                in_array($itemStatus, [
                    'matched',
                    'match',
                    'possible match',
                    'possible_match',
                ], true) ||

                in_array($matchStatus, [
                    'matched',
                    'high match',
                    'possible match',
                    'possible_match',
                ], true)
            ) {
                $currentStep = 2;
            }

            /*
             * STAGE 1: PENDING
             */

            else {
                $currentStep = 1;
            }

            /*
            |--------------------------------------------------------------------------
            | CALCULATE PROGRESS PERCENTAGE
            |--------------------------------------------------------------------------
            */

            $progressPercentage = match ($currentStep) {
                1 => 0,
                2, 3 => 33,
                4 => 67,
                5 => 100,
                default => 0,
            };

            /*
            |--------------------------------------------------------------------------
            | ATTACH PROGRESS INFORMATION
            |--------------------------------------------------------------------------
            */

            $item->progress_step = $currentStep;

            $item->progress_label =
                $steps[$currentStep]['name'];

            $item->progress_description =
                $steps[$currentStep]['description'];

            $item->progress_steps = $steps;

            $item->progress_percentage =
                $progressPercentage;

            /*
            |--------------------------------------------------------------------------
            | ATTACH RELATED RECORDS FOR BLADE
            |--------------------------------------------------------------------------
            */

            $item->latest_verification = $verification;

            $item->latest_claim = $claim;

            /*
            |--------------------------------------------------------------------------
            | ATTACH CLAIM DISPLAY INFORMATION
            |--------------------------------------------------------------------------
            |
            | Use these properties in my-reports.blade.php:
            |
            | $item->display_claim_status
            | $item->claim_was_missed
            | $item->can_reschedule
            |
            */

            $item->display_claim_status = $displayClaimStatus;

            $item->claim_was_missed = $claimWasMissed;

            $item->can_reschedule = $canReschedule;
        }
    }
}
