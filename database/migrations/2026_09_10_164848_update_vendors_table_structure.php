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
            // Hapus field yang tidak perlu
            $table->dropColumn(['vendor_type', 'email', 'contact_person', 'notes']);
            
            // Tambah field lokasi
            $table->string('provinsi')->after('address');
            $table->string('kota')->after('provinsi');
            $table->string('kecamatan')->nullable()->after('kota');
            $table->string('kode_pos', 10)->nullable()->after('kecamatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            // Kembalikan field yang dihapus
            $table->string('vendor_type')->default('general');
            $table->string('email')->nullable();
            $table->string('contact_person')->nullable();
            $table->text('notes')->nullable();
            
            // Hapus field lokasi
            $table->dropColumn(['provinsi', 'kota', 'kecamatan', 'kode_pos']);
        });
    }
};
