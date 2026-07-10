<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->enum('waktu_makan', ['pagi', 'siang', 'sore'])
                ->nullable()
                ->after('nomor_menu')
                ->comment('Waktu makan resep ini digunakan');
        });
    }

    public function down(): void
    {
        Schema::table('resep_makanans', function (Blueprint $table) {
            $table->dropColumn('waktu_makan');
        });
    }
};
