<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Disposal is tracked as a status ('retired') + metadata on the SAME
     * assets row — not a separate table — so ticket history and asset
     * assignment history stay intact (no foreign key migration needed).
     */
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->timestamp('disposed_at')->nullable()->after('status');
            $table->text('disposal_reason')->nullable()->after('disposed_at');
            $table->foreignId('disposed_by')->nullable()->after('disposal_reason')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['disposed_by']);
            $table->dropColumn(['disposed_at', 'disposal_reason', 'disposed_by']);
        });
    }
};
