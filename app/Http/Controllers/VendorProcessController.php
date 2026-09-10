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
            
            $data['ticket_id'] = $ticket->id;
            VendorProcess::create($data);

            $this->ticketService->transition(
                $ticket,
                'sent_to_vendor',
                auth()->user(),
                "Sent to vendor: {$data['vendor_name']}"
            );

            $this->ticketService->transition($ticket, 'waiting_vendor', auth()->user(), 'Awaiting vendor repair.');
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Vendor process created.');
    }

    public function edit(Ticket $ticket)
    {
        abort_unless(auth()->user()->isProcurement(), 403);
        $vendorProcess = $ticket->vendorProcess;

        return view('vendor.edit', compact('ticket', 'vendorProcess'));
    }

    /**
     * Mark item returned from vendor.
     */
    public function update(UpdateVendorProcessRequest $request, Ticket $ticket)
    {
        abort_unless(auth()->user()->isProcurement(), 403);
        $vendorProcess = $ticket->vendorProcess;
        abort_unless($vendorProcess, 404);

        DB::transaction(function () use ($request, $ticket, $vendorProcess) {
            $vendorProcess->update($request->validated());

            $this->ticketService->transition(
                $ticket,
                'item_returned',
                auth()->user(),
                'Item returned from vendor, pending IT final check.'
            );
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Item marked as returned.');
    }
}
