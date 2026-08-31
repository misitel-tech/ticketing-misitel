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
        Schema::table('assets', function (Blueprint $table){
            $table->renameColumn('asset_code', 'code_ga');
            $table->renameColumn('brand', 'ram');
            $table->renameColumn('model', 'storage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table){
            $table->renameColumn('code_ga', 'asset_code');
            $table->renameColumn('ram', 'brand');
            $table->renameColumn('storage', 'model');
        });
    }
};
