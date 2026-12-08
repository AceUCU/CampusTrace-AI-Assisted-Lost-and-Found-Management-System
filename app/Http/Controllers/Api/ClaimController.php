<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\Notification;
use App\Models\AdminNotification;
use App\Models\Verification;
use App\Models\LostItem;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ClaimController extends Controller
{
    /**
     * Get claims.
     * GET /api/claims
     */
    public function index(Request $request)
    {
        $query = Claim::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        return response()->json([
            'success' => true,
            'claims' => $query->latest()->get(),
        ]);
    }

    /**
     * Create a claim or reschedule an existing missed pickup.
     * POST /api/claims
     */
    public function store(Request $request)
    {
        // ======================================================
        // VALIDATE REQUEST DATA
        // ======================================================

        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'verification_id' => [
                'required',
                'integer',
                'exists:verifications,id',
            ],
            'item_id' => [
                'required',
                'integer',
                'exists:found_items,id',
            ],
            'item_name' => [
                'required',
                'string',
                'max:255',
            ],
            'meeting_point' => [
                'required',
                'string',
                'max:255',
            ],
            'schedule' => [
                'required',
                'date_format:Y-m-d H:i:s',
                'after:now',
            ],
        ]);

        // ======================================================
        // VALIDATE UCU WORKING HOURS
        // Allowed: 6:00 AM - 8:00 PM
        // ======================================================

        $pickupSchedule = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $validated['schedule']
        );

        $selectedSeconds =
            ($pickupSchedule->hour * 3600) +
            ($pickupSchedule->minute * 60) +
            $pickupSchedule->second;

        $openingTime = 6 * 3600;  // 6:00 AM
        $closingTime = 20 * 3600; // 8:00 PM

        if (
            $selectedSeconds < $openingTime ||
            $selectedSeconds > $closingTime
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Pickup appointments are only available from 6:00 AM to 8:00 PM.',
                'errors' => [
                    'schedule' => [
                        'Please select a pickup time between 6:00 AM and 8:00 PM.',
                    ],
                ],
            ], 422);
        }

        // ======================================================
        // CREATE OR RESCHEDULE CLAIM
        // ======================================================

        $result = DB::transaction(function () use ($validated) {

            // Find and lock the verification.
            $verification = Verification::whereKey(
                $validated['verification_id']
            )
                ->lockForUpdate()
                ->first();

            if (
                !$verification ||
                (int) $verification->user_id !==
                    (int) $validated['user_id'] ||
                strtolower(trim((string) $verification->status)) !== 'approved'
            ) {
                return [
                    'success' => false,
                    'status' => 404,
                    'message' => 'Approved verification request not found.',
                ];
            }

            // Make sure the found item belongs to this verification.
            if (
                (int) $verification->found_item_id !==
                (int) $validated['item_id']
            ) {
                return [
                    'success' => false,
                    'status' => 422,
                    'message' => 'The selected found item does not match the approved verification.',
                ];
            }

            // Lock the existing claim, if one exists.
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

                $scheduledTime = $existingClaim->schedule
                    ? Carbon::parse($existingClaim->schedule)
                    : null;

                // Pickup can be rescheduled if it was missed
                // or its scheduled time has already passed.
                $isMissed = $claimStatus === 'missed'
                    || (
                        $claimStatus === 'scheduled' &&
                        $scheduledTime &&
                        $scheduledTime->isPast()
                    );

                // Never reschedule completed claims.
                if (in_array($claimStatus, [
                    'completed',
                    'received',
                ], true)) {
                    return [
                        'success' => false,
                        'status' => 409,
                        'message' => 'This claim has already been received or completed. Rescheduling is no longer available.',
                    ];
                }

                if (!$isMissed) {
                    return [
                        'success' => false,
                        'status' => 409,
                        'message' => 'Your existing pickup is still scheduled. You can reschedule after missing the appointment.',
                    ];
                }

                // Update the existing claim instead of creating another.
                $existingClaim->schedule = $validated['schedule'];
                $existingClaim->meeting_point = $validated['meeting_point'];
                $existingClaim->claim_status = 'Scheduled';
                $existingClaim->save();

                // Notify the student.
                Notification::create([
                    'user_id' => $existingClaim->user_id,
                    'verification_id' => $verification->id,
                    'found_item_id' => $verification->found_item_id,
                    'title' => 'Pickup Rescheduled Successfully',
                    'message' => 'Your pickup for "' .
                        $existingClaim->item_name .
                        '" has been rescheduled to ' .
                        $existingClaim->schedule .
                        '. Your confirmation code is ' .
                        $existingClaim->confirmation_code . '.',
                    'is_read' => false,
                ]);

                // Notify the admin.
                AdminNotification::create([
                    'type' => 'claim',
                    'title' => 'Pickup Rescheduled',
                    'message' => 'A student rescheduled the pickup for "' .
                        $existingClaim->item_name .
                        '". New meeting point: ' .
                        $existingClaim->meeting_point .
                        '. New schedule: ' .
                        $existingClaim->schedule . '.',
                    'related_id' => $existingClaim->id,
                    'is_read' => false,
                ]);

                return [
                    'success' => true,
                    'rescheduled' => true,
                    'claim' => $existingClaim->fresh(),
                ];
            }

            // ==================================================
            // CREATE THE FIRST CLAIM SCHEDULE
            // ==================================================

            $claim = Claim::create([
                'user_id' => $validated['user_id'],
                'verification_id' => $verification->id,
                'confirmation_code' => strtoupper(Str::random(8)),
                'item_id' => $validated['item_id'],
                'item_name' => $validated['item_name'],
                'meeting_point' => $validated['meeting_point'],
                'schedule' => $validated['schedule'],
                'claim_status' => 'Scheduled',
            ]);

            // Notify the student.
            Notification::create([
                'user_id' => $claim->user_id,
                'verification_id' => $verification->id,
                'found_item_id' => $verification->found_item_id,
                'title' => 'Claim Scheduled Successfully',
                'message' => 'Your claim for "' .
                    $claim->item_name .
                    '" has been scheduled for ' .
                    $claim->schedule .
                    '. Your confirmation code is ' .
                    $claim->confirmation_code . '.',
                'is_read' => false,
            ]);

            // Notify the admin.
            AdminNotification::create([
                'type' => 'claim',
                'title' => 'New Claim Scheduled',
                'message' => 'A student scheduled a claim for "' .
                    $claim->item_name .
                    '". Meeting point: ' .
                    $claim->meeting_point .
                    '. Schedule: ' .
                    $claim->schedule . '.',
                'related_id' => $claim->id,
                'is_read' => false,
            ]);

            return [
                'success' => true,
                'rescheduled' => false,
                'claim' => $claim,
            ];
        });

        // ======================================================
        // HANDLE FAILED CLAIM REQUEST
        // ======================================================

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], $result['status']);
        }

        // ======================================================
        // RESCHEDULE SUCCESS RESPONSE
        // ======================================================

        if ($result['rescheduled']) {
            return response()->json([
                'success' => true,
                'message' => 'Your pickup has been rescheduled successfully.',
                'claim' => $result['claim'],
            ]);
        }

        // ======================================================
        // NEW CLAIM SUCCESS RESPONSE
        // ======================================================

        return response()->json([
            'success' => true,
            'message' => 'Claim scheduled successfully.',
            'claim' => $result['claim'],
        ], 201);
    }

    /**
     * Get one claim.
     * GET /api/claims/{id}
     */
    public function show(Request $request, $id)
    {
        $query = Claim::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $claim = $query->find($id);

        if (!$claim) {
            return response()->json([
                'success' => false,
                'message' => 'Claim not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'claim' => $claim,
        ]);
    }

    /**
     * Mark a claim as received and complete both reports.
     * POST /api/claims/{id}/received
     */
    public function markReceived(Request $request, $id)
    {
        $query = Claim::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $claim = $query->find($id);

        if (!$claim) {
            return response()->json([
                'success' => false,
                'message' => 'Claim not found.',
            ], 404);
        }

        $result = DB::transaction(function () use ($claim) {

            // Lock the claim.
            $lockedClaim = Claim::whereKey($claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            $alreadyReceived = strtolower(trim(
                (string) $lockedClaim->claim_status
            )) === 'received';

            // Find the related verification.
            $verification = Verification::whereKey(
                $lockedClaim->verification_id
            )
                ->lockForUpdate()
                ->first();

            if (!$verification) {
                return [
                    'success' => false,
                    'status' => 404,
                    'message' => 'The related verification could not be found.',
                ];
            }

            // Find and lock both reports.
            $lostItem = LostItem::whereKey(
                $verification->lost_item_id
            )
                ->lockForUpdate()
                ->first();

            $foundItem = FoundItem::whereKey(
                $verification->found_item_id
            )
                ->lockForUpdate()
                ->first();

            if (!$lostItem || !$foundItem) {
                return [
                    'success' => false,
                    'status' => 404,
                    'message' => 'The related lost or found report could not be found.',
                ];
            }

            // Mark claim as received.
            $lockedClaim->claim_status = 'Received';
            $lockedClaim->save();

            // Complete both reports.
            $lostItem->status = 'Completed';
            $lostItem->save();

            $foundItem->status = 'Completed';
            $foundItem->save();

            // Complete the verification.
            $verification->status = 'Completed';
            $verification->save();

            // Only send notifications the first time.
            if (!$alreadyReceived) {

                Notification::create([
                    'user_id' => $lockedClaim->user_id,
                    'verification_id' => $verification->id,
                    'found_item_id' => $foundItem->id,
                    'title' => 'Item Received Successfully',
                    'message' => 'Your claim for "' .
                        $lockedClaim->item_name .
                        '" has been marked as received. Both related reports are now completed.',
                    'is_read' => false,
                ]);

                AdminNotification::create([
                    'type' => 'claim',
                    'title' => 'Claim Completed',
                    'message' => 'The claim for "' .
                        $lockedClaim->item_name .
                        '" has been marked as received. Both associated Lost and Found reports are now Completed.',
                    'related_id' => $lockedClaim->id,
                    'is_read' => false,
                ]);
            }

            return [
                'success' => true,
                'already_received' => $alreadyReceived,
                'claim' => $lockedClaim->fresh(),
            ];
        });

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'success' => true,
            'message' => $result['already_received']
                ? 'This claim has already been completed.'
                : 'Claim completed successfully. Both Lost and Found reports have been marked as Completed.',
            'claim' => $result['claim'],
        ]);
    }
}
