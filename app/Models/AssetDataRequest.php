<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetDataRequest extends Model
{
    protected $fillable = [
        'ticket_id',
        'asset_id',
        'requested_by_id',
        'accounting_id',
        'purchase_date',
        'warranty_date',
        'purchase_price',
        'status',
        'notes',
        'rejection_reason',
        'completed_at',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_date' => 'date',
        'purchase_price' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    /**
     * Relationships
     */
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
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function accounting(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accounting_id');
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Helper methods
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }
}

