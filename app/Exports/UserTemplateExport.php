<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserTemplateExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        // Example rows to show the expected format; IT should delete these
        // before uploading their real data.
        return [
            ['EMP1001', 'Budi Santoso', 'budi.santoso@company.com', 'Finance', 'Accounting', 'HO', 'user'],
            ['EMP1002', 'Siti Aminah', 'siti.aminah@company.com', 'HR', 'Recruitment', 'HO', 'user'],
        ];
    }

    public function headings(): array
    {
        return ['nik', 'name', 'email', 'department', 'division', 'branch_id', 'role'];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
