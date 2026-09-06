<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The original 'reason' column was required (NOT NULL). The new formal
     * request form replaced it with 'purpose' + 'proposed_spec' and no
     * longer sends 'reason' at all, so inserts were failing with:
     * "Field 'reason' doesn't have a default value".
     */
    public function up(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->text('reason')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->text('reason')->nullable(false)->change();
        });
    }
};
