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
            $table->string('item_type')->default('laptop')->comment('laptop, peripheral, other');
            $table->boolean('requires_approval')->default(true);
            $table->boolean('filled_by_it')->default(false);
            $table->string('vendor_name')->nullable();
            $table->string('vendor_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->dropColumn(['item_type', 'requires_approval', 'filled_by_it', 'vendor_name', 'vendor_address']);
        });
    }
};
