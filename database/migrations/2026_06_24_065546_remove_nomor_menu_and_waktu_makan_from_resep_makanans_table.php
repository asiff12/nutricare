<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->dropColumn(['nomor_menu', 'waktu_makan']);
        });
    }

    public function down(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->integer('nomor_menu')->nullable();
            $table->enum('waktu_makan', ['pagi', 'siang', 'sore'])->nullable();
        });
    }
};
