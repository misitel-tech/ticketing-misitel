<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReplacementRequestRequest;
use App\Models\Asset;
use App\Models\ReplacementRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReplacementRequestController extends Controller
{
    public function __construct(protected TicketService $ticketService)
    {
    }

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
     * The formal request form — filled directly by IT (per updated flow),
     * reachable once IT has moved the ticket to 'waiting_replacement_form'.
     * Submitting is final: it's auto-approved immediately (see store()).
     */
    public function create(Ticket $ticket)
    {
        abort_unless(auth()->user()->isIt(), 403, 'Only IT can fill out this form.');
        abort_unless($ticket->status === 'waiting_replacement_form', 400, 'This ticket is not waiting for a replacement request form.');
        abort_if($ticket->replacementRequest, 400, 'A request has already been submitted for this ticket.');

        return view('replacement-requests.create', ['ticket' => $ticket->load('asset')]);
    }

    public function store(StoreReplacementRequestRequest $request, Ticket $ticket)
    {
        abort_unless(auth()->user()->isIt(), 403, 'Only IT can fill out this form.');
        abort_unless($ticket->status === 'waiting_replacement_form', 400, 'This ticket is not waiting for a replacement request form.');

        $data = $request->validated();
        $data['requires_signature'] = $request->boolean('requires_signature');

        if ($request->hasFile('reference_image')) {
            $data['reference_image'] = $request->file('reference_image')->store('replacement-requests', 'public');
        }

        ReplacementRequest::create(array_merge($data, [
            'ticket_id' => $ticket->id,
            'asset_id' => $ticket->asset_id,
            'requested_by' => $ticket->user_id,
            'book_value_at_request' => $ticket->asset?->bookValue(),
            'vendor_quote_cost' => $ticket->vendorProcess?->repair_cost,
            'status' => 'approved',
            'it_reviewed_by' => auth()->id(),
            'it_reviewed_at' => now(),
            'it_signer_name' => auth()->user()->name,
        ]));

        $this->ticketService->transition(
            $ticket,
            'waiting_procurement',
            auth()->user(),
            'Replacement request filled & approved by IT. Waiting for physical purchase.'
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Replacement request submitted & approved. You can now preview/download the formal request document.');
    }

    /**
     * Resubmission form after IT sent it back for revision.
     */
    public function edit(ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->id() === $replacementRequest->ticket->user_id, 403);
        abort_unless($replacementRequest->status === 'needs_revision', 400, 'This request is not open for revision.');

        return view('replacement-requests.edit', [
            'ticket' => $replacementRequest->ticket->load('asset'),
            'replacementRequest' => $replacementRequest,
        ]);
    }

    public function update(StoreReplacementRequestRequest $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->id() === $replacementRequest->ticket->user_id, 403);
        abort_unless($replacementRequest->status === 'needs_revision', 400, 'This request is not open for revision.');

        $data = $request->validated();

        if ($request->hasFile('reference_image')) {
            $data['reference_image'] = $request->file('reference_image')->store('replacement-requests', 'public');
        }

        $replacementRequest->update(array_merge($data, [
            'status' => 'pending_it_review',
        ]));

        return redirect()->route('tickets.show', $replacementRequest->ticket)
            ->with('success', 'Revised request submitted. IT will review it again.');
    }

    public function show(ReplacementRequest $replacementRequest)
    {
        $replacementRequest->load(['ticket.asset', 'asset', 'newAsset', 'requestedBy', 'itReviewedBy', 'confirmedBy']);

        return view('replacement-requests.show', compact('replacementRequest'));
    }

    /**
     * IT reviews whether the requested spec is reasonable. This is now the
     * FINAL approval — there is no separate Procurement stage. Once
     * approved, a formal PDF request form can be generated for the actual
     * (offline) purchasing process.
     */
    public function approve(ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($replacementRequest->status === 'pending_it_review', 400);

        $replacementRequest->update([
            'status' => 'approved',
            'it_reviewed_by' => auth()->id(),
            'it_reviewed_at' => now(),
            'it_signer_name' => auth()->user()->name,
        ]);

        $this->ticketService->transition(
            $replacementRequest->ticket,
            'waiting_procurement',
            auth()->user(),
            'Replacement request approved by IT. Waiting for physical purchase.'
        );

        return back()->with('success', 'Replacement approved. You can now preview/download the formal request document.');
    }

    public function requestRevision(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($replacementRequest->status === 'pending_it_review', 400);

        $request->validate(['it_review_notes' => ['required', 'string', 'max:1000']]);

        $replacementRequest->update([
            'status' => 'needs_revision',
            'it_reviewed_by' => auth()->id(),
            'it_reviewed_at' => now(),
            'it_review_notes' => $request->input('it_review_notes'),
        ]);

        return back()->with('success', 'Sent back to the requester for revision.');
    }

    /**
     * IT confirms the physical new laptop has arrived, links it to an
     * already-registered Asset record, auto-assigns it to the requester,
     * and marks the ticket completed.
     */
    public function confirmReceived(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($replacementRequest->status === 'approved', 400);

        $request->validate([
            'new_asset_id' => ['required', 'exists:assets,id'],
        ]);

        $replacementRequest->update([
            'new_asset_id' => $request->input('new_asset_id'),
            'status' => 'purchased',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $asset = Asset::findOrFail($request->input('new_asset_id'));
        $asset->currentAssignment?->update(['returned_at' => now()]);
        $asset->assignments()->create([
            'user_id' => $replacementRequest->ticket->user_id,
            'assigned_by' => auth()->id(),
            'assigned_at' => now(),
            'condition_out' => 'New replacement unit',
            'notes' => 'Auto-assigned via Replacement Request #' . $replacementRequest->id,
        ]);

        $this->ticketService->transition(
            $replacementRequest->ticket,
            'completed',
            auth()->user(),
            'New asset received and assigned. Ticket resolved via replacement.'
        );

        return redirect()->route('tickets.show', $replacementRequest->ticket)
            ->with('success', 'New asset linked and assigned. Ticket marked completed.');
    }

    /**
     * IT can finalize/adjust the request detail (spec wording, quantity,
     * unit price) any time before the item is purchased — the requester
     * usually doesn't know the exact price, so IT fills that in here.
     */
    public function updateDetail(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_if($replacementRequest->status === 'purchased', 400, 'This request has already been purchased and finalized.');

        $data = $request->validate([
            'proposed_spec' => ['required', 'string', 'max:2000'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'estimated_replacement_cost' => ['nullable', 'numeric', 'min:0'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'it_signer_name' => ['nullable', 'string', 'max:255'],
        ]);

        $replacementRequest->update($data);

        return back()->with('success', 'Detail permintaan diperbarui.');
    }

    /**
     * Update IT signer name (customizable)
     */
    public function updateItSigner(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_if($replacementRequest->status === 'purchased', 400, 'This request has already been purchased and finalized.');

        $data = $request->validate([
            'it_signer_name' => ['required', 'string', 'max:255'],
        ]);

        $replacementRequest->update($data);

        return back()->with('success', 'Nama penandatangan IT diperbarui.');
    }

    /**
     * Stream the formal request PDF inline in the browser for preview.
     * Reachable once the request has been approved by IT.
     */
    public function previewPdf(ReplacementRequest $replacementRequest)
    {
        abort_unless(in_array($replacementRequest->status, ['approved', 'purchased']), 400, 'This request has not been approved yet.');

        $pdf = Pdf::loadView('replacement-requests.pdf', ['replacementRequest' => $replacementRequest]);

        return $pdf->stream('Form-Request-' . $replacementRequest->id . '.pdf');
    }

    /**
     * Force-download the same document.
     */
    public function downloadPdf(ReplacementRequest $replacementRequest)
    {
        abort_unless(in_array($replacementRequest->status, ['approved', 'purchased']), 400, 'This request has not been approved yet.');

        $pdf = Pdf::loadView('replacement-requests.pdf', ['replacementRequest' => $replacementRequest]);

        $fileName = str_replace('/', '-', $replacementRequest->documentNumber()) . '.pdf';

        return $pdf->download($fileName);
    }
}
