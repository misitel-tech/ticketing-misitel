<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class GaUserSeeder extends Seeder
{
    /**
     * Seed GA and HR test users
     */
    public function run(): void
    {
        // Create GA user
        User::updateOrCreate(
            ['email' => 'ga@example.com'],
            [
                'nik' => 'GA001',
                'name' => 'General Affair Staff',
                'email' => 'ga@example.com',
                'password' => bcrypt('password'),
                'role' => 'ga',
                'department' => 'General Affair',
                'status_active' => true,
                'must_change_password' => false,
            ]
        );

        // Create HR user
        User::updateOrCreate(
            ['email' => 'hr@example.com'],
            [
                'nik' => 'HR001',
                'name' => 'Human Resource Staff',
                'email' => 'hr@example.com',
                'password' => bcrypt('password'),
                'role' => 'hr',
                'department' => 'Human Resource',
                'status_active' => true,
                'must_change_password' => false,
            ]
        );

        $this->command->info('✅ GA and HR users created successfully!');
        $this->command->info('📧 GA Login: ga@example.com / password');
        $this->command->info('📧 HR Login: hr@example.com / password');
    }
}
