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
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('recommended_vendor_id')->nullable()->after('diagnosis')->constrained('vendors')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets',  function (Blueprint $table) {
            $table->dropForeign(['recommended_vendor_id']);
            $table->dropColumn('recommended_vendor_id');
        });
    }
};
