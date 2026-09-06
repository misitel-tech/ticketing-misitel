<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM(
            'open',
            'in_progress',
            'internal_repair',
            'waiting_replacement_form',
            'waiting_procurement',
            'sent_to_vendor',
            'waiting_vendor',
            'item_returned',
            'completed',
            'closed'
        ) NOT NULL DEFAULT 'open'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM(
            'open',
            'in_progress',
            'internal_repair',
            'waiting_procurement',
            'sent_to_vendor',
            'waiting_vendor',
            'item_returned',
            'completed',
            'closed'
        ) NOT NULL DEFAULT 'open'");
    }
};
