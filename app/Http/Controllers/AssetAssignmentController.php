<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnAssetAssignmentRequest;
use App\Http\Requests\StoreAssetAssignmentRequest;
use App\Models\Asset;
use Illuminate\Support\Facades\DB;

class AssetAssignmentController extends Controller
{
    /**
     * Assign an asset to a user. If the asset already has an active
     * (unreturned) assignment, it's automatically closed out first —
     * an asset can only be actively held by one person at a time.
     */
    public function store(StoreAssetAssignmentRequest $request, Asset $asset)
    {
        DB::transaction(function () use ($request, $asset) {
            $asset->currentAssignment?->update([
                'returned_at' => now(),
                'notes' => trim(($asset->currentAssignment->notes ?? '') . "\n[Auto-returned: reassigned to another user]"),
            ]);

            $asset->assignments()->create([
                'user_id' => $request->validated('user_id'),
                'assigned_by' => auth()->id(),
                'assigned_at' => $request->validated('assigned_at'),
                'condition_out' => $request->validated('condition_out'),
                'notes' => $request->validated('notes'),
            ]);
        });

        return back()->with('success', 'Asset assigned successfully.');
    }

    /**
     * Mark the asset's current active assignment as returned.
     */
    public function return(ReturnAssetAssignmentRequest $request, Asset $asset)
    {
        $assignment = $asset->currentAssignment;

        abort_unless($assignment, 404, 'This asset has no active assignment to return.');

        $assignment->update([
            'returned_at' => now(),
            'condition_in' => $request->validated('condition_in'),
            'notes' => trim(($assignment->notes ?? '') . "\n" . ($request->validated('notes') ?? '')),
        ]);

        return back()->with('success', 'Asset marked as returned.');
    }
}
