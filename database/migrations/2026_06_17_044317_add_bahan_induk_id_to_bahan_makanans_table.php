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
        Schema::table('bahan_makanans', function (Blueprint $table) {
            $table->unsignedBigInteger('bahan_induk_id')->nullable()->after('jenis');
            $table->foreign('bahan_induk_id')->references('id')->on('bahan_makanans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bahan_makanans', function (Blueprint $table) {
            $table->dropForeign(['bahan_induk_id']);
            $table->dropColumn('bahan_induk_id');
        });
    }
};
