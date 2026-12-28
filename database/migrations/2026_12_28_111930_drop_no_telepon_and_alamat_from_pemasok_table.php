
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pemasok', 'no_telepon')) {
            Schema::table('pemasok', function (Blueprint $table) {
                $table->dropColumn('no_telepon');
            });
        }

        if (Schema::hasColumn('pemasok', 'alamat')) {
            Schema::table('pemasok', function (Blueprint $table) {
                $table->dropColumn('alamat');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('pemasok', 'no_telepon')) {
            Schema::table('pemasok', function (Blueprint $table) {
                $table->string('no_telepon', 20)->nullable();
            });
        }

        if (!Schema::hasColumn('pemasok', 'alamat')) {
            Schema::table('pemasok', function (Blueprint $table) {
                $table->text('alamat')->nullable();
            });
        }
    }
};
