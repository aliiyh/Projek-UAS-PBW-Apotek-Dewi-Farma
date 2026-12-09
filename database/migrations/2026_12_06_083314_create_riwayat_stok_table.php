<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id('id_riwayat_stok');

            $table->unsignedBigInteger('id_produk');
            $table->unsignedBigInteger('id_batch_produk')->nullable();
            $table->unsignedBigInteger('id_user');

            $table->dateTime('tanggal');
            $table->string('jenis_transaksi', 30);
            $table->integer('jumlah_masuk')->default(0);
            $table->integer('jumlah_keluar')->default(0);
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('produk')
                  ->restrictOnDelete();

            $table->foreign('id_batch_produk')
                  ->references('id_batch_produk')
                  ->on('batch_produk')
                  ->nullOnDelete();

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('users')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
    }
};