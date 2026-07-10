<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Update waktu_makan enum to include 'sore' (menggantikan atau menambah 'malam').
     * Data di sistem menggunakan 'pagi', 'siang', 'sore'.
     */
    public function up(): void
    {
        // MySQL: ALTER TABLE untuk mengubah enum
        DB::statement("ALTER TABLE `menu_harians` MODIFY COLUMN `waktu_makan` ENUM('pagi','siang','malam','sore') DEFAULT 'pagi'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Update data 'sore' ke 'malam' sebelum revert enum
        DB::table('menu_harians')->where('waktu_makan', 'sore')->update(['waktu_makan' => 'malam']);
        DB::statement("ALTER TABLE `menu_harians` MODIFY COLUMN `waktu_makan` ENUM('pagi','siang','malam') DEFAULT 'pagi'");
    }
};
