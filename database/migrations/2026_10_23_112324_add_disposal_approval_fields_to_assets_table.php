<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Add disposal approval workflow fields
     */
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Disposal request workflow
            $table->enum('disposal_status', ['pending', 'approved', 'rejected'])->nullable()->after('disposed_by');
            $table->text('disposal_reason_detail')->nullable()->after('disposal_status');
            $table->string('disposal_document_path')->nullable()->after('disposal_reason_detail');
            $table->text('disposal_rejection_reason')->nullable()->after('disposal_document_path');
            
            // Tracking fields
            $table->foreignId('disposal_requested_by')->nullable()->constrained('users')->nullOnDelete()->after('disposal_rejection_reason');
            $table->timestamp('disposal_requested_at')->nullable()->after('disposal_requested_by');
            $table->foreignId('disposal_approved_by')->nullable()->constrained('users')->nullOnDelete()->after('disposal_requested_at');
            $table->timestamp('disposal_approved_at')->nullable()->after('disposal_approved_by');
            
            // Index for performance
            $table->index('disposal_status', 'assets_disposal_status_idx');
        });
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex('assets_disposal_status_idx');
            $table->dropForeign(['disposal_requested_by']);
            $table->dropForeign(['disposal_approved_by']);
            $table->dropColumn([
                'disposal_status',
                'disposal_reason_detail',
                'disposal_document_path',
                'disposal_rejection_reason',
                'disposal_requested_by',
                'disposal_requested_at',
                'disposal_approved_by',
                'disposal_approved_at',
            ]);
        });
    }
};
