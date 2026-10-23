<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_code_requests', function (Blueprint $table) {
            $table->id();
            $table->string('asset_name');
            $table->string('category')->nullable();
            $table->string('serial_number')->nullable();
            $table->foreignId('recipient_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('requested_by_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'generated', 'completed', 'cancelled'])->default('pending');
            $table->string('code_ga')->nullable()->unique();
            $table->text('notes')->nullable();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('recipient_id');
            $table->index('requested_by_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_code_requests');
    }
};
