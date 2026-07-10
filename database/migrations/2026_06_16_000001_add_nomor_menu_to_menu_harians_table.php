<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom nomor_menu ke tabel menu_harians.
     * nomor_menu digunakan untuk mencocokkan menu dengan tanggal:
     * - Menu 1  → tanggal 1, 11, 21
     * - Menu 2  → tanggal 2, 12, 22
     * - Menu 3  → tanggal 3, 13, 23
     * - ...
     * - Menu 10 → tanggal 10, 20, 30
     * - Menu 11 → tanggal 31
     */
    public function up(): void
    {
        Schema::table('menu_harians', function (Blueprint $table) {
            $table->unsignedTinyInteger('nomor_menu')->nullable()->after('waktu_makan')
                ->comment('Nomor menu (1-11) untuk penjadwalan berdasarkan tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_harians', function (Blueprint $table) {
            $table->dropColumn('nomor_menu');
        });
    }
};
