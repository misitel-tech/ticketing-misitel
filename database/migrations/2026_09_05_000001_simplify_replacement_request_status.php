<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Procurement's digital approval stage is removed — IT's approval is
     * now final. The printed/downloaded PDF form serves as the official
     * document for the physical purchasing process outside the app.
     */
    public function up(): void
    {
        // Move any requests still sitting in the now-removed stage forward,
        // so no data is silently orphaned.
        DB::table('replacement_requests')
            ->where('status', 'pending_procurement_review')
            ->update(['status' => 'approved']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE replacement_requests MODIFY COLUMN status ENUM(
                'pending_it_review',
                'needs_revision',
                'approved',
                'rejected',
                'purchased'
            ) NOT NULL DEFAULT 'pending_it_review'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE replacement_requests MODIFY COLUMN status ENUM(
                'pending_it_review',
                'needs_revision',
                'pending_procurement_review',
                'approved',
                'rejected',
                'purchased'
            ) NOT NULL DEFAULT 'pending_it_review'");
        }
    }
};
