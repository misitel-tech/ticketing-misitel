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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->ForeignId('asset_id')->nullable()->constrained('assets')->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('priority', ['low', 'medium', 'hight', 'urgent'])->default('medium');
            $table->enum('status', [
                'open',
                'in_progress',
                'internal_repair',
                'waiting_procurement',
                'sent_to_vendor',
                'waiting_vendor',
                'item_returned',
                'completed',
                'closed',
            ])->default('open');
            $table->boolean('is_waranty')->nullabel();
            $table->text('diagnosis')->nullable();
            $table->text('resolution')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp();

            $table->index('status');
            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExist('tickets');
    }
};
