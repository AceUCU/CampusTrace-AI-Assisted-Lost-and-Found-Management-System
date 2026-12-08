<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Verification;
use App\Models\Notification;
use App\Models\AdminNotification;
use App\Models\FoundItem;
use App\Models\LostItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    // ============================================================
    // GET VERIFICATION RECORDS
    // ============================================================

    public function index(Request $request)
    {
        $query = Verification::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        return response()->json([
            'success' => true,
            'items' => $query->latest()->get(),
        ], 200);
    }

    // ============================================================
    // SUBMIT VERIFICATION
    // ============================================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'lost_item_id' => 'required|integer|exists:lost_items,id',
            'found_item_id' => 'required|integer|exists:found_items,id',

            'item_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'lost_location' => 'required|string|max:255',
            'date_lost' => 'required|date',
            'color' => 'nullable|string|max:100',
            'photo_url' => 'required|url|max:2048',

            'match_confidence' => 'nullable|numeric|min:0|max:100',
            'match_status' => 'nullable|string|max:100',
        ]);

        return DB::transaction(function () use ($validated) {

            $lostItem = LostItem::whereKey($validated['lost_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $foundItem = FoundItem::whereKey($validated['found_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Make sure the lost report belongs to this student.
            if ((int) $lostItem->user_id !== (int) $validated['user_id']) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only verify your own lost item report.',
                ], 403);
            }

            // Prevent students from claiming their own found reports.
            if (
                $foundItem->user_id !== null &&
                (int) $foundItem->user_id === (int) $validated['user_id']
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot claim your own found item report.',
                ], 403);
            }

            // Prevent verification of completed reports.
            if (
                strtolower(trim((string) $lostItem->status)) === 'completed' ||
                strtolower(trim((string) $foundItem->status)) === 'completed'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'This item has already been completed and is no longer available for verification.',
                ], 409);
            }

            // Both reports must have an AI match.
            if (
                strtolower(trim((string) $lostItem->status)) !== 'matched' ||
                strtolower(trim((string) $foundItem->status)) !== 'matched'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Both reports must have a confirmed AI potential match before submitting verification.',
                ], 409);
            }

            // Prevent duplicate active verification requests.
            $existingVerification = Verification::where(
                function ($query) use ($lostItem, $foundItem) {
                    $query->where('lost_item_id', $lostItem->id)
                        ->orWhere('found_item_id', $foundItem->id);
                }
            )
                ->whereIn(DB::raw('LOWER(status)'), ['pending', 'approved'])
                ->exists();

            if ($existingVerification) {
                return response()->json([
                    'success' => false,
                    'message' => 'One of these reports already has a pending or approved verification.',
                ], 409);
            }

            // Create verification record.
            $validated['status'] = 'Pending';

            $verification = Verification::create($validated);

            // Notify the student.
            Notification::create([
                'user_id' => $verification->user_id,
                'lost_item_id' => $verification->lost_item_id,
                'found_item_id' => $verification->found_item_id,
                'verification_id' => $verification->id,
                'title' => 'Verification Submitted',
                'message' => 'Your verification request for "' .
                    $verification->item_name .
                    '" has been submitted successfully. We will notify you when there is an update.',
                'is_read' => false,
            ]);

            // Notify the Admin Dashboard.
            AdminNotification::create([
                'type' => 'verification',
                'title' => 'New Verification Request',
                'message' => 'A student submitted a verification request for "' .
                    $verification->item_name .
                    '". Please review the request.',
                'related_id' => $verification->id,
                'is_read' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Verification submitted successfully.',
                'item' => $verification,
                'report_id' => $verification->id,
                'lost_item_id' => $lostItem->id,
                'found_item_id' => $foundItem->id,
                'match_confidence' => $verification->match_confidence,
                'match_status' => $verification->match_status,
            ], 201);
        });
    }

    // ============================================================
    // APPROVE OR REJECT VERIFICATION
    // ============================================================

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        return DB::transaction(function () use ($validated, $id) {

            $verification = Verification::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Do not change a completed verification.
            if (
                strtolower(trim((string) $verification->status)) === 'completed'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'This verification has already been completed.',
                ], 409);
            }

            // Lock both associated reports.
            $lostItem = LostItem::whereKey($verification->lost_item_id)
                ->lockForUpdate()
                ->first();

            $foundItem = FoundItem::whereKey($verification->found_item_id)
                ->lockForUpdate()
                ->first();

            if (!$lostItem || !$foundItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'The associated Lost or Found report could not be found.',
                ], 404);
            }

            // Never overwrite completed reports.
            if (
                strtolower(trim((string) $lostItem->status)) === 'completed' ||
                strtolower(trim((string) $foundItem->status)) === 'completed'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'One of these reports has already been completed.',
                ], 409);
            }

            // Update verification status.
            $verification->status = $validated['status'];
            $verification->save();

            // Keep both reports as Matched.
            $lostItem->status = 'Matched';
            $lostItem->save();

            $foundItem->status = 'Matched';
            $foundItem->save();

            // Prepare notification based on admin decision.
            if ($validated['status'] === 'Approved') {

                $notificationTitle = 'Verification Approved';

                $notificationMessage =
                    'Good news! Your ownership verification for "' .
                    $verification->item_name .
                    '" has been approved. You can now schedule an appointment to claim your item.';

            } else {

                $notificationTitle = 'Verification Rejected';

                $notificationMessage =
                    'Your ownership verification for "' .
                    $verification->item_name .
                    '" has been rejected by the Admin. Please contact the administration if you need assistance.';
            }

            // Avoid creating duplicate notifications.
            $alreadyNotified = Notification::where(
                'user_id',
                $verification->user_id
            )
                ->where('verification_id', $verification->id)
                ->where('title', $notificationTitle)
                ->exists();

            // Create notification for the student.
            if ($verification->user_id && !$alreadyNotified) {

                Notification::create([
                    'user_id' => $verification->user_id,
                    'lost_item_id' => $verification->lost_item_id,
                    'found_item_id' => $verification->found_item_id,
                    'verification_id' => $verification->id,
                    'title' => $notificationTitle,
                    'message' => $notificationMessage,
                    'is_read' => false,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Verification status updated and student notification processed successfully.',
                'item' => $verification,
                'lost_item_status' => $lostItem->status,
                'found_item_status' => $foundItem->status,
            ], 200);
        });
    }
}
