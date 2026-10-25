<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Add asset specification fields from BAST (only if they don't exist)
            if (!Schema::hasColumn('assets', 'asset_merk')) {
                $table->string('asset_merk')->nullable()->after('category');
            }
            if (!Schema::hasColumn('assets', 'asset_type')) {
                $table->string('asset_type')->nullable()->after('asset_merk');
            }
            if (!Schema::hasColumn('assets', 'asset_color')) {
                $table->string('asset_color')->nullable()->after('storage');
            }
            
            // Add asset purchase price (for depreciation calculation)
            if (!Schema::hasColumn('assets', 'purchase_price')) {
                $table->decimal('purchase_price', 12, 2)->nullable()->after('purchase_date');
            }
            
            // Add useful life in years (for depreciation)
            if (!Schema::hasColumn('assets', 'useful_life_years')) {
                $table->integer('useful_life_years')->nullable()->after('purchase_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $columns = [];
            
            if (Schema::hasColumn('assets', 'asset_merk')) {
                $columns[] = 'asset_merk';
            }
            if (Schema::hasColumn('assets', 'asset_type')) {
                $columns[] = 'asset_type';
            }
            if (Schema::hasColumn('assets', 'asset_color')) {
                $columns[] = 'asset_color';
            }
            if (Schema::hasColumn('assets', 'purchase_price')) {
                $columns[] = 'purchase_price';
            }
            if (Schema::hasColumn('assets', 'useful_life_years')) {
                $columns[] = 'useful_life_years';
            }
            
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
