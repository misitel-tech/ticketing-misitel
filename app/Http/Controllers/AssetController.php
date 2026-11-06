<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $assets = Asset::query()
            ->when($request->query('search'), function ($q, $term) {
                $q->where(function ($sub) use ($term) {
                    $sub->where('asset_name', 'like', "%{$term}%")
                        ->orWhere('code_ga', 'like', "%{$term}%")
                        ->orWhere('serial_number', 'like', "%{$term}%")
                        ->orWhere('pic_name', 'like', "%{$term}%");
                });
            })
            ->when(
                $request->query('status'),
                fn ($q, $status) => $q->where('status', $status),
                // Default view: hide disposed assets so the main list stays
                // focused on what's actually in use. Explicitly filtering
                // ?status=retired (via the "Disposal" tab) still shows them.
                fn ($q) => $q->where('status', '!=', 'retired')
            )
            ->orderBy('asset_name')
            ->paginate(15)
            ->withQueryString();

            $statusCounts = Asset::whereIn('status', ['retired', 'pending_verification'])
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $disposedCount = (int) ($statusCounts['retired'] ?? 0);
        $pendingCount = (int) ($statusCounts['pending_verification'] ?? 0);

        return view('assets.index', compact('assets', 'disposedCount', 'pendingCount'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(StoreAssetRequest $request)
    {
        Asset::create($request->validated());

        return redirect()->route('assets.index')->with('success', 'Asset created.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['tickets' => fn ($q) => $q->latest()->limit(20)]);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', compact('asset'));
    }

    public function update(UpdateAssetRequest $request, Asset $asset)
    {
        $asset->update($request->validated());

        return redirect()->route('assets.index')->with('success', 'Asset updated.');
    }

    public function destroy(Asset $asset)
    {
        // Block deletion if this asset is still referenced by a ticket that
        // hasn't reached a final state — deleting it mid-workflow would
        // orphan the ticket's asset reference while IT/Procurement may
        // still be actively working the case.
        $activeStatuses = ['open', 'in_progress', 'internal_repair', 'waiting_replacement_form', 'waiting_procurement', 'sent_to_vendor', 'waiting_vendor', 'item_returned'];

        $hasActiveTicket = $asset->tickets()->whereIn('status', $activeStatuses)->exists();

        if ($hasActiveTicket) {
            return back()->with('error', "Cannot delete {$asset->asset_name} — it still has an active (unfinished) ticket. Resolve or close that ticket first.");
        }

        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted.');
    }

    /**
     * Check if Code GA already exists (AJAX endpoint)
     */
    public function checkCodeGa(Request $request)
    {
        $code = $request->query('code');
        
        if (empty($code)) {
            return response()->json(['exists' => false]);
        }
        
        $exists = Asset::where('code_ga', $code)->exists();
        
        return response()->json(['exists' => $exists]);
    }

    /**
     * Manually mark an asset as disposed (e.g. broken beyond repair,
     * outside the ticket/replacement flow). Also used automatically by
     * ReplacementRequestController::confirmReceived() when a replacement
     * is finalized — see that method for the automatic path.
     */
    public function dispose(Request $request, Asset $asset)
    {
        $request->validate([
            'disposal_reason' => ['required', 'string', 'max:1000'],
        ]);

        $asset->update([
            'status' => 'retired',
            'disposed_at' => now(),
            'disposal_reason' => $request->input('disposal_reason'),
            'disposed_by' => auth()->id(),
        ]);

        // Releasing the asset also closes out any active assignment —
        // a disposed asset can't still be "held" by someone.
        $asset->currentAssignment?->update(['returned_at' => now()]);

        return back()->with('success', "{$asset->asset_name} marked as disposed.");
    }

    /**
     * Undo a disposal (e.g. marked by mistake). Brings it back to 'active'
     * status but keeps the disposal history fields for audit purposes
     * (cleared here since it's no longer disposed).
     */
    public function restore(Asset $asset)
    {
        $asset->update([
            'status' => 'active',
            'disposed_at' => null,
            'disposal_reason' => null,
            'disposed_by' => null,
        ]);

        return back()->with('success', "{$asset->asset_name} restored to active.");
    }
}
