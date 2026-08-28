<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReplacementRequestRequest;
use App\Models\ReplacementRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;

class ReplacementRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = ReplacementRequest::with(['ticket', 'asset', 'requestedBy'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('replacement-requests.index', compact('requests'));
    }

    /**
     * File a new replacement request from a ticket where the vendor's
     * repair quote exceeded the asset's book value.
     */
    public function create(Ticket $ticket)
    {
        abort_unless($ticket->asset, 404, 'This ticket has no linked asset.');

        return view('replacement-requests.create', ['ticket' => $ticket->load('asset', 'vendorProcess')]);
    }

    public function store(StoreReplacementRequestRequest $request, Ticket $ticket)
    {
        abort_unless($ticket->asset, 404, 'This ticket has no linked asset.');

        ReplacementRequest::create(array_merge($request->validated(), [
            'ticket_id' => $ticket->id,
            'asset_id' => $ticket->asset_id,
            'requested_by' => auth()->id(),
            'book_value_at_request' => $ticket->asset->bookValue(),
            'vendor_quote_cost' => $ticket->vendorProcess?->repair_cost,
            'status' => 'pending',
        ]));

        return redirect()->route('replacement-requests.index')
            ->with('success', 'Replacement request submitted for approval.');
    }

    public function show(ReplacementRequest $replacementRequest)
    {
        $replacementRequest->load(['ticket.asset', 'asset', 'requestedBy', 'approvedBy']);

        return view('replacement-requests.show', compact('replacementRequest'));
    }

    public function approve(ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt() || auth()->user()->isProcurement(), 403);

        $replacementRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Replacement request approved.');
    }

    public function reject(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt() || auth()->user()->isProcurement(), 403);

        $request->validate(['notes' => ['nullable', 'string', 'max:1000']]);

        $replacementRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $request->input('notes'),
        ]);

        return back()->with('success', 'Replacement request rejected.');
    }

    public function markPurchased(ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isProcurement(), 403);
        abort_unless($replacementRequest->status === 'approved', 400, 'Only approved requests can be marked as purchased.');

        $replacementRequest->update(['status' => 'purchased']);

        return back()->with('success', 'Marked as purchased. Remember to update the asset record with the new unit.');
    }
}
