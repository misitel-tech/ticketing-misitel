<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'asset_code' => 'AST-' . fake()->unique()->numberBetween(1000, 9999),
            'asset_name' => fake()->randomElement(['Laptop', 'PC Desktop', 'Printer', 'Monitor', 'Scanner']) . ' ' . fake()->word(),
            'category' => fake()->randomElement(['Laptop', 'Desktop', 'Printer', 'Monitor']),
            'brand' => fake()->randomElement(['Dell', 'HP', 'Lenovo', 'Epson', 'LG']),
            'model' => fake()->bothify('Model-###'),
            'serial_number' => strtoupper(fake()->bothify('SN-####-????')),
            'location' => fake()->randomElement(['Finance Dept', 'HR Dept', 'IT Dept', 'Front Office']),
            'purchase_date' => fake()->dateTimeBetween('-3 years', '-3 months'),
            'purchase_price' => fake()->numberBetween(1500000, 15000000),
            'useful_life_years' => fake()->randomElement([3, 4, 5]),
            'warranty_end_date' => fake()->dateTimeBetween('-6 months', '+2 years'),
            'status' => 'active',
            'notes' => null,
        ];
    }
}
