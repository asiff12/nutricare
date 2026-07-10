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
        Schema::create('komposisi_reseps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resep_makanan_id')->constrained('resep_makanans')->onDelete('cascade');
            $table->foreignId('bahan_makanan_id')->constrained('bahan_makanans')->onDelete('cascade');
            $table->float('jumlah');
            $table->enum('satuan', ['gram', 'ml', 'porsi', 'lembar', 'butir']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komposisi_reseps');
    }
};
