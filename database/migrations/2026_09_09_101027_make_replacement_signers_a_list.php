<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Carry over any names IT already customized on the old fixed-shape table.
        $old = null;
        if (Schema::hasTable('replacement_signers') && Schema::hasColumn('replacement_signers', 'procurement')) {
            $old = DB::table('replacement_signers')->first();
        }

        Schema::dropIfExists('replacement_signers');

        Schema::create('replacement_signers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('group', ['mengetahui', 'disetujui']);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $rows = [
            ['name' => $old->procurement ?? 'Nama Procurement', 'group' => 'mengetahui', 'sort_order' => 0],
            ['name' => $old->ga ?? 'Nama GA', 'group' => 'mengetahui', 'sort_order' => 1],
            ['name' => $old->gm ?? 'Nama GM', 'group' => 'disetujui', 'sort_order' => 0],
            ['name' => $old->direktur ?? 'Nama Direktur', 'group' => 'disetujui', 'sort_order' => 1],
        ];
        foreach ($rows as &$row) {
            $row['created_at'] = now();
            $row['updated_at'] = now();
        }

        DB::table('replacement_signers')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('replacement_signers');

        Schema::create('replacement_signers', function (Blueprint $table) {
            $table->id();
            $table->string('procurement')->nullable();
            $table->string('ga')->nullable();
            $table->string('gm')->nullable();
            $table->string('direktur')->nullable();
            $table->timestamps();
        });
    }
};