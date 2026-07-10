<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan 'sore' ke ENUM waktu_makan di tabel rekomendasi_menu_details.
     * Data jadwal makan menggunakan pagi/siang/sore (bukan malam).
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `rekomendasi_menu_details` MODIFY COLUMN `waktu_makan` ENUM('pagi','siang','malam','sore')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Ganti 'sore' ke 'malam' sebelum revert enum
        DB::table('rekomendasi_menu_details')->where('waktu_makan', 'sore')->update(['waktu_makan' => 'malam']);
        DB::statement("ALTER TABLE `rekomendasi_menu_details` MODIFY COLUMN `waktu_makan` ENUM('pagi','siang','malam')");
    }
};
