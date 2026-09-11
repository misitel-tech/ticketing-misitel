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
        Schema::table('vendors', function (Blueprint $table) {
            // Add indexes for better query performance
            $table->index('is_active');
            $table->index(['provinsi', 'is_active']);
            $table->index(['kota', 'is_active']);
            $table->index(['provinsi', 'kota', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['provinsi', 'is_active']);
            $table->dropIndex(['kota', 'is_active']);
            $table->dropIndex(['provinsi', 'kota', 'is_active']);
        });
    }
};