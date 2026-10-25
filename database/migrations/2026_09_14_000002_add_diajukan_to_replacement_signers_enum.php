<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // MySQL doesn't support adding values to enum, so we need to modify the column
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE replacement_signers MODIFY COLUMN `group` ENUM('diajukan', 'mengetahui', 'disetujui') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum values (removing 'diajukan')
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE replacement_signers MODIFY COLUMN `group` ENUM('mengetahui', 'disetujui') NOT NULL");
        }
    }
};