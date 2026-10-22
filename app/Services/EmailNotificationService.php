<?php

namespace App\Services;

use App\Mail\TicketCreatedMail;
use App\Mail\TicketForwardedToProcurementMail;
use App\Mail\TicketItemReturnedMail;
use App\Mail\TicketStatusChangedMail;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailNotificationService
{
    /**
     * Cache duration for role-based user queries (5 minutes)
     */
    private const CACHE_DURATION = 300;

    /**
     * Notify all active IT staff about a new ticket
     */
    public function notifyItOfNewTicket(Ticket $ticket): void
    {
        try {
            // Eager load user relation to avoid N+1 in email template
            $ticket->load('user');
            
            $itUsers = $this->getActiveUsersByRole('it');

            foreach ($itUsers as $itUser) {
                Mail::to($itUser->email)->queue(new TicketCreatedMail($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to queue new-ticket notification email', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Notify all active Procurement staff when a ticket is forwarded to them
     */
    public function notifyProcurementOfNewCase(Ticket $ticket): void
    {
        try {
            $ticket->load('user');
            
            $procurementUsers = $this->getActiveUsersByRole('procurement');

            foreach ($procurementUsers as $procurementUser) {
                Mail::to($procurementUser->email)->queue(new TicketForwardedToProcurementMail($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to queue procurement notification email', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Notify all active IT staff when an item is returned from vendor
     */
    public function notifyItOfItemReturned(Ticket $ticket): void
    {
        try {
            $ticket->load('user');
            
            $itUsers = $this->getActiveUsersByRole('it');

            foreach ($itUsers as $itUser) {
                Mail::to($itUser->email)->queue(new TicketItemReturnedMail($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to queue item-returned notification email', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Notify the ticket owner whenever their ticket's status changes
     */
    public function notifyOwnerOfStatusChange(Ticket $ticket): void
    {
        try {
            if (!$ticket->user || !$ticket->user->email) {
                return;
            }

            Mail::to($ticket->user->email)->queue(new TicketStatusChangedMail($ticket));
        } catch (\Throwable $e) {
            Log::error('Failed to queue ticket status-change email', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get active users by role with caching to reduce DB queries
     * Cache invalidation handled by user model events or time-based expiry
     */
    private function getActiveUsersByRole(string $role): \Illuminate\Support\Collection
    {
        $cacheKey = "active_users_role_{$role}";

        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($role) {
            return User::where('role', $role)
                ->where('status_active', true)
                ->select(['id', 'email', 'name']) // Only select needed columns
                ->get();
        });
    }

    /**
     * Clear cached user lists (call this when users are updated)
     */
    public function clearUserCache(?string $role = null): void
    {
        if ($role) {
            Cache::forget("active_users_role_{$role}");
        } else {
            // Clear all role caches
            Cache::forget('active_users_role_it');
            Cache::forget('active_users_role_procurement');
        }
    }
}
