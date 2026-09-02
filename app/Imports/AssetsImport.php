<?php

namespace App\Imports;

use App\Models\Asset;
use Carbon\Carbon;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class AssetsImport implements ToCollection, WithHeadingRow
{
    public int $created = 0;

    public int $updated = 0;

    /** @var array<int, string> */
    public array $errors = [];

    public function collection(SupportCollection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +1 for zero-index, +1 for the heading row
            $data = $row->toArray();

            // Support jika header di Excel menggunakan 'code_ga' ATAU 'asset_code'
            $codeGa = $data['code_ga'] ?? $data['asset_code'] ?? null;
            $data['code_ga'] = $codeGa; // Masukkan kembali ke $data agar dibaca validator

            if (blank($codeGa) && blank($data['asset_name'] ?? null)) {
                continue; // fully empty row, skip silently
            }

            $validator = Validator::make($data, [
                'code_ga' => ['required', 'string', 'max:100'],
                'asset_name' => ['required', 'string', 'max:255'],
                'status' => ['nullable', 'in:active,in_repair,retired'],
                'purchase_price' => ['nullable', 'numeric', 'min:0'],
                'useful_life_years' => ['nullable', 'integer', 'min:1', 'max:20'],
            ]);

            if ($validator->fails()) {
                $this->errors[] = "Baris {$rowNumber}: " . $validator->errors()->first();
                continue;
            }

            try {
                $asset = Asset::updateOrCreate(
                    ['code_ga' => trim($codeGa)],
                    [
                        'asset_name' => $data['asset_name'],
                        'category' => $data['category'] ?? null,
                        'ram' => $data['ram'] ?? null,
                        'storage' => $data['storage'] ?? null,
                        'serial_number' => $data['serial_number'] ?? null,
                        'location' => $data['location'] ?? null,
                        'pic_name' => $data['pic_name'] ?? null,
                        'purchase_date' => $this->parseDate($data['purchase_date'] ?? null),
                        'warranty_end_date' => $this->parseDate($data['warranty_end_date'] ?? null),
                        'purchase_price' => $data['purchase_price'] ?? null,
                        'useful_life_years' => $data['useful_life_years'] ?? 4,
                        'status' => $data['status'] ?? 'active',
                        'notes' => $data['notes'] ?? null,
                    ]
                );

                $asset->wasRecentlyCreated ? $this->created++ : $this->updated++;
            } catch (\Throwable $e) {
                $this->errors[] = "Baris {$rowNumber}: gagal disimpan ({$e->getMessage()})";
            }
        }
    }

    private function parseDate(mixed $value): ?string
    // {
    //     if (blank($value)) {
    //         return null;
    //     }

    //     if (is_numeric($value)) {
    //         return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
    //     }

    //     try {
    //         return Carbon::parse((string) $value)->format('Y-m-d');
    //     } catch (\Throwable $e) {
    //         return null;
    //     }
    // }
    {
        if (blank ($value)) {
            return null;
        }
        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject((float) $value) ->format('Y-m-d');
        }
        $value = trim((string) $value);
        $formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'd/m/y', 'd-m-y'];
        foreach ($formats as $format) {
            try {
                return carbon::createFromFormat ($format, $value)->format ('Y-m-d');
            }catch (\Trowable $e){
                continue;
            }
        } 
        try {
            return carbon::parse ($value)->format ('Y-m-d');
        }catch (\Trowable $e){
            return null;
        }
    }
  
}