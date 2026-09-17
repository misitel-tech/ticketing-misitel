<?php

namespace App\Services;

use App\Mail\TicketCreatedMail;
use App\Mail\TicketForwardedToProcurementMail;
use App\Mail\TicketItemReturnedMail;
use App\Mail\TicketStatusChangedMail;
use App\Models\Asset;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TicketService
{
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

        $this->notifyItOfNewTicket($ticket);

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

        // Notify the ticket owner about every status change.
        $this->notifyOwnerOfStatusChange($ticket);

        // Additionally notify all Procurement staff when a ticket is forwarded to them.
        if ($newStatus === 'waiting_procurement') {
            $this->notifyProcurementOfNewCase($ticket);
        }

        // Additionally notify all IT staff when an item is returned from vendor.
        if ($newStatus === 'item_returned') {
            $this->notifyItOfItemReturned($ticket);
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
     * Email every IT account about a freshly submitted ticket.
     * Wrapped in try/catch so a mail server hiccup never breaks ticket
     * creation itself — failures are logged instead of thrown.
     */
    protected function notifyItOfNewTicket(Ticket $ticket): void
    {
        try {
            $itUsers = User::where('role', 'it')->where('status_active', true)->get();

            foreach ($itUsers as $itUser) {
                Mail::to($itUser->email)->send(new TicketCreatedMail($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send new-ticket notification email: ' . $e->getMessage());
        }
    }

    /**
     * Email every Procurement account when a ticket is forwarded to them.
     */
    protected function notifyProcurementOfNewCase(Ticket $ticket): void
    {
        try {
            $procurementUsers = User::where('role', 'procurement')->where('status_active', true)->get();

            foreach ($procurementUsers as $procurementUser) {
                Mail::to($procurementUser->email)->send(new TicketForwardedToProcurementMail($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send procurement notification email: ' . $e->getMessage());
        }
    }

    /**
     * Email every IT account when an item is returned from vendor.
     */
    protected function notifyItOfItemReturned(Ticket $ticket): void
    {
        try {
            $itUsers = User::where('role', 'it')->where('status_active', true)->get();

            foreach ($itUsers as $itUser) {
                Mail::to($itUser->email)->send(new TicketItemReturnedMail($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send item-returned notification email: ' . $e->getMessage());
        }
    }

    /**
     * Email the ticket owner whenever their ticket's status changes.
     */
    protected function notifyOwnerOfStatusChange(Ticket $ticket): void
    {
        try {
            if ($ticket->user && $ticket->user->email) {
                Mail::to($ticket->user->email)->send(new TicketStatusChangedMail($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send ticket status-change email: ' . $e->getMessage());
        }
    }
}
