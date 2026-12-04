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
use App\Mail\WorkflowNotificationMail;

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
            
            // $itUsers = $this->getActiveUsersByRole('it');

            foreach ($this->getRecipientsByRole('it') as $email) {
                Mail::to($email)->queue(new TicketCreatedMail($ticket));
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
            
            foreach ($this->getRecipientsByRole('procurement') as $email) {
                Mail::to($email)->queue(new TicketForwardedToProcurementMail($ticket));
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
            
            foreach ($this->getRecipientsByRole('it') as $email) {
                Mail::to($email)->queue(new TicketItemReturnedMail($ticket));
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
     * Kirim notifikasi email serbaguna ke suatu role/divisi (otomatis Hybrid: Grup Zimbra / fallback user aktif).
     *
     * @param array<string, string> $details
     */
    public function notifyRole(
        string $role,
        string $subject,
        string $title,
        string $greeting,
        string $bodyMessage,
        array $details = [],
        ?string $actionText = null,
        ?string $actionUrl = null
    ): void {
        try {
            foreach ($this->getRecipientsByRole($role) as $email) {
                Mail::to($email)->queue(new WorkflowNotificationMail(
                    mailSubject: $subject,
                    title: $title,
                    greeting: $greeting,
                    bodyMessage: $bodyMessage,
                    details: $details,
                    actionText: $actionText,
                    actionUrl: $actionUrl,
                ));
            }
        } catch (\Throwable $e) {
            Log::error("Failed to queue workflow notification email for role [{$role}]", [
                'subject' => $subject,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Hybrid recipient resolver:
     * 1. Pakai email grup Zimbra dari config('mail.groups.{role}') jika diisi.
     * 2. Jika kosong, fallback ke semua user aktif pada role tersebut.
     *
     * @return array<int, string>
     */
    public function getRecipientsByRole(string $role): array
    {
        $groupEmail = trim((string) config("mail.groups.{$role}", ''));

        if ($groupEmail !== '') {
            return array_values(array_filter(array_map('trim', explode(',', $groupEmail))));
        }

        return $this->getActiveUsersByRole($role)
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->all();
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
            foreach (['it', 'procurement', 'ga', 'hr', 'accounting'] as $r) {
                Cache::forget("active_users_role_{$r}");
            }
        }
    }
}
