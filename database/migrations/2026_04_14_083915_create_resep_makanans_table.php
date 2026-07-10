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
        Schema::create('resep_makanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_resep');
            $table->string('kategori_makanan');
            // disesuaikan dengan ResepMakananSeeder (bahasa Indonesia)
            $table->enum('cara_memasak', ['rebus', 'kukus', 'disemur', 'ungkep', 'panggang', 'ditumis', 'digoreng', 'goreng', 'bakar', 'mentah']);
            $table->enum('status_aktif', ['aktif', 'nonaktif']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resep_makanans');
    }
};
