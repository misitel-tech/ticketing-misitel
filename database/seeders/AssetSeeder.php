<?php

namespace Database\Seeders;

use App\Models\Asset;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $assets = [
            ['asset_code' => 'AST-0001', 'asset_name' => 'Laptop Dell Latitude 5420', 'category' => 'Laptop', 'brand' => 'Dell', 'model' => 'Latitude 5420', 'location' => 'Finance Dept'],
            ['asset_code' => 'AST-0002', 'asset_name' => 'PC Desktop HP EliteDesk', 'category' => 'Desktop', 'brand' => 'HP', 'model' => 'EliteDesk 800', 'location' => 'HR Dept'],
            ['asset_code' => 'AST-0003', 'asset_name' => 'Printer Epson L3210', 'category' => 'Printer', 'brand' => 'Epson', 'model' => 'L3210', 'location' => 'Front Office'],
            ['asset_code' => 'AST-0004', 'asset_name' => 'Laptop Lenovo ThinkPad T14', 'category' => 'Laptop', 'brand' => 'Lenovo', 'model' => 'ThinkPad T14', 'location' => 'Procurement Dept'],
            ['asset_code' => 'AST-0005', 'asset_name' => 'Monitor LG 24 inch', 'category' => 'Monitor', 'brand' => 'LG', 'model' => '24MK430H', 'location' => 'IT Dept'],
        ];

        foreach ($assets as $asset) {
            Asset::updateOrCreate(
                ['asset_code' => $asset['asset_code']],
                array_merge($asset, [
                    'serial_number' => strtoupper(fake()->bothify('SN-####-????')),
                    'purchase_date' => now()->subMonths(rand(6, 30)),
                    'warranty_end_date' => now()->addMonths(rand(-6, 24)),
                    'status' => 'active',
                ])
            );
        }
    }
}
