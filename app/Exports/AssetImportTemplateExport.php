<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AssetImportTemplateExport implements FromArray, WithColumnWidths, WithHeadings, WithStyles, WithTitle
{
    /**
     * One example row so the expected format (date, status values) is
     * obvious. The user deletes/overwrites this row before importing.
     */
    public function array(): array
    {
        return [
            [
                'AST-0001',
                'Laptop Dell Latitude 5420',
                'Laptop',
                'Dell',
                'Latitude 5420',
                'SN12345678',
                'Jakarta HQ - Lt. 5',
                'Budi Santoso',
                '2024-01-15',
                '2026-01-15',
                12000000,
                4,
                'active',
                'Contoh data - hapus atau timpa baris ini',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'Asset Code',
            'Asset Name',
            'Category',
            'Brand',
            'Model',
            'Serial Number',
            'Location',
            'PIC Name',
            'Purchase Date',
            'Warranty End Date',
            'Purchase Price',
            'Useful Life Years',
            'Status',
            'Notes',
        ];
    }

    public function title(): string
    {
        return 'Assets';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14, 'B' => 30, 'C' => 14, 'D' => 14, 'E' => 20,
            'F' => 16, 'G' => 24, 'H' => 18, 'I' => 15, 'J' => 17,
            'K' => 16, 'L' => 16, 'M' => 12, 'N' => 34,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => '1D4ED8']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'EFF6FF'],
                ],
            ],
        ];
    }
}
