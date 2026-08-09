<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected static int $sequence = 1;

    public function definition(): array
    {
        return [
            'ticket_number' => 'IT-' . now()->format('Ymd') . '-' . str_pad((string) static::$sequence++, 4, '0', STR_PAD_LEFT),
            'user_id' => User::factory(),
            'asset_id' => Asset::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'status' => 'open',
            'is_warranty' => null,
            'diagnosis' => null,
            'resolution' => null,
        ];
    }
}
