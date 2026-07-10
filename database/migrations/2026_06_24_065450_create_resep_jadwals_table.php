<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep_jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resep_makanan_id')->constrained('resep_makanans')->onDelete('cascade');
            $table->integer('nomor_menu');
            $table->enum('waktu_makan', ['pagi', 'siang', 'sore']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_jadwals');
    }
};
