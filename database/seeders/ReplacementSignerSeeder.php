<?php

namespace Database\Seeders;

use App\Models\ReplacementSigner;
use Illuminate\Database\Seeder;

class ReplacementSignerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        ReplacementSigner::query()->delete();

        // Group diajukan (biasanya User dan IT)
        $diajukan = [
            ['name' => 'Nama User (Auto dari Sistem)', 'group' => 'diajukan', 'sort_order' => 0],
            ['name' => 'Nama IT (Bisa disesuaikan)', 'group' => 'diajukan', 'sort_order' => 1],
        ];

        // Group mengetahui (default dari config)
        $mengetahui = [
            ['name' => 'Hilmi', 'group' => 'mengetahui', 'sort_order' => 0],
            ['name' => 'Saut', 'group' => 'mengetahui', 'sort_order' => 1],
        ];

        // Group disetujui (default dari config)
        $disetujui = [
            ['name' => 'Iranto', 'group' => 'disetujui', 'sort_order' => 0],
            ['name' => 'Jhon', 'group' => 'disetujui', 'sort_order' => 1],
        ];

        // Insert all signers
        ReplacementSigner::insert(array_merge($diajukan, $mengetahui, $disetujui));
    }
}