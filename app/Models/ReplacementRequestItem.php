<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReplacementRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'replacement_request_id',
        'item_name',
        'quantity',
        'reference_image',
        'reference_link',
        'unit_cost',
        'total_cost',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    /**
     * Calculate total cost from unit cost and quantity
     */
    public function calculateTotalCost(): float
    {
        return ($this->quantity ?: 1) * (float) ($this->unit_cost ?? 0);
    }

    /**
     * Update total cost automatically when unit cost or quantity changes
     */
    public function updateTotalCost(): void
    {
        $this->total_cost = $this->calculateTotalCost();
    }

    /**
     * Get reference image URL
     */
    public function referenceImageUrl(): ?string
    {
        return $this->reference_image ? asset('storage/' . $this->reference_image) : null;
    }

    /**
     * Format currency for display
     */
    public function formattedUnitCost(): string
    {
        return $this->unit_cost ? 'Rp ' . number_format($this->unit_cost, 0, ',', '.') : 'Rp 0';
    }

    /**
     * Format currency for display
     */
    public function formattedTotalCost(): string
    {
        return $this->total_cost ? 'Rp ' . number_format($this->total_cost, 0, ',', '.') : 'Rp 0';
    }

    /**
     * Relationship to parent replacement request
     */
    public function replacementRequest(): BelongsTo
    {
        return $this->belongsTo(ReplacementRequest::class);
    }

    /**
     * Boot method to automatically calculate total cost
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            $item->updateTotalCost();
        });

        static::updating(function ($item) {
            if ($item->isDirty(['unit_cost', 'quantity'])) {
                $item->updateTotalCost();
            }
        });
    }
}