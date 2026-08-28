<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReplacementRequest extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'approved', 'rejected', 'purchased'];

    protected $fillable = [
        'ticket_id',
        'asset_id',
        'requested_by',
        'reason',
        'book_value_at_request',
        'vendor_quote_cost',
        'estimated_replacement_cost',
        'status',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'book_value_at_request' => 'decimal:2',
            'vendor_quote_cost' => 'decimal:2',
            'estimated_replacement_cost' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            'pending' => 'orange',
            'approved' => 'green',
            'rejected' => 'red',
            'purchased' => 'blue',
            default => 'gray',
        };
    }
}
