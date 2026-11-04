<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_ga',
        'asset_name',
        'category',
        'brand',
        'model',
        'asset_merk',
        'asset_type',
        'ram',
        'storage',
        'asset_color',
        'serial_number',
        'location',
        'pic_name',
        'purchase_date',
        'purchase_price',
        'useful_life_years',
        'warranty_end_date',
        'status',
        'notes',
        'disposed_at',
        'disposal_reason',
        'disposed_by',
        // Disposal approval workflow
        'disposal_status',
        'disposal_reason_detail',
        'disposal_document_path',
        'disposal_rejection_reason',
        'disposal_requested_by',
        'disposal_requested_at',
        'disposal_approved_by',
        'disposal_approved_at',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_end_date' => 'date',
            'purchase_price' => 'decimal:2',
            'disposed_at' => 'datetime',
            'disposal_requested_at' => 'datetime',
            'disposal_approved_at' => 'datetime',
        ];
    }

    public function disposedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disposed_by');
    }

    /**
     * User who requested disposal (IT staff)
     */
    public function disposalRequestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disposal_requested_by');
    }

    /**
     * User who approved/rejected disposal (GA staff)
     */
    public function disposalApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disposal_approved_by');
    }

    public function isDisposed(): bool
    {
        return $this->status === 'retired';
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class)->latest('assigned_at');
    }

    public function assetDataRequests(): HasMany
    {
        return $this->hasMany(AssetDataRequest::class);
    }

    /**
     * The single assignment record that hasn't been returned yet, if any.
     */
    public function currentAssignment(): HasOne
    {
        return $this->hasOne(AssetAssignment::class)
            ->whereNull('returned_at')
            ->latestOfMany('assigned_at');
    }

    /**
     * Convenience accessor: who currently holds this asset, or null if
     * it's unassigned (e.g. sitting in IT storage).
     */
    public function currentHolder(): ?User
    {
        return $this->currentAssignment?->user;
    }

    public function isUnderWarranty(): bool
    {
        return $this->warranty_end_date && $this->warranty_end_date->isFuture();
    }

    /**
     * Straight-line book value: purchase price minus (annual depreciation x
     * years elapsed since purchase), floored at 0. Returns null if the
     * asset has no purchase price recorded (can't compute without it).
     *
     * This is what MBV comparisons (vendor repair cost vs. book value) use
     * to flag "repair cost exceeds what the asset is even worth anymore".
     */
    public function bookValue(): ?float
    {
        if (! $this->purchase_price || ! $this->purchase_date || ! $this->useful_life_years) {
            return null;
        }

        $yearsElapsed = min(
            $this->purchase_date->diffInDays(now()) / 365,
            $this->useful_life_years
        );

        $annualDepreciation = (float) $this->purchase_price / $this->useful_life_years;
        $depreciated = $annualDepreciation * $yearsElapsed;

        return max((float) $this->purchase_price - $depreciated, 0);
    }
}
