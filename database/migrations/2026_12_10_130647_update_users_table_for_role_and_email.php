<?php

use Illuminate\Database\Migrations\Migration;

// Kolom username, email, password, dan role sudah dibuat pada migration users.
// File ini dipertahankan agar instalasi lama yang mencatat nama migration ini
// tetap kompatibel dan tidak mencoba menambahkan kolom duplikat.
return new class extends Migration
{
    public function up(): void {}
    public function down(): void {}
};
