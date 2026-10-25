<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE assets MODIFY COLUMN status ENUM(
                'active',
                'in_repair',
                'retired',
                'pending_verification'
            ) NOT NULL DEFAULT 'active'");
        }
    }

    public function down(): void
    {
        // First, update any pending_verification assets to active before removing the enum value
        DB::statement("UPDATE assets SET status = 'active' WHERE status = 'pending_verification'");
        
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE assets MODIFY COLUMN status ENUM(
                'active',
                'in_repair',
                'retired'
            ) NOT NULL DEFAULT 'active'");
        }
    }
};