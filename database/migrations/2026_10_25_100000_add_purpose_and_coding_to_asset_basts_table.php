<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_basts', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (!Schema::hasColumn('asset_basts', 'asset_purpose')) {
                $table->string('asset_purpose')->nullable()->after('asset_color')->comment('Peruntukan/Penerima');
            }
            if (!Schema::hasColumn('asset_basts', 'asset_coding')) {
                $table->string('asset_coding')->nullable()->after('asset_purpose')->comment('No.Coding (editable)');
            }
            if (!Schema::hasColumn('asset_basts', 'document_number')) {
                $table->string('document_number')->nullable()->after('asset_coding')->comment('Nomor dokumen BAST (format: xx/BAST/IT/MM/YYYY)');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asset_basts', function (Blueprint $table) {
            $table->dropColumn(['asset_purpose', 'asset_coding', 'document_number']);
        });
    }
};
