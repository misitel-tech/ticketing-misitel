<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->string('request_type')->default('laptop')->after('asset_id'); // 'laptop' | 'barang'
            $table->boolean('requires_signature')->default(true)->after('request_type');
        });
    }

    public function down(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->dropColumn(['request_type', 'requires_signature']);
        });
    }
};
