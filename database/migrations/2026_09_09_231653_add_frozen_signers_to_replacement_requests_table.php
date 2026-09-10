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
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->json('frozen_signers')->nullable()->after('notes');
            $table->timestamp('signers_frozen_at')->nullable()->after('frozen_signers');
            $table->foreignId('signers_frozen_by')->nullable()->constrained('users')->after('signers_frozen_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->dropColumn(['frozen_signers', 'signers_frozen_at', 'signers_frozen_by']);
        });
    }
};
