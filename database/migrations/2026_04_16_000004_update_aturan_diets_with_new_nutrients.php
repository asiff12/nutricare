<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This migration is for schema only - data is seeded by AturanDietSeeder
        // which runs after JenisDietSeeder
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No operations needed for down
    }
};
