<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Free-text name of whoever currently has/received the item.
            // Deliberately NOT a foreign key to users — the receiver isn't
            // always a system user (could be a vendor tech, a visitor, etc).
            $table->string('pic_name')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('pic_name');
        });
    }
};
