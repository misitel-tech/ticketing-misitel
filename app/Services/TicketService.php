<?php

namespace App\Services;

use App\Mail\TicketCreatedMail;
use App\Mail\TicketForwardedToProcurementMail;
use App\Mail\TicketStatusChangedMail;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TicketService
{
    public function createTicket(array $data, User $creator): Ticket
    {
        $ticket = DB::transaction(function () use ($data, $creator) {
            $ticket = Ticket::create([
                'ticket_number' => TicketNumberGenerator::generate(),
                'user_id' => $creator->id,
                'asset_id' => $data['asset_id'] ?? null,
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

            return $ticket->fresh();
        });

        // Notify the ticket owner about every status change.
        $this->notifyOwnerOfStatusChange($ticket);

        // Additionally notify all Procurement staff when a ticket is forwarded to them.
        if ($newStatus === 'waiting_procurement') {
            $this->notifyProcurementOfNewCase($ticket);
        }

        return $ticket;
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
