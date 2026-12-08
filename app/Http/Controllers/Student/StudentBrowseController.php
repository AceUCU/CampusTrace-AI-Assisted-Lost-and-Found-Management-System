<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentBrowseController extends Controller
{
    /**
     * Display other students' active lost and found reports.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        abort_unless($userId, 401, 'You must log in to browse items.');

        // Get search input.
        $search = trim($request->query('search', ''));

        // Completed statuses.
        $completedItemStatuses = [
            'completed',
            'complete',
        ];

        $completedClaimStatuses = [
            'received',
            'completed',
            'complete',
            'returned',
            'claimed',
        ];

        // ==========================================
        // LOST ITEMS QUERY
        // ==========================================

        $lostItemsQuery = LostItem::with('user')
            ->where('user_id', '!=', $userId)
            ->where(function ($query) use ($completedItemStatuses) {
                $query->whereNull('status')
                    ->orWhereNotIn('status', $completedItemStatuses);
            })
            ->whereDoesntHave('verifications', function ($query) use ($completedClaimStatuses) {
                $query->where('status', 'completed')
                    ->orWhereHas('claim', function ($claimQuery) use ($completedClaimStatuses) {
                        $claimQuery->whereIn('claim_status', $completedClaimStatuses);
                    });
            })
            ->latest();

        // ==========================================
        // FOUND ITEMS QUERY
        // ==========================================

        $foundItemsQuery = FoundItem::with('user')
            ->where('user_id', '!=', $userId)
            ->where(function ($query) use ($completedItemStatuses) {
                $query->whereNull('status')
                    ->orWhereNotIn('status', $completedItemStatuses);
            })
            ->whereDoesntHave('verifications', function ($query) use ($completedClaimStatuses) {
                $query->where('status', 'completed')
                    ->orWhereHas('claim', function ($claimQuery) use ($completedClaimStatuses) {
                        $claimQuery->whereIn('claim_status', $completedClaimStatuses);
                    });
            })
            ->latest();

        // ==========================================
        // SEARCH FILTER
        // ==========================================

        if ($search !== '') {

            // Search LOST items.
            $lostItemsQuery->where(function ($query) use ($search) {
                $query->where('item_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('last_seen_location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });

            // Search FOUND items.
            $foundItemsQuery->where(function ($query) use ($search) {
                $query->where('item_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('found_location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // ==========================================
        // GET RESULTS
        // ==========================================

        $lostItems = $lostItemsQuery->get();

        $foundItems = $foundItemsQuery->get();

        // ==========================================
        // COUNT RESULTS
        // ==========================================

        $totalLostItems = $lostItems->count();

        $totalFoundItems = $foundItems->count();

        $totalItems = $totalLostItems + $totalFoundItems;

        // ==========================================
        // RETURN BLADE VIEW
        // ==========================================

        return view('student.browse-items', compact(
            'lostItems',
            'foundItems',
            'search',
            'totalLostItems',
            'totalFoundItems',
            'totalItems'
        ));
    }
}
