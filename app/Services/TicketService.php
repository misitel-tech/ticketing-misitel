<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetDataRequest;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use App\Mail\AssetDataRequestMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class TicketService
{
    public function __construct(
        protected EmailNotificationService $emailService
    ) {}

    /**
     * Create a pending asset when user reports an asset not in the system
     */
    protected function createPendingAsset(array $assetData, User $creator): Asset
    {
        return Asset::create([
            'code_ga' => $assetData['manual_code_ga'],
            'asset_name' => $assetData['manual_asset_name'],
            'ram' => $assetData['manual_ram'] ?? null,
            'storage' => $assetData['manual_storage'] ?? null,
            'serial_number' => $assetData['manual_serial_number'] ?? null,
            'location' => $creator->branch_id ?? null,
            'status' => 'pending_verification',
            'pic_name' => $creator->name,
            'notes' => $assetData['manual_notes'] ?? 'Asset created from ticket. Requires IT verification.',
        ]);
    }

    /**
     * Generate unique pending code for asset
     */
    protected function generateUniquePendingCode(): string
    {
        do {
            $code = 'PENDING-' . time() . '-' . rand(1000, 9999);
        } while (Asset::where('code_ga', $code)->exists());
        
        return $code;
    }

    public function createTicket(array $data, User $creator): Ticket
    {
        $ticket = DB::transaction(function () use ($data, $creator) {
            $assetId = $data['asset_id'] ?? null;
            
            // If user provided manual asset data, create pending asset
            if (empty($assetId) && !empty($data['manual_asset_name'])) {
                $asset = $this->createPendingAsset($data, $creator);
                $assetId = $asset->id;
            }

            $ticket = Ticket::create([
                'ticket_number' => TicketNumberGenerator::generate(),
                'user_id' => $creator->id,
                'asset_id' => $assetId,
                'title' => $data['title'],
                'description' => $data['description'],
                'priority' => $data['priority'] ?? 'medium',
                'status' => 'open',
            ]);

            $this->log($ticket, $creator, 'Ticket created', null, 'open');

            return $ticket;
        });

        // Queue email notification (non-blocking, instant return)
        $this->emailService->notifyItOfNewTicket($ticket);

        return $ticket;
    }

    /**
     * Transition a ticket to a new status, recording a ticket_logs entry.
     */
    public function transition(Ticket $ticket, string $newStatus, User $actor, ?string $notes = null, array $extra = []): Ticket
    {
        $ticket = DB::transaction(function () use ($ticket, $newStatus, $actor, $notes, $extra) {
            $oldStatus = $ticket->status;

            $ticket->fill(array_merge($extra, ['status' => $newStatus]));

            if ($newStatus === 'closed') {
                $ticket->closed_at = now();
            }

            $ticket->save();

            $this->log($ticket, $actor, $this->actionLabel($oldStatus, $newStatus), $oldStatus, $newStatus, $notes);

            // Handle automated asset status changes
            $this->handleAssetStatusAutomation($ticket, $oldStatus, $newStatus);

            return $ticket->fresh();
        });

        // Queue email notifications (non-blocking)
        $this->emailService->notifyOwnerOfStatusChange($ticket);

        if ($newStatus === 'waiting_procurement') {
            $this->emailService->notifyProcurementOfNewCase($ticket);
        }

        if ($newStatus === 'sent_to_vendor') {
            $ticket->load('vendorProcess');
            $this->emailService->notifyRole(
                role: 'it',
                subject: 'Vendor Dipilih Procurement - ' . $ticket->ticket_number,
                title: 'Vendor Telah Ditentukan — Menunggu Review IT',
                greeting: 'Halo Tim IT,',
                bodyMessage: 'Tim Procurement telah memilih vendor untuk perbaikan ticket berikut. Silakan lakukan konsultasi lalu pilih Approve atau Cancel Vendor.',
                details: [
                    'Nomor Ticket' => $ticket->ticket_number,
                    'Judul' => $ticket->title,
                    'Nama Vendor' => $ticket->vendorProcess?->vendor_name ?? '-',
                    'Alamat Vendor' => $ticket->vendorProcess?->vendor_address ?? '-',
                    'Dipilih Oleh (Procurement)' => $actor->name,
                ],
                actionText: 'Review & Approve Vendor',
                actionUrl: route('tickets.show', $ticket),
            );
        }

        if ($newStatus === 'item_returned') {
            $this->emailService->notifyItOfItemReturned($ticket);
        }

        if ($newStatus === 'closed') {
            $this->emailService->notifyRole(
                role: 'it',
                subject: 'Ticket Ditutup (Confirmed Done) - ' . $ticket->ticket_number,
                title: 'Ticket Telah Dikonfirmasi Selesai oleh User',
                greeting: 'Halo Tim IT,',
                bodyMessage: 'User telah mengonfirmasi bahwa penanganan ticket berikut sudah selesai dan status ticket kini resmi Closed.',
                details: [
                    'Nomor Ticket' => $ticket->ticket_number,
                    'Judul' => $ticket->title,
                    'Dikonfirmasi Oleh' => $actor->name,
                    'Waktu Selesai' => now()->format('d M Y, H:i'),
                ],
                actionText: 'Lihat Detail Ticket',
                actionUrl: route('tickets.show', $ticket),
            );
        }

        return $ticket;
    }

    /**
     * Handle automated asset status changes based on ticket status transitions
     */
    protected function handleAssetStatusAutomation(Ticket $ticket, ?string $oldStatus, string $newStatus): void
    {
        if (!$ticket->asset_id) {
            return; // No asset associated with this ticket
        }

        $asset = $ticket->asset;
        if (!$asset) {
            return;
        }

        $repairStatuses = ['internal_repair', 'waiting_procurement', 'sent_to_vendor', 'waiting_vendor'];

        // Ticket transitions to repair status -> set asset to in_repair (unless retired)
        if (in_array($newStatus, $repairStatuses) && !in_array($oldStatus, $repairStatuses)) {
            if ($asset->status !== 'retired') {
                $asset->update(['status' => 'in_repair']);
            }
        }

        // Ticket completed -> potentially set asset back to active
        if ($newStatus === 'completed' && $oldStatus !== 'completed') {
            $this->handleTicketCompletedAssetStatus($ticket, $asset);
        }
    }

    /**
     * Handle asset status when ticket is completed
     */
    protected function handleTicketCompletedAssetStatus(Ticket $ticket, Asset $asset): void
    {
        // Only change in_repair assets back to active
        if ($asset->status !== 'in_repair') {
            return;
        }

        // Check if there are other tickets for this asset that are still in repair statuses
        $repairStatuses = ['internal_repair', 'waiting_procurement', 'sent_to_vendor', 'waiting_vendor'];
        
        $hasOtherRepairTickets = Ticket::where('asset_id', $asset->id)
            ->where('id', '!=', $ticket->id) // Exclude current ticket
            ->whereIn('status', $repairStatuses)
            ->exists();

        // Only set to active if no other repair tickets exist
        if (!$hasOtherRepairTickets) {
            $asset->update(['status' => 'active']);
        }
    }

    protected function log(Ticket $ticket, ?User $actor, string $action, ?string $oldStatus, ?string $newStatus, ?string $notes = null): TicketLog
    {
        return TicketLog::create([
            'ticket_id' => $ticket->id,
            'user_id' => $actor?->id,
            'action' => $action,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $notes,
        ]);
    }

    protected function actionLabel(?string $old, string $new): string
    {
        return match ($new) {
            'in_progress' => 'Assigned to IT / diagnosis started',
            'internal_repair' => 'Internal repair started',
            'waiting_procurement' => 'Forwarded to Procurement',
            'sent_to_vendor' => 'Item sent to vendor',
            'waiting_vendor' => 'Waiting for vendor',
            'item_returned' => 'Item returned from vendor',
            'completed' => 'Ticket marked as completed',
            'closed' => 'Ticket closed by user',
            default => "Status changed from {$old} to {$new}",
        };
    }

    /**
     * Check if asset has required data for diagnosis (purchase_date, warranty_date)
     * If missing, create an AssetDataRequest and send email to Accounting
     */
    public function checkAssetDataCompleteness(Ticket $ticket, User $actor): bool
    {
        if (!$ticket->asset) {
            return true; // No asset, no check needed
        }

        $asset = $ticket->asset;
        $missingData = [];

        if (!$asset->purchase_date) {
            $missingData[] = 'purchase_date';
        }

        if (!$asset->warranty_end_date) {
            $missingData[] = 'warranty_date';
        }

        // If data is complete, return true
        if (empty($missingData)) {
            return true;
        }

        // Check if request already exists and is pending
        $existingRequest = AssetDataRequest::where('ticket_id', $ticket->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return false; // Request already exists
        }

        // Create new AssetDataRequest
        $request = AssetDataRequest::create([
            'ticket_id' => $ticket->id,
            'asset_id' => $asset->id,
            'requested_by_id' => $actor->id,
            'status' => 'pending',
            'notes' => 'Missing data: ' . implode(', ', $missingData),
        ]);

        // Send email to Accounting (Zimbra group email, or fallback to active accounting users)
        foreach ($this->emailService->getRecipientsByRole('accounting') as $email) {
            Mail::to($email)->queue(new AssetDataRequestMail($request));
        }

        return false; // Data is incomplete
    }
}
