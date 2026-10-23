<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetBast extends Model
{
    use HasFactory;

    public const STATUSES = [
        'draft' => 'Draft',
        'pending_it_sign' => 'Menunggu Tanda Tangan IT',
        'pending_recipient_sign' => 'Menunggu Tanda Tangan Penerima',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'asset_code_request_id',
        'asset_id',
        'code_ga',
        'asset_merk',
        'asset_type',
        'asset_ram',
        'asset_storage',
        'asset_color',
        'asset_purpose',
        'asset_coding',
        'document_number',
        'recipient_id',
        'issued_by_id',
        'signed_by_it_at',
        'signed_by_it_name',
        'signed_by_it_signature',
        'signed_by_recipient_at',
        'signed_by_recipient_name',
        'signed_by_recipient_signature',
        'document_path',
        'scanned_document_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'signed_by_it_at' => 'datetime',
            'signed_by_recipient_at' => 'datetime',
        ];
    }

    /**
     * Asset code request yang terkait
     */
    public function assetCodeRequest(): BelongsTo
    {
        return $this->belongsTo(AssetCodeRequest::class, 'asset_code_request_id');
    }

    /**
     * Asset yang sudah dibuat (setelah signing selesai)
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    /**
     * Penerima asset
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * IT staff yang issue BAST
     */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_id');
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
            'draft' => 'gray',
            'pending_it_sign' => 'orange',
            'pending_recipient_sign' => 'blue',
            'completed' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }

    /**
     * Check if IT can sign
     */
    public function canSignByIt(): bool
    {
        return $this->status === 'pending_it_sign' && is_null($this->signed_by_it_at);
    }

    /**
     * Check if recipient can sign
     */
    public function canSignByRecipient(): bool
    {
        return $this->status === 'pending_recipient_sign' && is_null($this->signed_by_recipient_at);
    }

    /**
     * Check if BAST is fully signed
     */
    public function isFullySigned(): bool
    {
        return !is_null($this->signed_by_it_at) && !is_null($this->signed_by_recipient_at);
    }
}
