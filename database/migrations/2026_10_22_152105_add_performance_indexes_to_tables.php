<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Add performance indexes
     */
    public function up(): void
    {
        // Tickets table - most queried table
        Schema::table('tickets', function (Blueprint $table) {
            // Composite index untuk filter queries (status + priority)
            $table->index(['status', 'created_at'], 'tickets_status_created_idx');
            
            // Index untuk search by ticket number
            $table->index('ticket_number', 'tickets_ticket_number_idx');
            
            // Index untuk date range queries
            $table->index('closed_at', 'tickets_closed_at_idx');
        });

        // Users table
        Schema::table('users', function (Blueprint $table) {
            // Composite index untuk auth + active users query
            $table->index(['role', 'status_active'], 'users_role_active_idx');
            
            // Index untuk email lookup (login)
            // Already exists as unique, but we add comment for clarity
        });

        // Assets table
        Schema::table('assets', function (Blueprint $table) {
            // Index untuk filter by status
            $table->index('status', 'assets_status_idx');
            
            // Index untuk location-based queries
            $table->index('location', 'assets_location_idx');
            
            // Composite index untuk code_ga lookup
            $table->index(['code_ga', 'status'], 'assets_code_status_idx');
        });

        // Ticket logs table - lots of joins
        Schema::table('ticket_logs', function (Blueprint $table) {
            // Composite index untuk ticket history queries
            $table->index(['ticket_id', 'created_at'], 'ticket_logs_ticket_created_idx');
        });

        // Sessions table (if using database driver)
        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                // Index untuk session cleanup (gc)
                $table->index('last_activity', 'sessions_last_activity_idx');
            });
        }

        // Jobs table (for queue performance)
        if (Schema::hasTable('jobs')) {
            Schema::table('jobs', function (Blueprint $table) {
                // Composite index untuk queue worker pickup
                $table->index(['queue', 'reserved_at'], 'jobs_queue_reserved_idx');
            });
        }

        // Vendor processes table
        Schema::table('vendor_processes', function (Blueprint $table) {
            // Index untuk ticket-vendor lookups
            $table->index('vendor_id', 'vendor_processes_vendor_idx');
        });

        // Attachments table
        Schema::table('attachments', function (Blueprint $table) {
            // Index untuk ticket attachments query
            $table->index('ticket_id', 'attachments_ticket_idx');
        });
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('tickets_status_created_idx');
            $table->dropIndex('tickets_ticket_number_idx');
            $table->dropIndex('tickets_closed_at_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_active_idx');
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex('assets_status_idx');
            $table->dropIndex('assets_location_idx');
            $table->dropIndex('assets_code_status_idx');
        });

        Schema::table('ticket_logs', function (Blueprint $table) {
            $table->dropIndex('ticket_logs_ticket_created_idx');
        });

        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->dropIndex('sessions_last_activity_idx');
            });
        }

        if (Schema::hasTable('jobs')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->dropIndex('jobs_queue_reserved_idx');
            });
        }

        Schema::table('vendor_processes', function (Blueprint $table) {
            $table->dropIndex('vendor_processes_vendor_idx');
        });

        Schema::table('attachments', function (Blueprint $table) {
            $table->dropIndex('attachments_ticket_idx');
        });
    }
};
