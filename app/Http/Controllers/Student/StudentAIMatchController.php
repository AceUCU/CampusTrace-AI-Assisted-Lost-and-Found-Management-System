<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\AIMatchController;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Models\AiMatchRejection;
use App\Models\Verification;
use App\Models\Notification;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentAIMatchController extends Controller
{
    /**
     * Display the AI Matching page.
     */
    public function index()
    {
        $userId = Auth::id();

        $lostItems = LostItem::where('user_id', $userId)
            ->whereRaw("LOWER(COALESCE(status, '')) != ?", ['completed'])
            ->latest()
            ->get();

        // Load the reporting student's name with each Found Item.
        $foundItems = FoundItem::with('user:id,name')
            ->where('user_id', '!=', $userId)
            ->whereRaw("LOWER(COALESCE(status, '')) != ?", ['completed'])
            ->latest()
            ->get();

        return view('student.ai-matching', compact(
            'lostItems',
            'foundItems'
        ));
    }

    /**
     * Display the ownership verification form for a selected AI match.
     */
    public function showVerification(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'lost_item_id' => 'required|integer|min:1',
            'found_item_id' => 'required|integer|min:1',
            'match_confidence' => 'required|numeric|min:60|max:100',
            'match_status' => 'nullable|string|max:100',
        ]);

        // Only allow the student to verify their own Lost Item.
        $lostItem = LostItem::where('id', $validated['lost_item_id'])
            ->where('user_id', $userId)
            ->firstOrFail();

        // The Found Item must belong to another student.
        $foundItem = FoundItem::with('user:id,name')
            ->where('id', $validated['found_item_id'])
            ->where('user_id', '!=', $userId)
            ->firstOrFail();

        // Prevent verification of completed reports.
        if (
            strtolower(trim((string) $lostItem->status)) === 'completed' ||
            strtolower(trim((string) $foundItem->status)) === 'completed'
        ) {
            return redirect()
                ->route('student.ai-matching')
                ->with('error', 'Completed reports cannot be verified.');
        }

        // Prevent verification of a previously rejected match.
        $wasRejected = AiMatchRejection::where('user_id', $userId)
            ->where('lost_item_id', $lostItem->id)
            ->where('found_item_id', $foundItem->id)
            ->exists();

        if ($wasRejected) {
            return redirect()
                ->route('student.ai-matching')
                ->with('error', 'You previously rejected this AI match.');
        }

        // Prevent duplicate active verification requests.
        $existingVerification = Verification::where(function ($query) use ($lostItem, $foundItem) {
            $query->where('lost_item_id', $lostItem->id)
                ->orWhere('found_item_id', $foundItem->id);
        })
            ->whereIn(DB::raw('LOWER(status)'), ['pending', 'approved'])
            ->exists();

        if ($existingVerification) {
            return redirect()
                ->route('student.ai-matching')
                ->with('error', 'One of these reports already has a pending or approved verification.');
        }

        $matchConfidence = (float) $validated['match_confidence'];
        $matchStatus = $validated['match_status'] ?? 'Potential Match';

        return view('student.verify-ownership', compact(
            'lostItem',
            'foundItem',
            'matchConfidence',
            'matchStatus'
        ));
    }

    /**
     * Automatically compare one Lost Item against eligible Found Items.
     *
     * Adds the name of the student who reported each Found Item
     * to the AI matching JSON response.
     */
    public function compare(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'lost_item_id' => 'required|integer|min:1',
        ]);

        $lostItem = LostItem::where('id', $validated['lost_item_id'])
            ->where('user_id', $userId)
            ->first();

        if (!$lostItem) {
            return response()->json([
                'success' => false,
                'message' => 'You can only compare your own Lost Item reports.',
            ], 403);
        }

        if (strtolower(trim((string) $lostItem->status)) === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Completed Lost Item reports cannot be matched again.',
            ], 409);
        }

        // Run the existing Gemini AI matching process.
        $response = app(AIMatchController::class)
            ->compareAll($request);

        // Only enrich JSON responses.
        if (!$response instanceof JsonResponse) {
            return $response;
        }

        $data = $response->getData(true);

        if (!is_array($data)) {
            return $response;
        }

        /*
         * Collect Found Item IDs from both result collections.
         */
        $foundItemIds = [];

        foreach (['matches', 'all_results'] as $collection) {
            if (!isset($data[$collection]) || !is_array($data[$collection])) {
                continue;
            }

            foreach ($data[$collection] as $match) {
                if (!is_array($match)) {
                    continue;
                }

                $foundItem = $match['found_item'] ?? [];

                if (!is_array($foundItem)) {
                    continue;
                }

                $foundItemId = $foundItem['id']
                    ?? $match['found_item_id']
                    ?? null;

                if ($foundItemId && is_numeric($foundItemId)) {
                    $foundItemIds[] = (int) $foundItemId;
                }
            }
        }

        $foundItemIds = array_values(array_unique($foundItemIds));

        /*
         * Retrieve the Found Items and their reporting students.
         *
         * Only the student's ID and name are retrieved.
         * Private information such as email and phone number
         * is not included in the AI matching response.
         */
        $foundItems = FoundItem::with('user:id,name')
            ->whereIn('id', $foundItemIds)
            ->get()
            ->keyBy('id');

        /*
         * Add found_by to each AI result.
         */
        foreach (['matches', 'all_results'] as $collection) {
            if (!isset($data[$collection]) || !is_array($data[$collection])) {
                continue;
            }

            foreach ($data[$collection] as $index => $match) {
                if (!is_array($match)) {
                    continue;
                }

                $foundItemData = $match['found_item'] ?? [];

                if (!is_array($foundItemData)) {
                    continue;
                }

                $foundItemId = $foundItemData['id']
                    ?? $match['found_item_id']
                    ?? null;

                $foundItem = $foundItemId
                    ? $foundItems->get((int) $foundItemId)
                    : null;

                $finderName = $foundItem?->user?->name
                    ?? 'Unknown User';

                $data[$collection][$index]['found_item']['found_by'] =
                    $finderName;
            }
        }

        // Return the original AI response with the additional finder names.
        return response()->json(
            $data,
            $response->getStatusCode(),
            $response->headers->all()
        );
    }

    /**
     * Reject a specific Lost Item and Found Item AI match.
     */
    public function reject(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'lost_item_id' => 'required|integer|min:1',
            'found_item_id' => 'required|integer|min:1',
        ]);

        $lostItem = LostItem::where('id', $validated['lost_item_id'])
            ->where('user_id', $userId)
            ->first();

        if (!$lostItem) {
            return response()->json([
                'success' => false,
                'message' => 'You can only reject matches involving your own Lost Item report.',
            ], 403);
        }

        $foundItem = FoundItem::where('id', $validated['found_item_id'])
            ->where('user_id', '!=', $userId)
            ->first();

        if (!$foundItem) {
            return response()->json([
                'success' => false,
                'message' => 'The selected Found Item is invalid.',
            ], 404);
        }

        if (
            strtolower(trim((string) $lostItem->status)) === 'completed' ||
            strtolower(trim((string) $foundItem->status)) === 'completed'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Completed reports cannot be rejected as AI matches.',
            ], 409);
        }

        AiMatchRejection::firstOrCreate([
            'user_id' => $userId,
            'lost_item_id' => $lostItem->id,
            'found_item_id' => $foundItem->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'This match has been rejected successfully.',
        ]);
    }

    /**
     * Submit an ownership verification request from an AI match.
     */
    public function verify(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'lost_item_id' => 'required|integer|min:1',
            'found_item_id' => 'required|integer|min:1',
            'match_confidence' => 'required|numeric|min:60|max:100',
            'match_status' => 'nullable|string|max:100',
            'ownership_confirmation' => 'required|accepted',
        ]);

        return DB::transaction(function () use ($validated, $userId) {

            $lostItem = LostItem::where('id', $validated['lost_item_id'])
                ->lockForUpdate()
                ->first();

            if (!$lostItem || (int) $lostItem->user_id !== (int) $userId) {
                return redirect()
                    ->route('student.ai-matching')
                    ->with('error', 'You can only verify your own Lost Item report.');
            }

            $foundItem = FoundItem::where('id', $validated['found_item_id'])
                ->lockForUpdate()
                ->first();

            if (!$foundItem || (int) $foundItem->user_id === (int) $userId) {
                return redirect()
                    ->route('student.ai-matching')
                    ->with('error', 'The selected Found Item is invalid.');
            }

            if (
                strtolower(trim((string) $lostItem->status)) === 'completed' ||
                strtolower(trim((string) $foundItem->status)) === 'completed'
            ) {
                return redirect()
                    ->route('student.ai-matching')
                    ->with('error', 'Completed reports cannot be verified.');
            }

            // Do not submit a pair that the student already rejected.
            $wasRejected = AiMatchRejection::where('user_id', $userId)
                ->where('lost_item_id', $lostItem->id)
                ->where('found_item_id', $foundItem->id)
                ->exists();

            if ($wasRejected) {
                return redirect()
                    ->route('student.ai-matching')
                    ->with('error', 'You previously rejected this match.');
            }

            // Prevent another active verification from using either report.
            $existingVerification = Verification::where(function ($query) use ($lostItem, $foundItem) {
                $query->where('lost_item_id', $lostItem->id)
                    ->orWhere('found_item_id', $foundItem->id);
            })
                ->whereIn(DB::raw('LOWER(status)'), ['pending', 'approved'])
                ->exists();

            if ($existingVerification) {
                return redirect()
                    ->route('student.ai-matching')
                    ->with('error', 'One of these reports already has a pending or approved verification.');
            }

            // The AI match must have at least 60% confidence.
            $confidence = (float) $validated['match_confidence'];

            // Prepare verification information from the actual Lost Item report.
            $lostLocation = trim((string) $lostItem->last_seen_location);
            $dateLost = $lostItem->date;
            $photoUrl = $lostItem->image_url;

            if (!$lostLocation || !$dateLost || !$photoUrl) {
                return redirect()
                    ->route('student.ai-matching')
                    ->with('error', 'Your Lost Item report must have a location, date, and photo before verification can be submitted.');
            }

            // Create the verification request.
            $verification = Verification::create([
                'user_id' => $userId,
                'lost_item_id' => $lostItem->id,
                'found_item_id' => $foundItem->id,
                'item_name' => $lostItem->item_name,
                'brand' => $lostItem->brand,
                'lost_location' => $lostLocation,
                'date_lost' => $dateLost,
                'photo_url' => $photoUrl,
                'status' => 'Pending',
                'match_confidence' => $confidence,
                'match_status' => $validated['match_status'] ?? 'Potential Match',
            ]);

            // Keep both reports marked as Matched while verification is pending.
            $lostItem->status = 'Matched';
            $lostItem->save();

            $foundItem->status = 'Matched';
            $foundItem->save();

            // Notify the student who submitted the verification.
            Notification::create([
                'user_id' => $userId,
                'verification_id' => $verification->id,
                'found_item_id' => $foundItem->id,
                'title' => 'Verification Submitted',
                'message' => 'Your ownership verification request for "'
                    . $verification->item_name
                    . '" has been submitted successfully. We will notify you when the Admin reviews it.',
                'is_read' => false,
            ]);

            // Notify the Admin Dashboard.
            AdminNotification::create([
                'type' => 'verification',
                'title' => 'New Verification Request',
                'message' => 'A student submitted an ownership verification request for "'
                    . $verification->item_name
                    . '". Please review the request.',
                'related_id' => $verification->id,
                'is_read' => false,
            ]);

            // Redirect to Student Dashboard after successful submission.
            return redirect()
                ->route('student.dashboard')
                ->with(
                    'success',
                    'Your ownership verification request has been submitted successfully. Please wait for Admin review.'
                );
        });
    }
}
