<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AssetCodeRequest extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Menunggu Code',
        'generated' => 'Code Generated - Menunggu BAST',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'asset_name',
        'category',
        'serial_number',
        'recipient_id',
        'requested_by_id',
        'status',
        'code_ga',
        'notes',
        'approved_by_id',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }

    /**
     * User yang akan menerima asset
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * IT staff yang membuat request
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    /**
     * GA staff yang approve
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    /**
     * BAST document terkait
     */
    public function bast(): HasOne
    {
        return $this->hasOne(AssetBast::class, 'asset_code_request_id');
    }

    /**
     * Get status label
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get status badge color
     */
    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            'pending' => 'orange',
            'approved' => 'blue',
            'generated' => 'purple',
            'completed' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }

    /**
     * Check if request can be approved
     */
    public function canApprove(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if code can be generated (simplified - direct from pending)
     */
    public function canGenerateCode(): bool
    {
        return $this->status === 'pending' && is_null($this->code_ga);
    }

    /**
     * Check if BAST can be created
     */
    public function canCreateBast(): bool
    {
        return $this->status === 'generated' && !is_null($this->code_ga);
    }
}
