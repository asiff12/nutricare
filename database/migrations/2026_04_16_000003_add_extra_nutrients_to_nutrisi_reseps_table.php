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
        Schema::table('nutrisi_reseps', function (Blueprint $table) {
            // Tambah kolom nutrisi baru
            $table->decimal('gula', 8, 2)->default(0)->after('karbohidrat')->comment('Gula dalam gram');
            $table->decimal('natrium', 8, 2)->default(0)->after('gula')->comment('Natrium dalam mg');
            $table->decimal('serat', 8, 2)->default(0)->after('natrium')->comment('Serat dalam gram');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nutrisi_reseps', function (Blueprint $table) {
            $table->dropColumn(['gula', 'natrium', 'serat']);
        });
    }
};
