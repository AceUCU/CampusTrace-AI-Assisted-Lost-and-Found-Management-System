<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoundItem;
use App\Models\LostItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;

class AdminItemController extends Controller
{
    /**
     * Admin adds a found item.
     */
    public function storeFound(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'found_location' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imageUrl = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('found-items', 'public');
            $imageUrl = asset('storage/' . $imagePath);
        }

        FoundItem::create([
            'user_id' => Auth::id(),
            'item_name' => $validated['item_name'],
            'category' => $validated['category'],
            'brand' => $validated['brand'] ?? null,
            'found_location' => $validated['found_location'],
            'date' => $validated['date'],
            'description' => $validated['description'] ?? null,
            'image_url' => $imageUrl,
            'status' => 'Active',
        ]);

        return redirect()
            ->route('admin.lost-items')
            ->with('success', 'Found item added successfully.');
    }

    /**
     * Admin deletes a lost item.
     */
    public function destroyLost($id)
    {
        $item = LostItem::findOrFail($id);

        try {
            $item->delete();

            return redirect()
                ->route('admin.lost-items')
                ->with('success', 'Lost item report deleted successfully.');

        } catch (QueryException $e) {
            return redirect()
                ->route('admin.lost-items')
                ->with('error', 'Unable to delete this lost item because it is associated with other records.');
        }
    }

    /**
     * Admin deletes a found item.
     */
    public function destroyFound($id)
    {
        $item = FoundItem::findOrFail($id);

        try {
            $item->delete();

            return redirect()
                ->route('admin.lost-items')
                ->with('success', 'Found item report deleted successfully.');

        } catch (QueryException $e) {
            return redirect()
                ->route('admin.lost-items')
                ->with('error', 'Unable to delete this found item because it is associated with other records.');
        }
    }
}
