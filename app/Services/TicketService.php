<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function createTicket(array $data, User $creator): Ticket
    {
        return DB::transaction(function () use ($data, $creator) {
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
    }

    /**
     * Transition a ticket to a new status, recording a ticket_logs entry.
     */
    public function transition(Ticket $ticket, string $newStatus, User $actor, ?string $notes = null, array $extra = []): Ticket
    {
        return DB::transaction(function () use ($ticket, $newStatus, $actor, $notes, $extra) {
            $oldStatus = $ticket->status;

            $ticket->fill(array_merge($extra, ['status' => $newStatus]));

            if ($newStatus === 'closed') {
                $ticket->closed_at = now();
            }

            $ticket->save();

            $this->log($ticket, $actor, $this->actionLabel($oldStatus, $newStatus), $oldStatus, $newStatus, $notes);

            return $ticket->fresh();
        });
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
}
