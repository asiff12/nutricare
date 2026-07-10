<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE rekomendasi_menu_issues MODIFY COLUMN status ENUM('pending', 'resolved', 'perlu_penanganan') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE rekomendasi_menu_issues MODIFY COLUMN status ENUM('pending', 'resolved') NOT NULL DEFAULT 'pending'");
    }
};
