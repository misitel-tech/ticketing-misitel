<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('replacement_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            // Snapshots at the time of request, so the numbers stay meaningful
            // even if the asset's book value or the vendor quote changes later.
            $table->decimal('book_value_at_request', 15, 2)->nullable();
            $table->decimal('vendor_quote_cost', 15, 2)->nullable();
            $table->decimal('estimated_replacement_cost', 15, 2)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'purchased'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('replacement_requests');
    }
};
