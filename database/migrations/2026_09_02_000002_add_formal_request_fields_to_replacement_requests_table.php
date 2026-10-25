<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->text('purpose')->nullable()->after('reason');
            $table->string('reference_image')->nullable()->after('proposed_spec');
            $table->string('reference_link')->nullable()->after('reference_image');

            $table->foreignId('it_reviewed_by')->nullable()->after('requested_by')->constrained('users')->nullOnDelete();
            $table->timestamp('it_reviewed_at')->nullable()->after('it_reviewed_by');
            $table->text('it_review_notes')->nullable()->after('it_reviewed_at');

            $table->foreignId('new_asset_id')->nullable()->after('asset_id')->constrained('assets')->nullOnDelete();
        });

        // Expand status enum: pending -> split into pending_it_review / needs_revision / pending_procurement_review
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

    public function down(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->dropForeign(['it_reviewed_by']);
            $table->dropForeign(['new_asset_id']);
            $table->dropColumn(['purpose', 'reference_image', 'reference_link', 'it_reviewed_by', 'it_reviewed_at', 'it_review_notes', 'new_asset_id']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE replacement_requests MODIFY COLUMN status ENUM(
                'pending', 'approved', 'rejected', 'purchased'
            ) NOT NULL DEFAULT 'pending'");
        }
    }
};
