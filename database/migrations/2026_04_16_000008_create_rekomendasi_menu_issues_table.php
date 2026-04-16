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
        Schema::create('rekomendasi_menu_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekomendasi_menu_detail_id')
                ->constrained('rekomendasi_menu_details')
                ->onDelete('cascade');
            $table->foreignId('pasien_id')
                ->constrained('pasiens')
                ->onDelete('cascade');
            $table->enum('jenis_masalah', ['alergi', 'tidak_sesuai_diet', 'lainnya'])->default('lainnya');
            $table->text('deskripsi')->nullable();
            $table->enum('aksi', ['manual_substitusi'])->default('manual_substitusi');
            $table->enum('status', ['pending', 'resolved'])->default('pending');
            $table->text('catatan_ahli_gizi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_menu_issues');
    }
};
