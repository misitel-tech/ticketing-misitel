<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TicketsExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    public function __construct(protected array $filters = [])
    {
    }

    public function query()
    {
        return Ticket::query()
            ->with(['user', 'asset'])
            ->status($this->filters['status'] ?? null)
            ->priority($this->filters['priority'] ?? null)
            ->dateRange($this->filters['from'] ?? null, $this->filters['to'] ?? null)
            ->when($this->filters['department'] ?? null, fn ($q, $d) => $q->whereHas('user', fn ($u) => $u->where('department', $d)))
            ->when($this->filters['division'] ?? null, fn ($q, $d) => $q->whereHas('user', fn ($u) => $u->where('division', $d)))
            ->latest();
    }

    public function headings(): array
    {
        return [
            'Ticket Number', 'Requester', 'Department', 'Division', 'Asset',
            'Title', 'Priority', 'Status', 'Warranty', 'Created At', 'Closed At',
        ];
    }

    public function map($ticket): array
    {
        return [
            $ticket->ticket_number,
            $ticket->user->name ?? '-',
            $ticket->user->department ?? '-',
            $ticket->user->division ?? '-',
            $ticket->asset->asset_name ?? '-',
            $ticket->title,
            ucfirst($ticket->priority),
            ucwords(str_replace('_', ' ', $ticket->status)),
            is_null($ticket->is_warranty) ? '-' : ($ticket->is_warranty ? 'Yes' : 'No'),
            optional($ticket->created_at)->format('Y-m-d H:i'),
            optional($ticket->closed_at)->format('Y-m-d H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
