<?php

namespace App\Exports;

use App\Models\VendorProcess;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VendorReportExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    public function __construct(protected array $filters = [])
    {
    }

    public function query()
    {
        return VendorProcess::query()
            ->with('ticket')
            ->when($this->filters['from'] ?? null, fn ($q, $f) => $q->whereDate('sent_date', '>=', $f))
            ->when($this->filters['to'] ?? null, fn ($q, $t) => $q->whereDate('sent_date', '<=', $t))
            ->latest();
    }

    public function headings(): array
    {
        return [
            'Ticket Number', 'Vendor Name', 'Vendor Address', 'Sent Date',
            'Estimated Days', 'Expected Return', 'Actual Return', 'Repair Cost', 'Notes',
        ];
    }

    public function map($vendorProcess): array
    {
        return [
            $vendorProcess->ticket->ticket_number ?? '-',
            $vendorProcess->vendor_name,
            $vendorProcess->vendor_address,
            optional($vendorProcess->sent_date)->format('Y-m-d'),
            $vendorProcess->estimated_days,
            optional($vendorProcess->expected_return_date)->format('Y-m-d'),
            optional($vendorProcess->actual_return_date)->format('Y-m-d'),
            $vendorProcess->repair_cost,
            $vendorProcess->vendor_notes,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
