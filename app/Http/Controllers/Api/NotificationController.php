<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Claim;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // ==========================================
    // GET NOTIFICATIONS FOR THE STUDENT
    // ==========================================

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ]);

        $notifications = Notification::query()
            ->leftJoin(
                'found_items',
                'notifications.found_item_id',
                '=',
                'found_items.id'
            )
            ->leftJoin(
                'verifications',
                'notifications.verification_id',
                '=',
                'verifications.id'
            )
            ->where(
                'notifications.user_id',
                $validated['user_id']
            )
            ->select([
                'notifications.id',
                'notifications.user_id',
                'notifications.verification_id',
                'notifications.found_item_id',
                'notifications.title',
                'notifications.message',

                // READ / UNREAD STATUS
                'notifications.is_read',

                // NOTIFICATION DATE
                'notifications.created_at',

                // ACTUAL FOUND ITEM DETAILS
                'found_items.item_name as found_item_name',
                'found_items.image_url as found_item_image_url',

                // SAVED GEMINI AI RESULT
                'verifications.match_confidence',
                'verifications.match_status',
            ])

            // CHECK WHETHER A PICKUP CLAIM ALREADY EXISTS
            ->selectSub(
                Claim::query()
                    ->selectRaw('1')
                    ->whereColumn(
                        'claims.verification_id',
                        'notifications.verification_id'
                    )
                    ->limit(1),
                'has_claim'
            )

            ->orderByDesc('notifications.created_at')
            ->get();

        // COUNT ONLY UNREAD NOTIFICATIONS
        $unreadCount = $notifications->where(
            'is_read',
            false
        )->count();

        return response()->json([
            'success' => true,

            // ALL STUDENT NOTIFICATIONS
            'notifications' => $notifications,

            // UNREAD NOTIFICATION COUNT
            'unread_count' => $unreadCount,

        ], 200);
    }


    // ==========================================
    // CREATE NOTIFICATION
    // ==========================================

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'verification_id' => [
                'nullable',
                'integer',
                'exists:verifications,id',
            ],

            'found_item_id' => [
                'nullable',
                'integer',
                'exists:found_items,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'message' => [
                'required',
                'string',
            ],
        ]);

        $notification = Notification::create([
            'user_id' => $validated['user_id'],

            'verification_id' =>
                $validated['verification_id'] ?? null,

            'found_item_id' =>
                $validated['found_item_id'] ?? null,

            'title' => $validated['title'],

            'message' => $validated['message'],

            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,

            'message' => 'Notification created successfully.',

            'notification' => $notification,

        ], 201);
    }
}
