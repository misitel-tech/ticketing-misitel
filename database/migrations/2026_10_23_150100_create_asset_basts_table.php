<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_basts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_code_request_id')->constrained('asset_code_requests')->onDelete('cascade');
            $table->foreignId('asset_id')->nullable()->constrained('assets')->onDelete('set null');
            $table->string('code_ga');
            $table->foreignId('recipient_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('issued_by_id')->constrained('users')->onDelete('cascade');
            
            // Signature tracking
            $table->timestamp('signed_by_it_at')->nullable();
            $table->string('signed_by_it_name')->nullable();
            $table->text('signed_by_it_signature')->nullable(); // Base64 canvas signature or typed name
            
            $table->timestamp('signed_by_recipient_at')->nullable();
            $table->string('signed_by_recipient_name')->nullable();
            $table->text('signed_by_recipient_signature')->nullable(); // Base64 canvas signature or typed name
            
            // Document tracking
            $table->string('document_path')->nullable(); // PDF file path
            $table->string('scanned_document_path')->nullable(); // Scanned signed document
            $table->enum('status', ['draft', 'pending_it_sign', 'pending_recipient_sign', 'completed', 'cancelled'])->default('draft');
            
            $table->timestamps();

            $table->index('status');
            $table->index('recipient_id');
            $table->index('asset_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_basts');
    }
};
