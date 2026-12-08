<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use App\Models\Notification;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class LostItemController extends Controller
{
    /**
     * Relationships needed by the report tracking screen.
     *
     * Lost Item
     *   -> Verifications
     *       -> Claim
     */
    private function reportRelationships(): array
    {
        return [
            'user',
            'verifications.claim',
        ];
    }

    // GET THE CURRENT USER'S LOST ITEMS
    // Includes verification and claim information for report tracking.
    // Completed reports are included for report history.
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $items = LostItem::with($this->reportRelationships())
            ->where('user_id', $request->user_id)
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'success' => true,
            'items' => $items,
        ], 200);
    }

    // GET AVAILABLE LOST ITEMS FOR THE CAMPUS BROWSE SCREEN
    // Completed items are hidden from the directory.
    public function browse()
    {
        $items = LostItem::with('user')
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhereRaw(
                        "LOWER(TRIM(status)) != ?",
                        ['completed']
                    );
            })
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'items' => $items,
        ], 200);
    }

    // SUBMIT LOST ITEM REPORT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'item_name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'last_seen_location' => 'required|string|max:255',
            'date' => 'required|string|max:20',
            'description' => 'nullable|string',
            'image_url' => ['nullable', 'url', 'max:2048'],
        ]);

        // Every newly submitted report starts as Pending.
        $validated['status'] = 'Pending';

        $lostItem = LostItem::create($validated);

        // Notify the student.
        Notification::create([
            'user_id' => $lostItem->user_id,
            'title' => 'Lost Item Report Submitted',
            'message' => 'Your lost item report for "'
                . $lostItem->item_name
                . '" has been submitted successfully.',
            'is_read' => false,
        ]);

        // Notify the Admin Dashboard.
        AdminNotification::create([
            'type' => 'lost_item',
            'title' => 'New Lost Item',
            'message' => 'A new lost item report was submitted: "'
                . $lostItem->item_name
                . '". Last seen at '
                . $lostItem->last_seen_location
                . '.',
            'related_id' => $lostItem->id,
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lost item report submitted successfully.',
            'item' => $lostItem->load(
                $this->reportRelationships()
            ),
        ], 201);
    }

    // GET ONE LOST ITEM
    public function show($id)
    {
        $lostItem = LostItem::with(
            $this->reportRelationships()
        )->find($id);

        if (!$lostItem) {
            return response()->json([
                'message' => 'Lost item report not found.',
            ], 404);
        }

        return response()->json([
            'item' => $lostItem,
        ], 200);
    }

    // UPDATE LOST ITEM REPORT
    public function update(Request $request, $id)
    {
        $lostItem = LostItem::find($id);

        if (!$lostItem) {
            return response()->json([
                'message' => 'Lost item report not found.',
            ], 404);
        }

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ((int) $request->user_id !== (int) $lostItem->user_id) {
            return response()->json([
                'message' => 'You are not allowed to edit this report.',
            ], 403);
        }

        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'last_seen_location' => 'required|string|max:255',
            'date' => 'required|string|max:20',
            'description' => 'nullable|string',
            'image_url' => ['nullable', 'url', 'max:2048'],
        ]);

        // Do not allow editing to overwrite the report status.
        $lostItem->update($validated);

        return response()->json([
            'message' => 'Lost item report updated successfully.',
            'item' => $lostItem->fresh()->load(
                $this->reportRelationships()
            ),
        ], 200);
    }

    // DELETE LOST ITEM REPORT
    public function destroy(Request $request, $id)
    {
        $lostItem = LostItem::find($id);

        if (!$lostItem) {
            return response()->json([
                'message' => 'Lost item report not found.',
            ], 404);
        }

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ((int) $request->user_id !== (int) $lostItem->user_id) {
            return response()->json([
                'message' => 'You are not allowed to delete this report.',
            ], 403);
        }

        $lostItem->delete();

        return response()->json([
            'message' => 'Lost item report deleted successfully.',
        ], 200);
    }
}
