<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class TicketNumberGenerator
{
    /**
     * Generate a daily-reset ticket number in the format IT-YYYYMMDD-0001.
     * Wrapped in a transaction with a row lock to avoid duplicate numbers
     * under concurrent requests.
     */
    public static function generate(): string
    {
        $datePart = now()->format('Ymd');
        $prefix = "IT-{$datePart}-";

        return DB::transaction(function () use ($prefix) {
            $lastNumber = Ticket::where('ticket_number', 'like', $prefix . '%')
                ->lockForUpdate()
                ->orderByDesc('ticket_number')
                ->value('ticket_number');

            $nextSequence = 1;

            if ($lastNumber) {
                $lastSequence = (int) substr($lastNumber, -4);
                $nextSequence = $lastSequence + 1;
            }

            return $prefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
        });
    }
}
