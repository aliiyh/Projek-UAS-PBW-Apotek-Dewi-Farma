<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Akun lama dengan role karyawan dipetakan ke Admin karena sistem
        // sekarang hanya menggunakan dua role: Admin dan Owner.
        DB::table('users')->whereRaw('LOWER(role) = ?', ['karyawan'])->update(['role' => 'admin']);
        DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'admin'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'karyawan'");
    }
};
