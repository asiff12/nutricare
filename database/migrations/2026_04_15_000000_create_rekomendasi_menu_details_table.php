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
        Schema::create('rekomendasi_menu_details', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('rekomendasi_menu_id')
                  ->constrained('rekomendasi_menus')
                  ->onDelete('cascade');
            
            $table->foreignId('resep_makanan_id')
                  ->constrained('resep_makanans')
                  ->onDelete('cascade');
            
            $table->enum('waktu_makan', ['pagi', 'siang', 'malam']);
            $table->enum('status', ['direkomendasikan', 'tidak_direkomendasikan', 'alergi']);
            
            $table->text('catatan')->nullable();
            $table->integer('skor')->nullable();
            
            $table->timestamps();
            
            $table->index(['rekomendasi_menu_id', 'waktu_makan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_menu_details');
    }
};
