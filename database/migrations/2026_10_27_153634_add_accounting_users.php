<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update the role enum to include 'accounting'
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'it', 'procurement', 'ga', 'hr', 'accounting'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Just revert the enum, don't delete users (if any were created manually)
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'it', 'procurement', 'ga', 'hr'])->change();
        });
    }
};
