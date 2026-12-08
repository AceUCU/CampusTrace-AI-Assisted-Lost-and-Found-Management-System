<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\ClaimScheduleHistory;
use App\Models\Verification;
use App\Models\Notification;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StudentClaimController extends Controller
{
    /**
     * Display the pickup scheduling page.
     */
    public function create(Request $request)
    {
        $request->validate([
            'verification_id' => [
                'required',
                'integer',
                'exists:verifications,id',
            ],
        ]);

        $verification = Verification::with([
            'foundItem',
            'lostItem',
            'claim',
        ])
            ->where('id', $request->verification_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (
            strtolower(trim((string) $verification->status))
            !== 'approved'
        ) {
            return redirect()
                ->route('student.notifications')
                ->with('error', 'Only approved verifications can be scheduled.');
        }

        $claim = $verification->claim;

        /*
        |--------------------------------------------------------------------------
        | CHECK IF EXISTING CLAIM CAN BE RESCHEDULED
        |--------------------------------------------------------------------------
        */

        if ($claim) {
            $claimStatus = strtolower(trim(
                (string) $claim->claim_status
            ));

            $scheduledTime = $claim->schedule
                ? Carbon::parse($claim->schedule)
                : null;

            $completedStatuses = [
                'completed',
                'complete',
                'received',
                'returned',
                'claimed',
            ];

            if (in_array($claimStatus, $completedStatuses, true)) {
                return redirect()
                    ->route('student.notifications')
                    ->with(
                        'error',
                        'This claim has already been completed and cannot be rescheduled.'
                    );
            }

            $canReschedule = $claimStatus === 'missed'
                || (
                    $claimStatus === 'scheduled'
                    && $scheduledTime
                    && $scheduledTime->isPast()
                );

            if (!$canReschedule) {
                return redirect()
                    ->route('student.notifications')
                    ->with(
                        'error',
                        'You already have an active pickup schedule for this item.'
                    );
            }
        }

        if (!$verification->foundItem) {
            return redirect()
                ->route('student.notifications')
                ->with(
                    'error',
                    'The associated found item could not be found.'
                );
        }

        return view('student.claim-schedule', compact(
            'verification',
            'claim'
        ));
    }

    /**
     * Save or reschedule the pickup appointment.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | BASIC VALIDATION
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'verification_id' => [
                'required',
                'integer',
                'exists:verifications,id',
            ],

            'schedule' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'after:now',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | SERVER-SIDE CAMPUS OPERATING HOURS VALIDATION
        |--------------------------------------------------------------------------
        |
        | Allowed: 6:00 AM through 7:59 PM
        |
        */

        try {
            $selectedSchedule = Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $validated['schedule'],
                config('app.timezone')
            );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'schedule' => 'Please select a valid pickup date and time.',
                ]);
        }

        if (
            $selectedSchedule->hour < 6 ||
            $selectedSchedule->hour >= 20
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'schedule' => 'Pickup appointments are only available from 6:00 AM to 7:59 PM.',
                ]);
        }

        // Store using the application's configured timezone.
        $schedule = $selectedSchedule->format('Y-m-d H:i:s');

        /*
        |--------------------------------------------------------------------------
        | SAVE APPOINTMENT
        |--------------------------------------------------------------------------
        */

        $result = DB::transaction(function () use (
            $validated,
            $schedule
        ) {
            /*
             * Only the logged-in student's verification is allowed.
             * Lock the verification to prevent duplicate claim creation.
             */

            $verification = Verification::whereKey(
                $validated['verification_id']
            )
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->first();

            if (
                !$verification ||
                strtolower(trim((string) $verification->status)) !== 'approved'
            ) {
                return [
                    'success' => false,
                    'message' => 'Approved verification not found.',
                ];
            }

            $foundItem = $verification->foundItem()->first();

            if (!$foundItem) {
                return [
                    'success' => false,
                    'message' => 'The associated found item could not be found.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | CHECK EXISTING CLAIM
            |--------------------------------------------------------------------------
            */

            $existingClaim = Claim::where(
                'verification_id',
                $verification->id
            )
                ->lockForUpdate()
                ->first();

            if ($existingClaim) {
                $claimStatus = strtolower(trim(
                    (string) $existingClaim->claim_status
                ));

                $oldSchedule = $existingClaim->schedule
                    ? Carbon::parse($existingClaim->schedule)
                    : null;

                $completedStatuses = [
                    'completed',
                    'complete',
                    'received',
                    'returned',
                    'claimed',
                ];

                /*
                 * Completed claims cannot be rescheduled.
                 */

                if (in_array($claimStatus, $completedStatuses, true)) {
                    return [
                        'success' => false,
                        'message' => 'This claim has already been completed and cannot be rescheduled.',
                    ];
                }

                /*
                 * Only missed or expired scheduled appointments
                 * can be rescheduled.
                 */

                $canReschedule = $claimStatus === 'missed'
                    || (
                        $claimStatus === 'scheduled'
                        && $oldSchedule
                        && $oldSchedule->isPast()
                    );

                if (!$canReschedule) {
                    return [
                        'success' => false,
                        'message' => 'You already have an active pickup schedule.',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | RECORD THE PREVIOUS APPOINTMENT
                |--------------------------------------------------------------------------
                |
                | If the claim already has a history record, mark its
                | latest appointment as Missed.
                |
                | If it is an older claim without history, create the
                | missing history record before saving the new schedule.
                |
                */

                $latestHistory = ClaimScheduleHistory::where(
                    'claim_id',
                    $existingClaim->id
                )
                    ->orderByDesc('attempt_number')
                    ->lockForUpdate()
                    ->first();

                if ($latestHistory) {
                    $latestHistory->status = 'Missed';
                    $latestHistory->save();
                } elseif ($oldSchedule) {
                    ClaimScheduleHistory::create([
                        'claim_id' => $existingClaim->id,
                        'schedule' => $oldSchedule,
                        'status' => 'Missed',
                        'attempt_number' => 1,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | UPDATE EXISTING CLAIM
                |--------------------------------------------------------------------------
                |
                | Keep the existing confirmation code.
                | Do not create another claim.
                |
                */

                $existingClaim->schedule = $schedule;
                $existingClaim->meeting_point = 'Campus Security Office';
                $existingClaim->claim_status = 'Scheduled';
                $existingClaim->save();

                $claim = $existingClaim;

                /*
                |--------------------------------------------------------------------------
                | RECORD THE NEW RESCHEDULED APPOINTMENT
                |--------------------------------------------------------------------------
                */

                $nextAttempt = (int) ClaimScheduleHistory::where(
                    'claim_id',
                    $claim->id
                )->max('attempt_number') + 1;

                ClaimScheduleHistory::create([
                    'claim_id' => $claim->id,
                    'schedule' => $schedule,
                    'status' => 'Rescheduled',
                    'attempt_number' => $nextAttempt,
                ]);

                $notificationTitle = 'Pickup Rescheduled Successfully';

                $notificationMessage = 'Your pickup for "'
                    . $claim->item_name
                    . '" has been rescheduled to '
                    . $claim->schedule
                    . '. Your confirmation code is '
                    . $claim->confirmation_code . '.';

                $adminTitle = 'Pickup Rescheduled';

                $adminMessage = 'A student rescheduled a pickup for "'
                    . $claim->item_name
                    . '". Meeting point: '
                    . $claim->meeting_point
                    . '. New schedule: '
                    . $claim->schedule . '.';

            } else {
                /*
                |--------------------------------------------------------------------------
                | CREATE NEW CLAIM
                |--------------------------------------------------------------------------
                */

                $claim = Claim::create([
                    'user_id' => Auth::id(),
                    'verification_id' => $verification->id,
                    'confirmation_code' => strtoupper(Str::random(8)),
                    'item_id' => $foundItem->id,
                    'item_name' => $verification->item_name,
                    'meeting_point' => 'Campus Security Office',
                    'schedule' => $schedule,
                    'claim_status' => 'Scheduled',
                ]);

                /*
                |--------------------------------------------------------------------------
                | RECORD THE FIRST PICKUP APPOINTMENT
                |--------------------------------------------------------------------------
                */

                ClaimScheduleHistory::create([
                    'claim_id' => $claim->id,
                    'schedule' => $schedule,
                    'status' => 'Scheduled',
                    'attempt_number' => 1,
                ]);

                $notificationTitle = 'Claim Scheduled Successfully';

                $notificationMessage = 'Your claim for "'
                    . $claim->item_name
                    . '" has been scheduled for '
                    . $claim->schedule
                    . '. Your confirmation code is '
                    . $claim->confirmation_code . '.';

                $adminTitle = 'New Claim Scheduled';

                $adminMessage = 'A student scheduled a pickup for "'
                    . $claim->item_name
                    . '". Meeting point: '
                    . $claim->meeting_point
                    . '. Schedule: '
                    . $claim->schedule . '.';
            }

            /*
            |--------------------------------------------------------------------------
            | NOTIFY THE STUDENT
            |--------------------------------------------------------------------------
            */

            Notification::create([
                'user_id' => Auth::id(),
                'verification_id' => $verification->id,
                'lost_item_id' => $verification->lost_item_id,
                'found_item_id' => $foundItem->id,
                'claim_schedule_id' => $claim->id,
                'title' => $notificationTitle,
                'message' => $notificationMessage,
                'is_read' => false,
            ]);

            /*
            |--------------------------------------------------------------------------
            | NOTIFY THE ADMINISTRATOR
            |--------------------------------------------------------------------------
            */

            AdminNotification::create([
                'type' => 'claim',
                'title' => $adminTitle,
                'message' => $adminMessage,
                'related_id' => $claim->id,
                'is_read' => false,
            ]);

            return [
                'success' => true,
                'claim' => $claim,
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | HANDLE FAILED OPERATION
        |--------------------------------------------------------------------------
        */

        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }

        /*
        |--------------------------------------------------------------------------
        | SUCCESS REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('student.notifications')
            ->with(
                'success',
                'Your pickup has been scheduled successfully! Confirmation code: '
                . $result['claim']->confirmation_code
            );
    }
}
