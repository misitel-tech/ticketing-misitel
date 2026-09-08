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

            // ↓↓↓ TAMBAHKAN BARIS INI — bersihkan harga SEBELUM divalidasi
            $data['purchase_price'] = $this->cleanPrice($data['purchase_price'] ?? null);

            $validator = Validator::make($data, [
                'code_ga' => ['required', 'string', 'max:100'],
                'asset_name' => ['required', 'string', 'max:255'],
                'status' => ['nullable', 'in:active,in_repair,disposal'],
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
                        // 'status' => $data['status'] ?? 'active',
                        'status' => ($data['status'] ?? 'active') === 'disposal' ? 'retired' : $data['status'] ?? 'active',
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
    {
        if (blank($value)) {
            return null;
        }

        // Excel menyimpan tanggal asli sebagai angka serial
        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        $value = trim((string) $value);

        // Coba format eksplisit dulu (day-first, sesuai format Indonesia).
        // Carbon::parse() menganggap tanggal dengan slash (/) sebagai
        // format Amerika (bulan-duluan), jadi harus dipaksa eksplisit.
        $formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'd/m/y', 'd-m-y'];

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->format('Y-m-d');
            } catch (\Throwable $e) {
                continue;
            }
        }

        // Terakhir, coba generic parse untuk format lain
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }
    /**
     * Dipanggil otomatis oleh Laravel Excel SEBELUM validasi jalan.
     * Di sinilah kita "bersihkan" nilai purchase_price dari format
     * Rupiah (baik ada "Rp." atau tidak) jadi angka murni.
     */
    // public function prepareForValidation($data, $index)
    // {
    //     if (isset($data['purchase_price'])) {
    //         $data['purchase_price'] = $this->cleanPrice($data['purchase_price']);
    //     }

    //     return $data;
    // }

    /**
     * Terima input dalam format APAPUN dan ubah jadi angka murni:
     * - "Rp.11.150.000"  -> "11150000"
     * - "Rp 11.150.000"  -> "11150000"
     * - "11.150.000"     -> "11150000"   (tanpa "Rp", masih ada titik ribuan)
     * - "11150000"       -> "11150000"   (sudah polos, dibiarkan)
     * - kosong / null     -> null
     */
    private function cleanPrice($value): ?string
    {
        if (blank($value)) {
            return null;
        }

        // Kalau memang sudah angka murni, langsung pakai, tidak perlu diutak-atik
        if (is_numeric($value)) {
            return (string) $value;
        }

        $value = (string) $value;

        // Buang semua karakter selain digit, titik, dan koma
        // (otomatis membuang "Rp", "Rp.", spasi, dll — apapun bentuknya)
        $cleaned = preg_replace('/[^\d,.]/', '', $value);

        // Format Indonesia: titik = pemisah ribuan (buang semua titik),
        // koma = desimal (ganti jadi titik biar PHP paham sebagai desimal)
        $cleaned = str_replace('.', '', $cleaned);
        $cleaned = str_replace(',', '.', $cleaned);

        return $cleaned === '' ? null : $cleaned;
    }
}
