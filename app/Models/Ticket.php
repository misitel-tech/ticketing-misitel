<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ticket extends Model
{
    use HasFactory;

    public const STATUSES = [
        'open',
        'in_progress',
        'internal_repair',
        'waiting_replacement_form',
        'waiting_procurement',
        'sent_to_vendor',
        'waiting_vendor',
        'item_returned',
        'completed',
        'closed',
    ];

    public const PRIORITIES = ['low', 'medium', 'high', 'urgent'];

    protected $fillable = [
        'ticket_number',
        'user_id',
        'asset_id',
        'title',
        'description',
        'priority',
        'status',
        'is_warranty',
        'diagnosis',
        'recommended_vendor_id',
        'resolution',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_warranty' => 'boolean',
            'closed_at' => 'datetime',
        ];
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function recommendedVendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'recommended_vendor_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(TicketLog::class)->latest();
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function vendorProcess(): HasOne
    {
        return $this->hasOne(VendorProcess::class);
    }

    public function replacementRequest(): HasOne
    {
        return $this->hasOne(ReplacementRequest::class)
            ->where('status', '!=', 'rejected')
            ->latest('id');
    }

    public function assetDataRequest(): HasOne
    {
        return $this->hasOne(AssetDataRequest::class);
    }

    // Scopes
    public function scopeStatus($query, ?string $status)
    {
        return $query->when($status, fn($q) => $q->where('status', $status));
    }

    public function scopePriority($query, ?string $priority)
    {
        return $query->when($priority, fn($q) => $q->where('priority', $priority));
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($sub) use ($term) {
                $sub->where('ticket_number', 'like', "%{$term}%")
                    ->orWhere('title', 'like', "%{$term}%");
            });
        });
    }

    public function scopeDateRange($query, ?string $from, ?string $to)
    {
        return $query->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to));
    }

    // Helpers
    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            'open' => 'blue',
            'in_progress' => 'yellow',
            'internal_repair' => 'indigo',
            'waiting_replacement_form' => 'purple',
            'waiting_procurement' => 'orange',
            'sent_to_vendor' => 'purple',
            'waiting_vendor' => 'purple',
            'item_returned' => 'teal',
            'completed' => 'green',
            'closed' => 'gray',
            default => 'gray',
        };
    }

    public function priorityBadgeColor(): string
    {
        return match ($this->priority) {
            'low' => 'gray',
            'medium' => 'blue',
            'high' => 'orange',
            'urgent' => 'red',
            default => 'gray',
        };
    }
}
