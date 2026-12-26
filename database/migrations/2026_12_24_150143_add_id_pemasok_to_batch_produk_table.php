<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kolom hanya jika belum tersedia.
        if (!Schema::hasColumn('batch_produk', 'id_pemasok')) {
            Schema::table('batch_produk', function (Blueprint $table) {
                $table->unsignedBigInteger('id_pemasok')
                    ->nullable()
                    ->after('id_produk');
            });
        }

        // Tambahkan relasi pemasok.
        Schema::table('batch_produk', function (Blueprint $table) {
            $table->foreign('id_pemasok')
                ->references('id_pemasok')
                ->on('pemasok')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('batch_produk', function (Blueprint $table) {
            $table->dropForeign(['id_pemasok']);
        });

        if (Schema::hasColumn('batch_produk', 'id_pemasok')) {
            Schema::table('batch_produk', function (Blueprint $table) {
                $table->dropColumn('id_pemasok');
            });
        }
    }
};