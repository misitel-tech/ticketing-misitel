<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code_ga' => 'LAP-' . fake()->unique()->numberBetween(1000, 9999),
            'asset_name' => fake()->randomElement(['Laptop', 'PC Desktop', 'Printer', 'Monitor', 'Scanner']) . ' ' . fake()->word(),
            'category' => fake()->randomElement(['Laptop', 'Desktop', 'Printer', 'Monitor']),
            'asset_merk' => fake()->randomElement(['Dell', 'HP', 'Lenovo', 'Epson', 'LG']),
            'asset_type' => fake()->randomElement(['Laptop', 'Desktop', 'Printer', 'Monitor']),
            'serial_number' => strtoupper(fake()->bothify('SN-####-????')),
            'location' => fake()->randomElement(['HO', 'CABANG-1', 'CABANG-2']),
            'purchase_date' => fake()->dateTimeBetween('-3 years', '-3 months'),
            'purchase_price' => fake()->numberBetween(1500000, 15000000),
            'useful_life_years' => fake()->randomElement([3, 4, 5]),
            'warranty_end_date' => fake()->dateTimeBetween('-6 months', '+2 years'),
            'status' => 'active',
            'notes' => null,
            'ram' => fake()->randomElement(['8GB', '16GB', '32GB']),
            'storage' => fake()->randomElement(['256GB SSD', '512GB SSD', '1TB SSD']),
            'asset_color' => fake()->randomElement(['Black', 'Silver', 'Gold', 'White']),
        ];
    }
}
