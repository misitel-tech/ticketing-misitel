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
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->string('ba_kerusakan_document_number')->nullable()->after('document_number');
            $table->string('accounting_signer_name')->nullable()->after('it_signer_name');
            $table->text('damage_chronology')->nullable()->after('reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->dropColumn(['ba_kerusakan_document_number', 'accounting_signer_name', 'damage_chronology']);
        });
    }
};
