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
        Schema::create('nutrisi_reseps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resep_makanan_id')->constrained('resep_makanans')->onDelete('cascade');
            $table->float('kalori');
            $table->float('protein');
            $table->float('lemak');
            $table->float('karbohidrat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutrisi_reseps');
    }
};
