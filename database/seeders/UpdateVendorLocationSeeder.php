<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateVendorLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing vendors with location data
        $vendors = [
            [
                'name' => 'CV Jaya Teknik',
                'provinsi' => 'Banten',
                'kota' => 'Kota Tangerang',
                'kecamatan' => 'Ciledug',
                'kode_pos' => '15151'
            ],
            [
                'name' => 'PT Sumber Baru Elektronik',
                'provinsi' => 'DKI Jakarta',
                'kota' => 'Jakarta Pusat',
                'kecamatan' => 'Menteng',
                'kode_pos' => '10310'
            ],
            [
                'name' => 'UD Semarang Jaya',
                'provinsi' => 'Jawa Tengah',
                'kota' => 'Kota Semarang',
                'kecamatan' => 'Semarang Tengah',
                'kode_pos' => '50132'
            ]
        ];

        foreach ($vendors as $vendorData) {
            $vendor = Vendor::where('name', $vendorData['name'])->first();
            if ($vendor) {
                $vendor->update([
                    'provinsi' => $vendorData['provinsi'],
                    'kota' => $vendorData['kota'],
                    'kecamatan' => $vendorData['kecamatan'],
                    'kode_pos' => $vendorData['kode_pos']
                ]);
                $this->command->info("Updated location for: {$vendorData['name']}");
            }
        }
    }
}
