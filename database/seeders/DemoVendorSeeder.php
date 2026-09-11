<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoVendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            // DKI Jakarta - Multiple cities
            [
                'name' => 'PT Jakarta Elektronik Center',
                'address' => 'Jl. MH Thamrin No. 15, Menteng',
                'provinsi' => 'DKI Jakarta',
                'kota' => 'Jakarta Pusat',
                'kecamatan' => 'Menteng',
                'kode_pos' => '10350',
                'phone' => '021-3927456',
                'is_active' => true,
            ],
            [
                'name' => 'CV Teknik Kemang',
                'address' => 'Jl. Kemang Raya No. 88, Bangka',
                'provinsi' => 'DKI Jakarta',
                'kota' => 'Jakarta Selatan',
                'kecamatan' => 'Mampang Prapatan',
                'kode_pos' => '12560',
                'phone' => '021-7199332',
                'is_active' => true,
            ],
            [
                'name' => 'UD Kelapa Gading Service',
                'address' => 'Mall of Indonesia Lt. 2 No. 45',
                'provinsi' => 'DKI Jakarta',
                'kota' => 'Jakarta Utara',
                'kecamatan' => 'Kelapa Gading',
                'kode_pos' => '14240',
                'phone' => '021-4585792',
                'is_active' => true,
            ],
            
            // Jawa Barat - Multiple cities  
            [
                'name' => 'CV Bandung Computer',
                'address' => 'Jl. Dago No. 67, Coblong',
                'provinsi' => 'Jawa Barat',
                'kota' => 'Kota Bandung',
                'kecamatan' => 'Coblong',
                'kode_pos' => '40135',
                'phone' => '022-2501234',
                'is_active' => true,
            ],
            [
                'name' => 'PT Bogor Teknologi',
                'address' => 'Jl. Pajajaran No. 22, Bogor Tengah',
                'provinsi' => 'Jawa Barat',
                'kota' => 'Kota Bogor',
                'kecamatan' => 'Bogor Tengah',
                'kode_pos' => '16121',
                'phone' => '0251-8324567',
                'is_active' => true,
            ],
            [
                'name' => 'Service Center Bekasi',
                'address' => 'Jl. Ahmad Yani No. 108, Bekasi Timur',
                'provinsi' => 'Jawa Barat',
                'kota' => 'Kota Bekasi',
                'kecamatan' => 'Bekasi Timur',
                'kode_pos' => '17113',
                'phone' => '021-88453627',
                'is_active' => true,
            ],
            
            // Jawa Tengah
            [
                'name' => 'CV Solo Elektronik',
                'address' => 'Jl. Slamet Riyadi No. 456, Laweyan',
                'provinsi' => 'Jawa Tengah',
                'kota' => 'Kota Surakarta',
                'kecamatan' => 'Laweyan',
                'kode_pos' => '57142',
                'phone' => '0271-654321',
                'is_active' => true,
            ],
            [
                'name' => 'PT Yogya IT Solutions',
                'address' => 'Jl. Malioboro No. 129, Jetis',
                'provinsi' => 'DI Yogyakarta',
                'kota' => 'Kota Yogyakarta',
                'kecamatan' => 'Jetis',
                'kode_pos' => '55233',
                'phone' => '0274-512678',
                'is_active' => true,
            ],
            
            // Banten - Multiple cities
            [
                'name' => 'CV Serpong Tech',
                'address' => 'Jl. Raya Serpong No. 25, BSD',
                'provinsi' => 'Banten',
                'kota' => 'Kota Tangerang Selatan',
                'kecamatan' => 'Serpong',
                'kode_pos' => '15310',
                'phone' => '021-75883456',
                'is_active' => true,
            ],
            [
                'name' => 'UD Cilegon Service',
                'address' => 'Jl. Ahmad Yani No. 15, Cilegon',
                'provinsi' => 'Banten',
                'kota' => 'Kota Cilegon',
                'kecamatan' => 'Cilegon',
                'kode_pos' => '42417',
                'phone' => '0254-391245',
                'is_active' => true,
            ],
            
            // Inactive vendor untuk testing filter
            [
                'name' => 'CV Inactive Vendor (Should Not Appear)',
                'address' => 'This should not appear in cascading filter',
                'provinsi' => 'DKI Jakarta',
                'kota' => 'Jakarta Pusat',
                'kecamatan' => 'Gambir',
                'kode_pos' => '10110',
                'phone' => '021-0000000',
                'is_active' => false, // INACTIVE - should not appear
            ]
        ];

        foreach ($vendors as $vendorData) {
            Vendor::updateOrCreate(
                ['name' => $vendorData['name']], 
                $vendorData
            );
        }

        $this->command->info('Demo vendors created successfully!');
        $this->command->info('Active vendors: ' . Vendor::where('is_active', true)->count());
        $this->command->info('Provinces: ' . Vendor::where('is_active', true)->distinct('provinsi')->count());
        $this->command->info('Cities: ' . Vendor::where('is_active', true)->distinct('kota')->count());
    }
}