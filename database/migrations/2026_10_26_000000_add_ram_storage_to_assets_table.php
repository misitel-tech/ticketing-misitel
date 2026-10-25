<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Add RAM and Storage specifications
            if (!Schema::hasColumn('assets', 'ram')) {
                $table->string('ram')->nullable()->after('asset_type');
            }
            if (!Schema::hasColumn('assets', 'storage')) {
                $table->string('storage')->nullable()->after('ram');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('assets', 'ram')) {
                $columns[] = 'ram';
            }
            if (Schema::hasColumn('assets', 'storage')) {
                $columns[] = 'storage';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
