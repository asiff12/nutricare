<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->enum('jenis', ['lauk', 'karbo', 'sayur', 'buah', 'snack'])->default('lauk')->after('nama_resep')->comment('Jenis makanan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};
