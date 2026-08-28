<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'it@company.com'],
            [
                'nik' => 'IT001',
                'name' => 'IT Support',
                'department' => 'Information Technology',
                'division' => 'Infrastructure',
                'branch_id' => 'HO',
                'role' => 'it',
                'password' => Hash::make('password'),
                'status_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'procurement@company.com'],
            [
                'nik' => 'PR001',
                'name' => 'Procurement Staff',
                'department' => 'Procurement',
                'division' => 'Purchasing',
                'branch_id' => 'HO',
                'role' => 'procurement',
                'password' => Hash::make('password'),
                'status_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@company.com'],
            [
                'nik' => 'EMP001',
                'name' => 'Regular Employee',
                'department' => 'Finance',
                'division' => 'Accounting',
                'branch_id' => 'HO',
                'role' => 'user',
                'password' => Hash::make('password'),
                'status_active' => true,
            ]
        );

        // NOTE: intentionally no random demo employees here (see prior
        // discussion — dummy Faker data should not ship to production seeders).
    }
}
