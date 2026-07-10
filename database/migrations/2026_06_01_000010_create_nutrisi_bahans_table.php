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
        Schema::create('nutrisi_bahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_makanan_id')->constrained('bahan_makanans')->onDelete('cascade');
            $table->string('nama');
            $table->string('kelompok_protein')->nullable();
            $table->float('kalori')->default(0);
            $table->float('protein')->default(0);
            $table->float('lemak')->default(0);
            $table->float('karbohidrat')->default(0);
            $table->decimal('gula', 8, 2)->default(0);
            $table->decimal('natrium', 8, 2)->default(0);
            $table->decimal('serat', 8, 2)->default(0);
            $table->timestamps();

            $table->unique('bahan_makanan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutrisi_bahans');
    }
};
