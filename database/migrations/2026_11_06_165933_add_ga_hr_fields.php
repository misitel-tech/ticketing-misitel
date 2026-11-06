<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->string('deduction_status')->nullable()->after('status');
            $table->foreignId('ga_by')->nullable()->after('deduction_status')->constrained('users')->nullOnDelete();
            $table->foreignId('hr_by')->nullable()->after('ga_by')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('replacement_requests', function (Blueprint $table) {
            $table->dropForeign(['ga_by']);
            $table->dropForeign(['hr_by']);
            $table->dropColumn(['deduction_status', 'ga_by', 'hr_by']);
        });
    }
};