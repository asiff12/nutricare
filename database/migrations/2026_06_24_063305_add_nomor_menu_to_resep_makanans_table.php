<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom nomor_menu ke tabel resep_makanans.
     * nomor_menu digunakan untuk siklus penjadwalan menu berdasarkan tanggal:
     * - Menu 1  → tanggal 1, 11, 21
     * - Menu 2  → tanggal 2, 12, 22
     * - ...
     * - Menu 10 → tanggal 10, 20, 30
     * - Menu 11 → tanggal 31
     */
    public function up(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->unsignedTinyInteger('nomor_menu')->nullable()->after('status_aktif')
                ->comment('Nomor menu siklus (1-11): menu 1 = tgl 1,11,21; menu 11 = tgl 31');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->dropColumn('nomor_menu');
        });
    }
};
