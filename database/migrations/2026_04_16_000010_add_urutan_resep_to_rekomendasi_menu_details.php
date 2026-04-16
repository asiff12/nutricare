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
        Schema::table('rekomendasi_menu_details', function (Blueprint $table) {
            // Tambah kolom untuk urutan resep
            $table->integer('urutan_resep')->default(0)->after('resep_makanan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekomendasi_menu_details', function (Blueprint $table) {
            $table->dropColumn('urutan_resep');
        });
    }
};
