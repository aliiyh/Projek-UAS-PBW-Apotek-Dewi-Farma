<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id('id_penjualan');

            $table->unsignedBigInteger('id_user');

            $table->string('nomor_transaksi', 50)->unique();
            $table->dateTime('tanggal_transaksi');
            $table->decimal('total_pembayaran', 12, 2);
            $table->string('metode_pembayaran', 30);

            $table->timestamps();

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('users')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};