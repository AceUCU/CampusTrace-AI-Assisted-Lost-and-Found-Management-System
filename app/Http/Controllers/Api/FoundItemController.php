<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FoundItem;
use App\Models\Notification;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class FoundItemController extends Controller
{
    /**
     * Relationships needed by the report tracking screen.
     *
     * Found Item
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

    // SUBMIT FOUND ITEM REPORT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'brand' => 'nullable|string|max:255',
            'found_location' => 'required|string|max:255',
            'date' => 'required|string|max:50',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:2048',
        ]);

        // Newly submitted reports always start as Pending.
        $validated['status'] = 'Pending';

        $foundItem = FoundItem::create($validated);

        // Notify the student who reported the found item.
        Notification::create([
            'user_id' => $foundItem->user_id,
            'title' => 'Found Item Report Submitted',
            'message' => 'Your found item report for "'
                . $foundItem->item_name
                . '" has been submitted successfully. Please bring the found item to the Guard at the Front Gate so it can be safely kept and returned to its rightful owner. Thank you for your cooperation!',
            'is_read' => false,
        ]);

        // Notify the Admin Dashboard.
        AdminNotification::create([
            'type' => 'found_item',
            'title' => 'New Found Item',
            'message' => 'A new found item report was submitted: "'
                . $foundItem->item_name
                . '". Found at '
                . $foundItem->found_location
                . '.',
            'related_id' => $foundItem->id,
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Found item report submitted successfully.',
            'data' => $foundItem->load(
                $this->reportRelationships()
            ),
        ], 201);
    }

    // GET THE CURRENT USER'S FOUND ITEMS
    // Includes verification and claim information.
    // Completed reports are included for report history.
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $items = FoundItem::with($this->reportRelationships())
            ->where('user_id', $request->user_id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'items' => $items,
        ], 200);
    }

    // GET AVAILABLE FOUND ITEMS FOR THE CAMPUS BROWSE SCREEN
    // Completed items are hidden from the directory.
    public function browse()
    {
        $items = FoundItem::with('user')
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

    // GET ONE FOUND ITEM
    public function show($id)
    {
        $foundItem = FoundItem::with(
            $this->reportRelationships()
        )->find($id);

        if (!$foundItem) {
            return response()->json([
                'message' => 'Found item report not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Found item report retrieved successfully.',
            'item' => $foundItem,
        ], 200);
    }

    // UPDATE FOUND ITEM REPORT
    public function update(Request $request, $id)
    {
        $foundItem = FoundItem::find($id);

        if (!$foundItem) {
            return response()->json([
                'message' => 'Found item report not found.',
            ], 404);
        }

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ((int) $request->user_id !== (int) $foundItem->user_id) {
            return response()->json([
                'message' => 'You are not allowed to edit this report.',
            ], 403);
        }

        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'brand' => 'nullable|string|max:255',
            'found_location' => 'required|string|max:255',
            'date' => 'required|string|max:50',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:2048',
        ]);

        // Do not allow editing to overwrite the report status.
        $foundItem->update($validated);

        return response()->json([
            'message' => 'Found item report updated successfully.',
            'item' => $foundItem->fresh()->load(
                $this->reportRelationships()
            ),
        ], 200);
    }

    // DELETE FOUND ITEM REPORT
    public function destroy(Request $request, $id)
    {
        $foundItem = FoundItem::find($id);

        if (!$foundItem) {
            return response()->json([
                'message' => 'Found item report not found.',
            ], 404);
        }

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ((int) $request->user_id !== (int) $foundItem->user_id) {
            return response()->json([
                'message' => 'You are not allowed to delete this report.',
            ], 403);
        }

        $foundItem->delete();

        return response()->json([
            'message' => 'Found item report deleted successfully.',
        ], 200);
    }
}
