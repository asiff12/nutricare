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
            // Update enum untuk status: ubah dari alergi ke terindikasi_alergi
            // dan tidak_direkomendasikan ke tidak_sesuai_diet
            $table->enum('status', ['direkomendasikan', 'tidak_sesuai_diet', 'terindikasi_alergi'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekomendasi_menu_details', function (Blueprint $table) {
            $table->enum('status', ['direkomendasikan', 'tidak_direkomendasikan', 'alergi'])->change();
        });
    }
};
