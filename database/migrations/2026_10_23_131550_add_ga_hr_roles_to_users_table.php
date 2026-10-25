<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Add GA and HR roles to users table
     */
    public function up(): void
    {
        // MySQL doesn't support directly modifying ENUM, so we use ALTER TABLE
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'it', 'procurement', 'ga', 'hr') NOT NULL DEFAULT 'user'");
        }
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        // Remove ga and hr roles
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'it', 'procurement') NOT NULL DEFAULT 'user'");
        }
    }
};
