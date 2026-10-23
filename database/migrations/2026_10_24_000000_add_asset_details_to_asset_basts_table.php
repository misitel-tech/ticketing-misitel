<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_basts', function (Blueprint $table) {
            $table->string('asset_merk')->nullable()->after('code_ga');
            $table->string('asset_type')->nullable()->after('asset_merk');
            $table->string('asset_ram')->nullable()->after('asset_type');
            $table->string('asset_storage')->nullable()->after('asset_ram');
            $table->string('asset_color')->nullable()->after('asset_storage');
        });
    }

    public function down(): void
    {
        Schema::table('asset_basts', function (Blueprint $table) {
            $table->dropColumn(['asset_merk', 'asset_type', 'asset_ram', 'asset_storage', 'asset_color']);
        });
    }
};
