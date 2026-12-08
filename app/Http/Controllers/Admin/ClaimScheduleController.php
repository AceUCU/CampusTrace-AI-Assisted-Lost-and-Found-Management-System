<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Verification;
use App\Models\Claim;
use App\Models\ClaimScheduleHistory;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class ClaimScheduleController extends Controller
{
    /**
     * Display all claim schedules.
     *
     * Automatically mark expired scheduled appointments as Missed.
     * Load pickup history so the admin can see previous appointments
     * and rescheduled appointments.
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | MARK EXPIRED APPOINTMENTS AS MISSED
        |--------------------------------------------------------------------------
        |
        | When a scheduled pickup date has passed and the claim is still
        | Scheduled, update its status to Missed.
        |
        */

        $expiredClaims = Claim::whereRaw(
            'LOWER(claim_status) = ?',
            ['scheduled']
        )
            ->whereNotNull('schedule')
            ->where('schedule', '<', now())
            ->get();

        foreach ($expiredClaims as $expiredClaim) {
            DB::transaction(function () use ($expiredClaim) {

                $claim = Claim::whereKey($expiredClaim->id)
                    ->lockForUpdate()
                    ->first();

                if (!$claim) {
                    return;
                }

                // Recheck the status and schedule after acquiring the lock.
                if (
                    strtolower(trim((string) $claim->claim_status)) !== 'scheduled'
                    || !$claim->schedule
                    || $claim->schedule->isFuture()
                ) {
                    return;
                }

                $claim->claim_status = 'Missed';
                $claim->save();

                /*
                |--------------------------------------------------------------------------
                | UPDATE PICKUP HISTORY
                |--------------------------------------------------------------------------
                */

                $currentHistory = ClaimScheduleHistory::where(
                    'claim_id',
                    $claim->id
                )
                    ->where('schedule', $claim->schedule)
                    ->first();

                if ($currentHistory) {
                    $currentHistory->status = 'Missed';
                    $currentHistory->save();
                } else {
                    /*
                     * Support older claims that were created before
                     * pickup history tracking was implemented.
                     */
                    $nextAttempt = (int) ClaimScheduleHistory::where(
                        'claim_id',
                        $claim->id
                    )->max('attempt_number') + 1;

                    ClaimScheduleHistory::create([
                        'claim_id' => $claim->id,
                        'schedule' => $claim->schedule,
                        'status' => 'Missed',
                        'attempt_number' => max(1, $nextAttempt),
                    ]);
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | LOAD VERIFICATIONS AND PICKUP HISTORY
        |--------------------------------------------------------------------------
        */

        $verifications = Verification::with([
            'user',
            'lostItem',
            'foundItem',
            'claim.user',
            'claim.foundItem',
            'claim.scheduleHistories',
        ])
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | WAITING CLAIMS
        |--------------------------------------------------------------------------
        |
        | Approved verifications without an existing claim.
        |
        */

        $waiting = $verifications->filter(function ($verification) {
            return strtolower(trim((string) ($verification->status ?? ''))) === 'approved'
                && !$verification->claim;
        });

        /*
        |--------------------------------------------------------------------------
        | SCHEDULED CLAIMS
        |--------------------------------------------------------------------------
        |
        | Approved or completed verifications with an existing claim.
        | Missed claims remain here so the admin can see their status.
        |
        */

        $scheduled = $verifications->filter(function ($verification) {
            return in_array(
                strtolower(trim((string) ($verification->status ?? ''))),
                ['approved', 'completed']
            ) && $verification->claim;
        });

        /*
        |--------------------------------------------------------------------------
        | REJECTED VERIFICATIONS
        |--------------------------------------------------------------------------
        */

        $rejected = $verifications->filter(function ($verification) {
            return strtolower(trim((string) ($verification->status ?? ''))) === 'rejected';
        });

        return view('admin.claim-schedules', compact(
            'waiting',
            'scheduled',
            'rejected'
        ));
    }

    /**
     * Mark a scheduled claim and its linked reports as completed.
     * Notify both the claimant and the student who reported finding the item.
     */
    public function complete($claimId)
    {
        return DB::transaction(function () use ($claimId) {

            /*
            |--------------------------------------------------------------------------
            | LOCK THE CLAIM
            |--------------------------------------------------------------------------
            */

            $claim = Claim::whereKey($claimId)
                ->lockForUpdate()
                ->firstOrFail();

            $claimStatus = strtolower(trim(
                (string) $claim->claim_status
            ));

            // Prevent duplicate completion.
            if (in_array($claimStatus, [
                'completed',
                'complete',
            ], true)) {
                return redirect()->back()->with(
                    'success',
                    'This claim has already been marked as completed.'
                );
            }

            // A missed appointment must be rescheduled first.
            if ($claimStatus === 'missed') {
                return redirect()->back()->with(
                    'error',
                    'This pickup appointment was missed. The student must reschedule it before it can be completed.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | FIND AND LOCK THE LINKED VERIFICATION
            |--------------------------------------------------------------------------
            */

            $verification = Verification::whereKey($claim->verification_id)
                ->lockForUpdate()
                ->first();

            if (!$verification) {
                return redirect()->back()->with(
                    'error',
                    'The verification associated with this claim could not be found.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | FIND AND LOCK THE LINKED FOUND ITEM
            |--------------------------------------------------------------------------
            */

            $foundItem = FoundItem::whereKey($claim->item_id)
                ->lockForUpdate()
                ->first();

            /*
            |--------------------------------------------------------------------------
            | FIND AND LOCK THE LINKED LOST ITEM
            |--------------------------------------------------------------------------
            */

            $lostItem = LostItem::whereKey($verification->lost_item_id)
                ->lockForUpdate()
                ->first();

            if (!$foundItem || !$lostItem) {
                return redirect()->back()->with(
                    'error',
                    'The linked lost or found report could not be found. Please check the report relationships.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDATE ITEM RELATIONSHIP
            |--------------------------------------------------------------------------
            */

            if (
                (int) $verification->found_item_id !== (int) $foundItem->id
            ) {
                return redirect()->back()->with(
                    'error',
                    'The claim and verification are linked to different found reports.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | MARK CLAIM AS COMPLETED
            |--------------------------------------------------------------------------
            */

            $claim->claim_status = 'Completed';
            $claim->save();

            /*
            |--------------------------------------------------------------------------
            | MARK PICKUP HISTORY AS COMPLETED
            |--------------------------------------------------------------------------
            |
            | Only the latest appointment is marked Completed.
            | Previous missed appointments remain in the history.
            |
            */

            $currentHistory = ClaimScheduleHistory::where(
                'claim_id',
                $claim->id
            )
                ->orderByDesc('attempt_number')
                ->first();

            if ($currentHistory) {
                $currentHistory->status = 'Completed';
                $currentHistory->save();
            } elseif ($claim->schedule) {
                /*
                 * Support older claims without a history record.
                 */
                ClaimScheduleHistory::create([
                    'claim_id' => $claim->id,
                    'schedule' => $claim->schedule,
                    'status' => 'Completed',
                    'attempt_number' => 1,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | MARK VERIFICATION AS COMPLETED
            |--------------------------------------------------------------------------
            */

            $verification->status = 'Completed';
            $verification->save();

            /*
            |--------------------------------------------------------------------------
            | MARK FOUND REPORT AS COMPLETED
            |--------------------------------------------------------------------------
            */

            $foundItem->status = 'Completed';
            $foundItem->save();

            /*
            |--------------------------------------------------------------------------
            | MARK LOST REPORT AS COMPLETED
            |--------------------------------------------------------------------------
            */

            $lostItem->status = 'Completed';
            $lostItem->save();

            /*
            |--------------------------------------------------------------------------
            | NOTIFICATION 1: STUDENT WHO CLAIMED THE ITEM
            |--------------------------------------------------------------------------
            */

            $claimantUserId = $verification->user_id;

            $claimantAlreadyNotified = false;

            if ($claimantUserId) {
                $claimantAlreadyNotified = Notification::where(
                    'user_id',
                    $claimantUserId
                )
                    ->where('verification_id', $verification->id)
                    ->where('title', 'Item Completed')
                    ->exists();
            }

            if ($claimantUserId && !$claimantAlreadyNotified) {
                Notification::create([
                    'user_id' => $claimantUserId,
                    'verification_id' => $verification->id,
                    'found_item_id' => $foundItem->id,
                    'title' => 'Item Completed',
                    'message' => 'Your item "' . $verification->item_name
                        . '" has been successfully returned to you. Your claim is now completed.',
                    'is_read' => false,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | NOTIFICATION 2: STUDENT WHO REPORTED FINDING THE ITEM
            |--------------------------------------------------------------------------
            */

            $foundReporterUserId = $foundItem->user_id;

            // Avoid sending a second notification to the same user.
            if (
                $foundReporterUserId &&
                (int) $foundReporterUserId !== (int) $claimantUserId
            ) {
                $reporterAlreadyNotified = Notification::where(
                    'user_id',
                    $foundReporterUserId
                )
                    ->where('verification_id', $verification->id)
                    ->where('title', 'Item Returned Successfully')
                    ->exists();

                if (!$reporterAlreadyNotified) {
                    Notification::create([
                        'user_id' => $foundReporterUserId,
                        'verification_id' => $verification->id,
                        'found_item_id' => $foundItem->id,
                        'title' => 'Item Returned Successfully',
                        'message' => 'The item "' . $foundItem->item_name
                            . '" you reported finding has been successfully returned to its rightful owner. Thank you for helping reunite the item with its owner!',
                        'is_read' => false,
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            return redirect()->back()->with(
                'success',
                'The claim has been completed successfully. Both students have been notified.'
            );
        });
    }
}
