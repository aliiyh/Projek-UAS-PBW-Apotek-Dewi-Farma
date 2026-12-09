<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_produk', function (Blueprint $table) {
            $table->id('id_batch_produk');

            $table->unsignedBigInteger('id_produk');

            $table->integer('jumlah_awal');
            $table->integer('stok_tersedia');
            $table->date('tanggal_masuk');
            $table->date('tanggal_exp')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('produk')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_produk');
    }
};