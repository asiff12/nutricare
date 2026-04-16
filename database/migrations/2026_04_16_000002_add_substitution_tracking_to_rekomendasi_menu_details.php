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
            // Kolom untuk tracking resep original jika ada substitusi
            $table->unsignedBigInteger('resep_original_id')->nullable()->after('resep_makanan_id');
            $table->foreign('resep_original_id')->references('id')->on('resep_makanans')->onDelete('set null');
            
            // Flag untuk menandai apakah menu sudah disubstitusi
            $table->boolean('is_substituted')->default(false)->after('resep_original_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekomendasi_menu_details', function (Blueprint $table) {
            $table->dropForeign(['resep_original_id']);
            $table->dropColumn(['resep_original_id', 'is_substituted']);
        });
    }
};
