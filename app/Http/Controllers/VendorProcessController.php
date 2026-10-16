<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorProcessRequest;
use App\Http\Requests\UpdateVendorProcessRequest;
use App\Models\Ticket;
use App\Models\VendorProcess;
use App\Services\TicketService;
use Illuminate\Support\Facades\DB;

class VendorProcessController extends Controller
{
    public function __construct(protected TicketService $ticketService)
    {
    }

    /**
     * Create a vendor process record and move ticket -> sent_to_vendor.
     */
    public function store(StoreVendorProcessRequest $request, Ticket $ticket)
    {
        abort_unless(auth()->user()->isProcurement(), 403);
        abort_unless($ticket->status === 'waiting_procurement', 400, 'Ticket is not waiting for procurement.');

        DB::transaction(function () use ($request, $ticket) {
            $data = $request->validated();
            
            // If vendor_id is selected, auto-fill vendor_name and vendor_address
            if (!empty($data['vendor_id'])) {
                $vendor = \App\Models\Vendor::find($data['vendor_id']);
                if ($vendor) {
                    $data['vendor_name'] = $vendor->name;
                    $data['vendor_address'] = $vendor->address;
                }
            }
            
            // Auto-set sent_date to today
            $data['sent_date'] = now()->toDateString();
            $data['ticket_id'] = $ticket->id;
            VendorProcess::create($data);

            // Only move to sent_to_vendor, not waiting_vendor
            $this->ticketService->transition(
                $ticket,
                'sent_to_vendor',
                auth()->user(),
                "Sent to vendor: {$data['vendor_name']} for IT consultation"
            );
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Vendor assigned for IT consultation.');
    }

    public function edit(Ticket $ticket)
    {
        abort_unless(auth()->user()->isProcurement(), 403);
        $vendorProcess = $ticket->vendorProcess;

        return view('vendor.edit', compact('ticket', 'vendorProcess'));
    }

    /**
     * IT mark item returned from vendor
     */
    public function markReturned(Ticket $ticket)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($ticket->status === 'waiting_vendor', 400, 'Ticket is not waiting for vendor.');

        $validated = request()->validate([
            'actual_return_date' => ['required', 'date'],
            'return_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($ticket, $validated) {
            $ticket->vendorProcess->update($validated);

            $this->ticketService->transition(
                $ticket,
                'item_returned',
                auth()->user(),
                'Item returned from vendor on ' . $validated['actual_return_date']
            );
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Item marked as returned and ready for final check.');
    }

    /**
     * IT approve vendor and proceed to repair (NEW)
     */
    public function approve(Ticket $ticket)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($ticket->status === 'sent_to_vendor', 400, 'Ticket is not sent to vendor.');
        
        $vendorProcess = $ticket->vendorProcess;
        abort_unless($vendorProcess, 404);

        return view('vendor.approve', compact('ticket', 'vendorProcess'));
    }

    /**
     * IT confirm vendor approval with repair cost
     */
    public function confirmApproval(Ticket $ticket)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($ticket->status === 'sent_to_vendor', 400, 'Ticket is not sent to vendor.');

        $validated = request()->validate([
            'repair_cost' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'integer', 'min:1'],
            'expected_return_date' => ['nullable', 'date', 'after_or_equal:today'],
            'vendor_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($ticket, $validated) {
            $ticket->vendorProcess->update($validated);

            $this->ticketService->transition(
                $ticket,
                'waiting_vendor',
                auth()->user(),
                "Approved vendor repair. Cost: Rp " . number_format($validated['repair_cost'], 0, ',', '.')
            );
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Vendor approved and repair process started.');
    }

    /**
     * IT cancel vendor and back to procurement
     */
    public function cancelVendor(Ticket $ticket)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($ticket->status === 'sent_to_vendor', 400, 'Ticket is not sent to vendor.');

        $validated = request()->validate([
            'cancel_reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($ticket, $validated) {
            // Keep vendor process record for history but mark as cancelled
            $ticket->vendorProcess->update([
                'vendor_notes' => 'CANCELLED: ' . $validated['cancel_reason']
            ]);

            $this->ticketService->transition(
                $ticket,
                'waiting_procurement',
                auth()->user(),
                'Vendor cancelled: ' . $validated['cancel_reason']
            );
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Vendor cancelled. Ticket returned to Procurement for new vendor selection.');
    }
}
