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
            // Tambah kolom untuk menyimpan substitusi bahan
            $table->json('substitusi_data')->nullable()->comment('JSON array of bahan_makanan_id for substitution');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekomendasi_menu_details', function (Blueprint $table) {
            $table->dropColumn('substitusi_data');
        });
    }
};
