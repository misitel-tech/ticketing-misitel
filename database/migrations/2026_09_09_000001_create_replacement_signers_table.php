<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('replacement_signers', function (Blueprint $table) {
            $table->id();
            $table->string('procurement')->nullable();
            $table->string('ga')->nullable();
            $table->string('gm')->nullable();
            $table->string('direktur')->nullable();
            $table->timestamps();
        });

        // Seed the single settings row so the app never has to handle "no row yet".
        DB::table('replacement_signers')->insert([
            'procurement' => 'Nama Procurement',
            'ga' => 'Nama GA',
            'gm' => 'Nama GM',
            'direktur' => 'Nama Direktur',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('replacement_signers');
    }
};
