<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nik' => 'EMP' . fake()->unique()->numberBetween(1000, 9999),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'department' => fake()->randomElement(['Finance', 'HR', 'Operations', 'Marketing', 'Sales']),
            'division' => fake()->randomElement(['General', 'Support', 'Analysis']),
            'branch_id' => 'HO',
            'role' => 'user',
            'password' => static::$password ??= Hash::make('password'),
            'status_active' => true,
            'remember_token' => Str::random(10),
        ];
    }
}
