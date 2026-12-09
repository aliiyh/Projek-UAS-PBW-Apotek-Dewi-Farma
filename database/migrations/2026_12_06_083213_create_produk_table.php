<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');

            $table->unsignedBigInteger('id_kategori');

            $table->string('kode_produk', 50)->unique();
            $table->string('nama_produk', 150);
            $table->string('satuan', 30);
            $table->decimal('harga_jual', 12, 2);
            $table->integer('stok')->default(0);

            $table->timestamps();

            $table->foreign('id_kategori')
                  ->references('id_kategori')
                  ->on('kategori')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};