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
        Schema::create('bahan_substitusi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_asal_id')
                  ->constrained('bahan_makanans')
                  ->onDelete('cascade');
            $table->foreignId('bahan_substitusi_id')
                  ->constrained('bahan_makanans')
                  ->onDelete('cascade');
            $table->string('kelompok_protein')->nullable(); // e.g. 'Protein Hewani'
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Unique constraint to prevent duplicate substitutions
            $table->unique(['bahan_asal_id', 'bahan_substitusi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_substitusi');
    }
};
