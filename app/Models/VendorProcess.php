<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorProcess extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'vendor_id',
        'vendor_name',
        'vendor_address',
        'sent_date',
        'estimated_days',
        'actual_return_date',
        'repair_cost',
        'vendor_notes',
    ];

    protected function casts(): array
    {
        return [
            'sent_date' => 'date',
            'actual_return_date' => 'date',
            'repair_cost' => 'decimal:2',
        ];
    }

    // Computed accessor for expected return date
    public function getExpectedReturnDateAttribute()
    {
        if (!$this->sent_date || !$this->estimated_days) {
            return null;
        }

        return $this->sent_date->addDays($this->estimated_days);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
