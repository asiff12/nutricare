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
        Schema::create('menu_harian_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_harian_id')->constrained('menu_harians')->onDelete('cascade');
            $table->foreignId('resep_makanan_id')->constrained('resep_makanans')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_harian_details');
    }
};
