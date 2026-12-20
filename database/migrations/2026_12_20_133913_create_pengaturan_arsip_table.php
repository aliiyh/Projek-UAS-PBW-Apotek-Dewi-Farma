<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Membuat tabel dan pengaturan awal arsip.
    public function up(): void
    {
        Schema::create('pengaturan_arsip', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('periode_bulan')->default(3);
            $table->timestamps();
        });

        // Menyimpan pengaturan awal selama 3 bulan.
        DB::table('pengaturan_arsip')->insert([
            'periode_bulan' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Menghapus tabel pengaturan arsip.
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_arsip');
    }
};
