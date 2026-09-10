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
        'expected_return_date',
        'actual_return_date',
        'repair_cost',
        'vendor_notes',
    ];

    protected function casts(): array
    {
        return [
            'sent_date' => 'date',
            'expected_return_date' => 'date',
            'actual_return_date' => 'date',
            'repair_cost' => 'decimal:2',
        ];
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
