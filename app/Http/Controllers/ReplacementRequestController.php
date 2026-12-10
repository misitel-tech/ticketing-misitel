<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReplacementRequestRequest;
use App\Models\Asset;
use App\Models\ReplacementRequest;
use App\Models\Ticket;
use App\Models\ReplacementRequestItem;
use App\Services\TicketService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReplacementRequestController extends Controller
{
    public function __construct(protected TicketService $ticketService)
    {
    }

    public function index(Request $request)
    {
        $requests = ReplacementRequest::with(['ticket', 'asset', 'requestedBy', 'items'])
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
        $data['has_multiple_items'] = $request->boolean('has_multiple_items');
        $data['item_type'] = $data['request_type'] === 'barang' ? 'peripheral' : 'laptop';

        // Handle single reference image for laptop
        if ($request->hasFile('reference_image')) {
            $data['reference_image'] = $request->file('reference_image')->store('replacement-requests', 'public');
        }
            $replacementRequest = DB::transaction(function () use ($data, $request, $ticket) {
            $bookValue = $ticket->asset?->bookValue();
            // Create the main replacement request
            $replacementRequest = ReplacementRequest::create(array_merge($data, [
                'ticket_id' => $ticket->id,
                'asset_id' => $ticket->asset_id,
                'requested_by' => $ticket->user_id,
                'book_value_at_request' => $bookValue,
                'vendor_quote_cost' => $ticket->vendorProcess?->repair_cost,
                'status' => 'approved',
                'deduction_status' => ($bookValue && $bookValue > 0) ? 'pending_ga' : null,
                'it_reviewed_by' => auth()->id(),
                'it_reviewed_at' => now(),
                'it_signer_name' => auth()->user()->name,
            ]));

            // Handle multiple items for barang type
            if ($data['request_type'] === 'barang' && !empty($data['items'])) {
                foreach ($data['items'] as $index => $itemData) {
                    $itemRecord = [
                        'replacement_request_id' => $replacementRequest->id,
                        'item_name' => $itemData['name'],
                        'quantity' => $itemData['quantity'],
                        'unit_cost' => !empty($itemData['unit_cost']) ? $itemData['unit_cost'] : null,
                        'reference_link' => $itemData['link'] ?? null,
                    ];

                    // Handle individual item image uploads
                    if ($request->hasFile("items.{$index}.image")) {
                        $itemRecord['reference_image'] = $request->file("items.{$index}.image")
                            ->store('replacement-requests/items', 'public');
                    }

                    ReplacementRequestItem::create($itemRecord);
                }
            }

            $this->ticketService->transition(
                $ticket,
                'waiting_procurement',
                auth()->user(),
                'Replacement request filled & approved by IT. Waiting for physical purchase.'
            );

            return $replacementRequest;
        });

        if ($replacementRequest->deduction_status === 'pending_ga') {
            app(\App\Services\EmailNotificationService::class)->notifyRole(
                role: 'ga',
                subject: 'Review Potong Gaji Replacement - Ticket #' . $ticket->ticket_number,
                title: 'Keputusan Potong Gaji Diperlukan (NBV > 0)',
                greeting: 'Halo Tim GA,',
                bodyMessage: 'Tim IT telah mengajukan Form Replacement untuk aset dengan Nilai Buku (NBV) > 0. Mohon tentukan apakah dikenakan pemotongan gaji atau tidak.',
                details: [
                    'Nomor Ticket' => $ticket->ticket_number,
                    'Aset' => ($ticket->asset?->code_ga ?? '-') . ' - ' . ($ticket->asset?->asset_name ?? '-'),
                    'Nilai Buku (NBV)' => 'Rp ' . number_format((float) $replacementRequest->book_value_at_request, 0, ',', '.'),
                    'Diajukan Oleh (IT)' => auth()->user()->name,
                ],
                actionText: 'Tentukan Keputusan GA',
                actionUrl: route('replacement-requests.show', $replacementRequest),
            );
          } else {
            app(\App\Services\EmailNotificationService::class)->notifyRole(
                role: 'procurement',
                subject: 'Perlu Approval Replacement (FR & BA) - Ticket #' . $ticket->ticket_number,
                title: 'Form Request & BA Kerusakan Siap Di-Approve',
                greeting: 'Halo Tim Procurement,',
                bodyMessage: 'Tim IT telah membuat Form Request & BA Kerusakan untuk penggantian aset berikut. Mohon cek dokumen dan klik Approve untuk memproses pembelian.',
                details: [
                    'Nomor Ticket' => $ticket->ticket_number,
                    'No. Dokumen FR' => $replacementRequest->documentNumber(),
                    'Aset Lama' => ($ticket->asset?->code_ga ?? '-') . ' - ' . ($ticket->asset?->asset_name ?? '-'),
                    'Diajukan Oleh (IT)' => auth()->user()->name,
                ],
                actionText: 'Review & Approve Replacement',
                actionUrl: route('replacement-requests.show', $replacementRequest),
            );
        }
        // akhir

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
        $replacementRequest->load(['ticket.asset', 'asset', 'newAsset', 'requestedBy', 'itReviewedBy', 'confirmedBy', 'gaBy', 'hrBy', 'items']);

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
     * IT confirms the physical new item has been received and handed over to user.
     * Simple confirmation without linking to a specific asset record.
     */
        public function confirmReceived(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($replacementRequest->status === 'approved', 400);
        abort_unless($replacementRequest->isProcurementApproved(), 400, 'Replacement harus di-approve Procurement terlebih dahulu.');

        $replacementRequest->update([
            'status' => 'purchased',
        ]);

        $this->ticketService->transition(
            $replacementRequest->ticket,
            'completed',
            auth()->user(),
            'New item received and handed over to user. Ticket resolved via replacement.'
        );

        return redirect()->route('tickets.show', $replacementRequest->ticket)
            ->with('success', 'Replacement confirmed as received. Ticket marked completed.');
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
            'proposed_spec' => ['nullable', 'string', 'max:2000'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
            'estimated_replacement_cost' => ['nullable', 'numeric', 'min:0'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'it_signer_name' => ['nullable', 'string', 'max:255'],
            'accounting_signer_name' => ['nullable', 'string', 'max:255'],
            'ba_kerusakan_document_number' => ['nullable', 'string', 'max:100'],
            'damage_chronology' => ['nullable', 'string', 'max:2000'],
        ]);

        // Only update non-null values
        $replacementRequest->update(array_filter($data, fn($v) => !is_null($v)));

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
     * Authorize access to documents/PDFs (Requester, IT, and Procurement only).
     */
    protected function authorizeDocumentAccess(ReplacementRequest $replacementRequest): void
    {
        $user = auth()->user();
        abort_unless(
            $user && ($user->isIt() || $user->isProcurement() || $user->id === $replacementRequest->requested_by),
            403,
            'Anda tidak memiliki akses ke dokumen ini.'
        );
    }

    /**
     * Stream the formal request PDF inline in the browser for preview.
     * Reachable once the request has been approved by IT.
     */
    public function previewPdf(ReplacementRequest $replacementRequest)
    {
        $this->authorizeDocumentAccess($replacementRequest);
        abort_unless(in_array($replacementRequest->status, ['approved', 'purchased']), 400, 'This request has not been approved yet.');

        $pdf = Pdf::loadView('replacement-requests.pdf', ['replacementRequest' => $replacementRequest]);

        return $pdf->stream('Form-Request-' . $replacementRequest->id . '.pdf');
    }

    /**
     * Force-download the same document.
     */
    public function downloadPdf(ReplacementRequest $replacementRequest)
    {
        $this->authorizeDocumentAccess($replacementRequest);
        abort_unless(in_array($replacementRequest->status, ['approved', 'purchased']), 400, 'This request has not been approved yet.');

        $pdf = Pdf::loadView('replacement-requests.pdf', ['replacementRequest' => $replacementRequest]);

        $fileName = str_replace('/', '-', $replacementRequest->documentNumber()) . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Stream the Berita Acara Kerusakan PDF inline in the browser for preview.
     */
    public function previewBaKerusakanPdf(ReplacementRequest $replacementRequest)
    {
        $this->authorizeDocumentAccess($replacementRequest);
        abort_unless(in_array($replacementRequest->status, ['approved', 'purchased']), 400, 'This request has not been approved yet.');

        $pdf = Pdf::loadView('replacement-requests.ba-kerusakan-pdf', ['replacementRequest' => $replacementRequest]);

        return $pdf->stream('BA-Kerusakan-' . $replacementRequest->id . '.pdf');
    }

    /**
     * Force-download the Berita Acara Kerusakan document.
     */
    public function downloadBaKerusakanPdf(ReplacementRequest $replacementRequest)
    {
        $this->authorizeDocumentAccess($replacementRequest);
        abort_unless(in_array($replacementRequest->status, ['approved', 'purchased']), 400, 'This request has not been approved yet.');

        $pdf = Pdf::loadView('replacement-requests.ba-kerusakan-pdf', ['replacementRequest' => $replacementRequest]);

        $fileName = str_replace('/', '-', $replacementRequest->baKerusakanDocumentNumber()) . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Update individual replacement request item (for multiple items)
     */
    public function updateItem(Request $request, \App\Models\ReplacementRequestItem $item)
    {
        abort_unless(auth()->user()->isIt(), 403);
        
        $validated = $request->validate([
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
        ]);
        
        $item->update($validated);
        
        return back()->with('success', 'Item harga berhasil diupdate.');
    }

       public function gaDecision(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isGa(), 403);
        abort_unless(in_array($replacementRequest->deduction_status, ['pending_ga', 'user_declined']), 400);

        $isDeduction = $request->input('decision') === 'yes';

        $replacementRequest->update([
            'deduction_status' => $isDeduction ? 'pending_user' : 'no_deduction',
            'ga_by' => auth()->id(),
        ]);

        if ($isDeduction) {
            $replacementRequest->load(['requestedBy', 'ticket', 'asset']);
            if ($replacementRequest->requestedBy?->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($replacementRequest->requestedBy->email)->queue(
                        new \App\Mail\WorkflowNotificationMail(
                            mailSubject: 'Konfirmasi Pemotongan Gaji Penggantian Aset - Ticket #' . $replacementRequest->ticket->ticket_number,
                            title: 'Konfirmasi Persetujuan Pemotongan Gaji',
                            greeting: 'Halo ' . $replacementRequest->requestedBy->name . ',',
                            bodyMessage: 'Tim GA menetapkan bahwa penggantian aset pada ticket berikut dikenakan pemotongan gaji sesuai Nilai Buku (NBV). Silakan buka halaman ticket Anda dan pilih Setuju atau Tidak Setuju.',
                            details: [
                                'Nomor Ticket' => $replacementRequest->ticket->ticket_number,
                                'Aset' => ($replacementRequest->asset?->code_ga ?? '-') . ' - ' . ($replacementRequest->asset?->asset_name ?? '-'),
                                'Nilai Buku (NBV)' => 'Rp ' . number_format((float) $replacementRequest->book_value_at_request, 0, ',', '.'),
                                'Diputuskan Oleh (GA)' => auth()->user()->name,
                            ],
                            actionText: 'Konfirmasi Setuju / Tidak Setuju',
                            actionUrl: route('tickets.show', $replacementRequest->ticket),
                        )
                    );
                } catch (\Throwable $e) {
                    \Log::error('Failed to send user deduction consent email: ' . $e->getMessage());
                }
            }
        } else {
            foreach (['it', 'procurement'] as $role) {
                app(\App\Services\EmailNotificationService::class)->notifyRole(
                    role: $role,
                    subject: 'Keputusan GA: Tidak Potong Gaji - Request #' . $replacementRequest->id,
                    title: 'Replacement Dapat Dilanjutkan ke Procurement',
                    greeting: 'Halo Tim ' . strtoupper($role) . ',',
                    bodyMessage: 'Tim GA memutuskan Tidak Potong Gaji. Proses penggantian (Replacement) kini siap dilanjutkan ke tahap Approval Procurement.',
                    details: [
                        'No. Dokumen' => $replacementRequest->documentNumber(),
                        'Diputuskan Oleh (GA)' => auth()->user()->name,
                    ],
                    actionText: 'Lihat Detail Replacement',
                    actionUrl: route('replacement-requests.show', $replacementRequest),
                );
            }
        }

        return back()->with('success', $isDeduction
            ? 'Dipilih Pemotongan Gaji — email konfirmasi telah dikirim ke User untuk persetujuan.'
            : 'Dipilih Tidak Potong Gaji — proses Replace dilanjutkan ke Approval Procurement.');
    }

    public function hrApprove(ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isHr(), 403);
        abort_unless($replacementRequest->deduction_status === 'pending_hr', 400);

        $replacementRequest->update([
            'deduction_status' => 'hr_approved',
            'hr_by' => auth()->id(),
        ]);

        foreach (['it', 'ga','procurement'] as $role) {
            app(\App\Services\EmailNotificationService::class)->notifyRole(
                role: $role,
                subject: 'IM Pemotongan Gaji Disetujui HR - Request #' . $replacementRequest->id,
                title: 'Approval IM Pemotongan Gaji Selesai',
                greeting: 'Halo Tim ' . strtoupper($role) . ',',
                bodyMessage: 'Tim HR telah menyetujui IM Pemotongan Gaji. Proses Replacement kini dapat dilanjutkan.',
                details: [
                    'No. Dokumen' => $replacementRequest->documentNumber(),
                    'Disetujui Oleh (HR)' => auth()->user()->name,
                ],
                actionText: 'Lihat Detail Replacement',
                actionUrl: route('replacement-requests.show', $replacementRequest),
            );
        }
    
           return back()->with('success', 'Approval IM Pemotongan Gaji berhasil disetujui oleh HR.');
    }

    public function procurementApprove(ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isProcurement(), 403);
        abort_unless($replacementRequest->status === 'approved', 400);
        abort_if($replacementRequest->isWaitingGaOrHr(), 400, 'Menunggu proses GA/HR selesai terlebih dahulu.');
        abort_if($replacementRequest->isProcurementApproved(), 400, 'Replacement sudah di-approve oleh Procurement.');

        $replacementRequest->update([
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        app(\App\Services\EmailNotificationService::class)->notifyRole(
            role: 'it',
            subject: 'Replacement Disetujui Procurement - ' . $replacementRequest->documentNumber(),
            title: 'Pengajuan Replacement Disetujui Procurement',
            greeting: 'Halo Tim IT,',
            bodyMessage: 'Tim Procurement telah menyetujui Form Request & BA Kerusakan. Setelah barang pengganti diterima, silakan klik tombol "Barang Telah Diterima".',
            details: [
                'No. Dokumen FR' => $replacementRequest->documentNumber(),
                'Disetujui Oleh (Procurement)' => auth()->user()->name,
            ],
            actionText: 'Buka Detail Replacement',
            actionUrl: route('replacement-requests.show', $replacementRequest),
        );
        return back()->with('success', 'Replacement berhasil di-approve. Tim IT telah diberitahu.');
    }

    public function procurementReject(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isProcurement(), 403);
        abort_unless($replacementRequest->status === 'approved' && !$replacementRequest->isProcurementApproved(), 400);

        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $replacementRequest->update([
            'status' => 'needs_revision',
            'notes' => $validated['notes'],
        ]);

        app(\App\Services\EmailNotificationService::class)->notifyRole(
            role: 'it',
            subject: 'Replacement Ditolak / Perlu Revisi Procurement - ' . $replacementRequest->documentNumber(),
            title: 'Pengajuan Replacement Dikembalikan oleh Procurement',
            greeting: 'Halo Tim IT,',
            bodyMessage: 'Tim Procurement mengembalikan pengajuan Replacement berikut untuk direvisi. Silakan edit detail/harga lalu kirim ulang ke Procurement.',
            details: [
                'No. Dokumen FR' => $replacementRequest->documentNumber(),
                'Catatan Penolakan' => $validated['notes'],
                'Dikembalikan Oleh (Procurement)' => auth()->user()->name,
            ],
            actionText: 'Buka & Revisi Replacement',
            actionUrl: route('replacement-requests.show', $replacementRequest),
        );

        return back()->with('success', 'Pengajuan dikembalikan ke IT untuk revisi.');
    }

    public function resubmit(ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($replacementRequest->status === 'needs_revision', 400);

        $replacementRequest->update([
            'status' => 'approved',
        ]);

        app(\App\Services\EmailNotificationService::class)->notifyRole(
            role: 'procurement',
            subject: 'Revisi Replacement Dikirim Ulang oleh IT - ' . $replacementRequest->documentNumber(),
            title: 'Form Replacement Telah Direvisi IT',
            greeting: 'Halo Tim Procurement,',
            bodyMessage: 'Tim IT telah menyelesaikan revisi pada Form Request & BA Kerusakan. Mohon review kembali dan lakukan Approval.',
            details: [
                'No. Dokumen FR' => $replacementRequest->documentNumber(),
                'Dikirim Ulang Oleh (IT)' => auth()->user()->name,
            ],
            actionText: 'Review & Approve Replacement',
            actionUrl: route('replacement-requests.show', $replacementRequest),
        );

           return back()->with('success', 'Form Replacement berhasil dikirim ulang ke Procurement untuk approval.');
    }

    public function userDeductionDecision(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->id() === $replacementRequest->requested_by, 403);
        abort_unless($replacementRequest->deduction_status === 'pending_user', 400);

        $isAgreed = $request->input('decision') === 'yes';

        if ($isAgreed) {
            $replacementRequest->update([
                'deduction_status' => 'pending_hr',
            ]);

            app(\App\Services\EmailNotificationService::class)->notifyRole(
                role: 'hr',
                subject: 'Approval IM Pemotongan Gaji (User Setuju) - Request #' . $replacementRequest->id,
                title: 'Permohonan Approval IM Pemotongan Gaji',
                greeting: 'Halo Tim HR,',
                bodyMessage: 'User telah MENYETUJUI pemotongan gaji yang ditetapkan GA untuk penggantian aset berikut. Mohon lakukan Approval IM Pemotongan Gaji.',
                details: [
                    'No. Dokumen' => $replacementRequest->documentNumber(),
                    'Nama Karyawan (User)' => auth()->user()->name,
                    'Nilai Buku (NBV)' => 'Rp ' . number_format((float) $replacementRequest->book_value_at_request, 0, ',', '.'),
                ],
                actionText: 'Buka & Approve IM',
                actionUrl: route('replacement-requests.show', $replacementRequest),
            );

            return back()->with('success', 'Anda menyetujui pemotongan gaji. Pengajuan diteruskan ke HR untuk Approval IM.');
        }

        $validated = $request->validate([
            'user_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $reason = $validated['user_notes'] ?: 'User tidak menyetujui pemotongan gaji.';

        $replacementRequest->update([
            'deduction_status' => 'user_declined',
            'notes' => $reason,
        ]);

        foreach (['it', 'ga'] as $role) {
            app(\App\Services\EmailNotificationService::class)->notifyRole(
                role: $role,
                subject: 'User Menolak Pemotongan Gaji - Request #' . $replacementRequest->id,
                title: 'User Tidak Menyetujui Pemotongan Gaji',
                greeting: 'Halo Tim ' . strtoupper($role) . ',',
                bodyMessage: 'User menolak opsi pemotongan gaji pada pengajuan Replacement berikut. Proses ditahan dan menunggu tindak lanjut dari IT / GA.',
                details: [
                    'No. Dokumen' => $replacementRequest->documentNumber(),
                    'Nama Karyawan (User)' => auth()->user()->name,
                    'Nilai Buku (NBV)' => 'Rp ' . number_format((float) $replacementRequest->book_value_at_request, 0, ',', '.'),
                    'Alasan User' => $reason,
                ],
                actionText: 'Tindak Lanjuti Pengajuan',
                actionUrl: route('replacement-requests.show', $replacementRequest),
            );
        }

        return back()->with('warning', 'Anda memilih tidak setuju pemotongan gaji. Tim IT & GA telah diberitahu untuk tindak lanjut.');
    }

    public function resolveDeclined(Request $request, ReplacementRequest $replacementRequest)
    {
        abort_unless(auth()->user()->isIt(), 403);
        abort_unless($replacementRequest->deduction_status === 'user_declined', 400);

        $action = $request->input('action'); // 'repair' atau 'close'

        $replacementRequest->update([
            'status' => 'rejected',
        ]);

        if ($action === 'close') {
            $this->ticketService->transition(
                $replacementRequest->ticket,
                'closed',
                auth()->user(),
                'Replacement dibatalkan oleh IT karena user menolak pemotongan gaji. Tiket ditutup.'
            );

            return redirect()->route('tickets.show', $replacementRequest->ticket)
                ->with('success', 'Pengajuan Replacement dibatalkan dan tiket resmi ditutup.');
        }

        $this->ticketService->transition(
            $replacementRequest->ticket,
            'in_progress',
            auth()->user(),
            'Replacement dibatalkan karena user menolak pemotongan gaji. Tiket dikembalikan ke proses diagnosa/perbaikan IT.'
        );

        return redirect()->route('tickets.show', $replacementRequest->ticket)
            ->with('success', 'Pengajuan Replacement dibatalkan. Tiket dikembalikan ke tahap diagnosa/perbaikan IT.');
    }
}