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
        Schema::table('rekomendasi_menu_details', function (Blueprint $table) {
            // Update enum untuk menambahkan 'exclude'
            $table->enum('kategori_masak', ['normal', 'rendah_gula', 'tinggi_protein', 'exclude'])->default('normal')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekomendasi_menu_details', function (Blueprint $table) {
            $table->enum('kategori_masak', ['normal', 'rendah_gula', 'tinggi_protein'])->default('normal')->change();
        });
    }
};
