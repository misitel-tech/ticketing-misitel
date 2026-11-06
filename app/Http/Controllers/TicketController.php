<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Asset;
use App\Models\Attachment;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function __construct(protected TicketService $ticketService) {}

    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'asset']);

        if (auth()->user()->isUser()) {
            $query->where('user_id', auth()->id());
        }

        $tickets = $query
            ->search($request->query('search'))
            ->status($request->query('status'))
            ->priority($request->query('priority'))
            ->dateRange($request->query('from'), $request->query('to'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('tickets.index', compact('tickets'));
    }

    public function create() 
    {
        $assets = Asset::select(['id', 'code_ga', 'asset_name', 'ram', 'storage', 'category', 'status', 'pic_name'])
        ->where('status', '!=', 'retired')
        ->orderBy('asset_name')
        ->get();

        return view('tickets.create', compact('assets'));
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = $this->ticketService->createTicket($request->validated(), auth()->user());

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets', 'public');

                Attachment::create([
                    'ticket_id' => $ticket->id,
                    'uploaded_by' => auth()->id(),
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Ticket {$ticket->ticket_number} created successfully.");
    }

    public function show(Ticket $ticket)
    {
        $this->authorizeView($ticket);

        $ticket->load(['user', 'asset', 'attachments', 'vendorProcess', 'logs.user']);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $this->authorizeView($ticket);
        $assets = Asset::select(['id', 'code_ga', 'asset_name', 'ram', 'storage', 'category', 'status'])
        ->where('status', '!=', 'retired')
        ->get();

        return view('tickets.edit', compact ('ticket', 'assets'));
    }

    public function update(StoreTicketRequest $request, Ticket $ticket)
    {
        $this->authorizeView($ticket);

        $ticket->update($request->safe()->only(['asset_id', 'title', 'description']));

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets', 'public');

                Attachment::create([
                    'ticket_id' => $ticket->id,
                    'uploaded_by' => auth()->id(),
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket updated.');
    }

    /**
     * Update ticket status - handles the full IT / Procurement workflow.
     */
    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket)
    {
        abort_unless(auth()->user()->isIt() || auth()->user()->isProcurement(), 403);

        $data = $request->validated();
        $newStatus = $data['status'];

        // Check if IT is manually requesting Accounting to fill data
        if ($request->input('send_to_accounting')) {
            $this->ticketService->checkAssetDataCompleteness($ticket, auth()->user());
            
            return redirect()
                ->route('tickets.show', $ticket)
                ->with('success', 'Request sent to Accounting. They will fill in the asset data and email you when ready.');
        }

        // If transitioning to diagnosis (in_progress), check if asset data is complete
        if ($newStatus === 'in_progress' && auth()->user()->isIt()) {
            $isDataComplete = $this->ticketService->checkAssetDataCompleteness($ticket, auth()->user());
            
            if (!$isDataComplete) {
                return redirect()
                    ->route('tickets.show', $ticket)
                    ->with('warning', 'Data aset belum lengkap. Request telah dikirim ke Tim Accounting untuk melengkapi informasi pembelian dan garansi aset. Silakan coba lagi setelah data tersedia.');
            }
        }

        $extra = array_filter([
            'is_warranty' => $data['is_warranty'] ?? null,
            'diagnosis' => $data['diagnosis'] ?? null,
            'priority' => $data['priority'] ?? null,
            'resolution' => $data['resolution'] ?? null,
        ], fn($v) => ! is_null($v));

        // Always update recommended_vendor_id (even if null to clear previous recommendations)
        if (array_key_exists('recommended_vendor_id', $data)) {
            $extra['recommended_vendor_id'] = empty($data['recommended_vendor_id']) ? null : $data['recommended_vendor_id'];
        }

        $this->ticketService->transition($ticket, $data['status'], auth()->user(), $data['notes'] ?? null, $extra);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket status updated.');
    }

    /**
     * User confirms the ticket is done -> closed.
     */
    public function close(Request $request, Ticket $ticket)
    {
        abort_unless(auth()->id() === $ticket->user_id, 403);
        abort_unless($ticket->status === 'completed', 400, 'Ticket must be completed before it can be closed.');

        $this->ticketService->transition($ticket, 'closed', auth()->user(), 'Confirmed done by user.');

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket closed. Thank you for confirming!');
    }

    protected function authorizeView(Ticket $ticket): void
    {
        $user = auth()->user();

        if ($user->isUser() && $ticket->user_id !== $user->id) {
            abort(403);
        }
    }
}
