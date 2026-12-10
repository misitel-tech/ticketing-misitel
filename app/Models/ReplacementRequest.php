<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReplacementRequest extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending_it_review',
        'needs_revision',
        'approved',
        'rejected',
        'purchased',
    ];

    protected $fillable = [
        'ticket_id',
        'asset_id',
        'new_asset_id',
        'request_type',
        'requires_signature',
        'requested_by',
        'reason',
        'purpose',
        'proposed_spec',
        'jumlah',
        'document_number',
        'reference_image',
        'reference_link',
        'book_value_at_request',
        'vendor_quote_cost',
        'estimated_replacement_cost',
        'status',
        'it_reviewed_by',
        'it_reviewed_at',
        'it_review_notes',
        'approved_by',
        'approved_at',
        'notes',
        'it_signer_name',
        'accounting_signer_name',
        'ba_kerusakan_document_number',
        'damage_chronology',
        'has_multiple_items', // New field to indicate if this request uses items table
        'deduction_status',
        'ga_by',
        'hr_by',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'requires_signature' => 'boolean',
            'has_multiple_items' => 'boolean',
            'book_value_at_request' => 'decimal:2',
            'vendor_quote_cost' => 'decimal:2',
            'estimated_replacement_cost' => 'decimal:2',
            'it_reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * "Harga Satuan" x "Jumlah" — both editable by IT (see updateDetail()).
     * For multiple items, calculates total from items table.
     */
    public function totalHarga(): float
    {
        if ($this->has_multiple_items && $this->items->isNotEmpty()) {
            return (float) $this->items->sum('total_cost');
        }
        
        return ($this->jumlah ?: 1) * (float) ($this->estimated_replacement_cost ?? 0);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * The newly purchased/registered asset that replaces the old one —
     * linked once IT confirms physical receipt (see confirmReceived()).
     */
    public function newAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'new_asset_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * IT's decision on the SPEC — approve (final) or send back for revision.
     */
    public function itReviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'it_reviewed_by');
    }

    /**
     * Repurposed: after Procurement's digital stage was removed, this now
     * tracks who confirmed the new asset's physical receipt (stage 2).
     */
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

        public function gaBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ga_by');
    }

    public function hrBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_by');
    }

    public function isWaitingGaOrHr(): bool {
        return in_array($this->deduction_status, ['pending_ga', 'pending_user', 'pending_hr', 'user_declined']);
    }

    public function isProcurementApproved(): bool
    {
        return !is_null($this->approved_at);
    }

    public function referenceImageUrl(): ?string
    {
        return $this->reference_image ? asset('storage/' . $this->reference_image) : null;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_it_review' => 'Waiting IT Review',
            'needs_revision' => 'Needs Revision',
            'approved' => 'Approved — Waiting Purchase',
            'rejected' => 'Rejected',
            'purchased' => 'Purchased & Assigned',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            'pending_it_review' => 'orange',
            'needs_revision' => 'red',
            'approved' => 'teal',
            'rejected' => 'red',
            'purchased' => 'green',
            default => 'gray',
        };
    }

    /**
     * Formal document number for the printed/PDF request form, e.g.
     * "FR/12/FIN/MST/IX/2026" — sequence (record id) / dept code / MST /
     * roman-numeral month / year, following the company's existing
     * paper form numbering convention.
     */
    /**
     * Manually entered by IT (see updateDetail()) if set; otherwise
     * falls back to the auto-generated "FR/{id}/{dept}/MST/{roman}/{year}" pattern.
     */
    public function documentNumber(): string
    {
        if ($this->document_number) {
            return $this->document_number;
        }

        $deptCode = strtoupper(substr($this->requestedBy->department ?? 'GA', 0, 3));
        $romanMonths = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $roman = $romanMonths[$this->created_at->month - 1];

        return "FR/{$this->id}/{$deptCode}/MST/{$roman}/{$this->created_at->format('Y')}";
    }

    /**
     * Formal document number for the Berita Acara Kerusakan PDF, e.g.
     * "BAK/12/FIN/MST/IX/2026"
     */
    public function baKerusakanDocumentNumber(): string
    {
        if ($this->ba_kerusakan_document_number) {
            return $this->ba_kerusakan_document_number;
        }

        $deptCode = strtoupper(substr($this->requestedBy->department ?? 'GA', 0, 3));
        $romanMonths = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $roman = $romanMonths[$this->created_at->month - 1];

        return "BAK/{$this->id}/{$deptCode}/MST/{$roman}/{$this->created_at->format('Y')}";
    }

    /**
     * Determine if this is a full laptop replacement vs part/component replacement
     */
    public function isLaptopReplacement(): bool
    {
        return $this->request_type === 'laptop';
    }

    /**
     * Get IT signers from replacement_signers table for PDF generation.
     * Returns empty collection if requires_signature is false.
     */
    public function getPenandatanganIT(): \Illuminate\Support\Collection
    {
        if (!$this->requires_signature) {
            return collect();
        }

        return \App\Models\ReplacementSigner::group('diajukan');
    }

    /**
     * Get mengetahui signers from replacement_signers table for PDF generation.
     */
    public function getMengetahuiSigners(): \Illuminate\Support\Collection
    {
        if (!$this->requires_signature) {
            return collect();
        }

        return \App\Models\ReplacementSigner::group('mengetahui');
    }

    /**
     * Get disetujui signers from replacement_signers table for PDF generation.
     */
    public function getDisetujuiSigners(): \Illuminate\Support\Collection
    {
        if (!$this->requires_signature) {
            return collect();
        }

        return \App\Models\ReplacementSigner::group('disetujui');
    }

    /**
     * Calculate signature column layout for PDF.
     * Returns array with [totalCols, colWidth] for signature table layout.
     */
    public function getSignatureLayout(): array
    {
        $penandatanganIT = $this->getPenandatanganIT();
        $mengetahui = $this->getMengetahuiSigners();
        $disetujui = $this->getDisetujuiSigners();

        // Total columns: User (1) + IT (x) + Mengetahui (y) + Disetujui (z)
        $totalCols = 1 + $penandatanganIT->count() + $mengetahui->count() + $disetujui->count();
        
        // Prevent division by zero and calculate column width percentage
        $colWidth = $totalCols > 0 ? round(100 / $totalCols, 2) : 100;

        return [
            'totalCols' => $totalCols,
            'colWidth' => $colWidth,
            'penandatanganIT' => $penandatanganIT,
            'mengetahui' => $mengetahui,
            'disetujui' => $disetujui,
        ];
    }

    /**
     * Relationship to replacement request items (for multiple items requests)
     */
    public function items(): HasMany
    {
        return $this->hasMany(ReplacementRequestItem::class);
    }

    /**
     * Check if this request has multiple items
     */
    public function hasMultipleItems(): bool
    {
        return $this->has_multiple_items && $this->items->isNotEmpty();
    }

    /**
     * Get total quantity of all items
     */
    public function totalQuantity(): int
    {
        if ($this->has_multiple_items) {
            return $this->items->sum('quantity');
        }
        
        return $this->jumlah ?: 1;
    }

    /**
     * Get formatted total cost for display
     */
    public function formattedTotalCost(): string
    {
        $total = $this->totalHarga();
        return 'Rp ' . number_format($total, 0, ',', '.');
    }

    /**
     * Get items for display (either from items table or legacy single item)
     */
    public function getItemsForDisplay(): \Illuminate\Support\Collection
    {
        if ($this->has_multiple_items && $this->items->isNotEmpty()) {
            return $this->items;
        }
        
        // Return legacy single item as collection for backward compatibility
        return collect([
            (object) [
                'item_name' => $this->proposed_spec,
                'quantity' => $this->jumlah ?: 1,
                'reference_image' => $this->reference_image,
                'reference_link' => $this->reference_link,
                'unit_cost' => $this->estimated_replacement_cost,
                'total_cost' => $this->totalHarga(),
                'referenceImageUrl' => fn() => $this->referenceImageUrl(),
                'formattedUnitCost' => fn() => $this->estimated_replacement_cost ? 'Rp ' . number_format($this->estimated_replacement_cost, 0, ',', '.') : 'Rp 0',
                'formattedTotalCost' => fn() => 'Rp ' . number_format($this->totalHarga(), 0, ',', '.'),
            ]
        ]);
    }
}
