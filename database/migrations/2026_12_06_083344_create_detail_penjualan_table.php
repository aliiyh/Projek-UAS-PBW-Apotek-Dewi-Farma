<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id('id_detail_penjualan');

            $table->unsignedBigInteger('id_penjualan');
            $table->unsignedBigInteger('id_produk');
            $table->unsignedBigInteger('id_batch_produk')->nullable();

            $table->integer('jumlah');
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();

            $table->foreign('id_penjualan')
                  ->references('id_penjualan')
                  ->on('penjualan')
                  ->restrictOnDelete();

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('produk')
                  ->restrictOnDelete();

            $table->foreign('id_batch_produk')
                  ->references('id_batch_produk')
                  ->on('batch_produk')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
    }
};