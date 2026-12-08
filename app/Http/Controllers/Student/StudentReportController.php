<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Models\Notification;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentReportController extends Controller
{
    /**
     * Display the Lost Item form.
     */
    public function createLost()
    {
        return view('student.report-form', [
            'reportType' => 'lost',
        ]);
    }

    /**
     * Display the Found Item form.
     */
    public function createFound()
    {
        return view('student.report-form', [
            'reportType' => 'found',
        ]);
    }

    /**
     * Save a Lost Item report.
     */
    public function storeLost(Request $request)
    {
        // Make sure a student is logged in.
        $userId = Auth::id();

        abort_unless($userId, 401, 'You must log in to submit a report.');

        // Validate submitted information.
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|in:Electronics,Bags,Clothing,Accessories,Documents,Others',
            'brand' => 'nullable|string|max:255',
            'last_seen_location' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string|max:5000',
            'image_url' => 'nullable|url|max:2048',
        ]);

        // Save the report and notifications together.
        $item = DB::transaction(function () use ($validated, $userId) {

            $item = LostItem::create([
                'user_id' => $userId,
                'item_name' => $validated['item_name'],
                'category' => $validated['category'],
                'brand' => $validated['brand'] ?? null,
                'last_seen_location' => $validated['last_seen_location'],
                'date' => $validated['date'],
                'description' => $validated['description'] ?? null,
                'image_url' => $validated['image_url'] ?? null,
                'status' => 'Pending',
            ]);

            // Notify the student.
            Notification::create([
                'user_id' => $userId,
                'lost_item_id' => $item->id,
                'title' => 'Lost Item Report Submitted',
                'message' => 'Your lost item report for "'
                    . $item->item_name
                    . '" has been submitted successfully.',
                'is_read' => false,
            ]);

            // Notify the administrator.
            AdminNotification::create([
                'type' => 'lost_item',
                'title' => 'New Lost Item',
                'message' => 'A new lost item report was submitted: '
                    . $item->item_name
                    . ' - Location: '
                    . $item->last_seen_location,
                'related_id' => $item->id,
                'is_read' => false,
            ]);

            return $item;
        });

        return redirect()->route('student.report.submitted', [
            'type' => 'lost',
            'id' => $item->id,
        ])->with('success', 'Lost item report submitted successfully.');
    }

    /**
     * Save a Found Item report.
     */
    public function storeFound(Request $request)
    {
        // Make sure a student is logged in.
        $userId = Auth::id();

        abort_unless($userId, 401, 'You must log in to submit a report.');

        // Validate submitted information.
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|in:Electronics,Bags,Clothing,Accessories,Documents,Others',
            'brand' => 'nullable|string|max:255',
            'found_location' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string|max:5000',
            'image_url' => 'nullable|url|max:2048',
        ]);

        // Save the report and notifications together.
        $item = DB::transaction(function () use ($validated, $userId) {

            $item = FoundItem::create([
                'user_id' => $userId,
                'item_name' => $validated['item_name'],
                'category' => $validated['category'],
                'brand' => $validated['brand'] ?? null,
                'found_location' => $validated['found_location'],
                'date' => $validated['date'],
                'description' => $validated['description'] ?? null,
                'image_url' => $validated['image_url'] ?? null,
                'status' => 'Pending',
            ]);

            // Notify the student.
            Notification::create([
                'user_id' => $userId,
                'found_item_id' => $item->id,
                'title' => 'Found Item Report Submitted',
                'message' => 'Your found item report for "'
                    . $item->item_name
                    . '" has been submitted successfully. Please bring the found item to the Guard at the Front Gate.',
                'is_read' => false,
            ]);

            // Notify the administrator.
            AdminNotification::create([
                'type' => 'found_item',
                'title' => 'New Found Item',
                'message' => 'A new found item report was submitted: '
                    . $item->item_name
                    . ' - Location: '
                    . $item->found_location,
                'related_id' => $item->id,
                'is_read' => false,
            ]);

            return $item;
        });

        return redirect()->route('student.report.submitted', [
            'type' => 'found',
            'id' => $item->id,
        ])->with('success', 'Found item report submitted successfully.');
    }

    /**
     * Display the submitted report confirmation.
     * Students can only view their own reports.
     */
    public function submitted(string $type, int $id)
    {
        abort_unless(in_array($type, ['lost', 'found'], true), 404);

        $userId = Auth::id();

        abort_unless($userId, 401, 'You must log in to view this report.');

        if ($type === 'lost') {

            $item = LostItem::where('user_id', $userId)
                ->findOrFail($id);

            $location = $item->last_seen_location;
            $reportType = 'Lost';

        } else {

            $item = FoundItem::where('user_id', $userId)
                ->findOrFail($id);

            $location = $item->found_location;
            $reportType = 'Found';
        }

        return view('student.report-submitted', [
            'item' => $item,
            'reportType' => $reportType,
            'location' => $location,
        ]);
    }
}
