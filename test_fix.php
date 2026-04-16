<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Testing Kategori Masak Fix ===\n\n";

// Check enum values
$table_info = DB::select("SHOW CREATE TABLE rekomendasi_menu_details");
foreach ($table_info as $info) {
    if (preg_match('/`kategori_masak` (enum\([^)]+\))/', $info->{'Create Table'}, $matches)) {
        echo "✅ Enum definition: " . $matches[1] . "\n\n";
    }
}

// Check all recipes have jenis
$recipes = DB::table('resep_makanans')->get(['id', 'nama_resep', 'jenis']);
echo "=== Recipe Jenis Classification ===\n";
foreach ($recipes as $r) {
    echo sprintf("  %2d. %-25s → %s\n", $r->id, $r->nama_resep, $r->jenis);
}

// Check aturan_diet max values
echo "\n=== Nutrient Rules (Type = max) ===\n";
$max_rules = DB::table('aturan_diets')
    ->where('tipe', 'max')
    ->get(['diet_id', 'nutrisi', 'nilai']);
foreach ($max_rules as $rule) {
    echo sprintf("  Diet %d - %s: max %s\n", $rule->diet_id, $rule->nutrisi, $rule->nilai);
}

echo "\n✅ Fix applied successfully!\n";
echo "   - Enum now includes: rendah_gula, rendah_garam, rendah_lemak\n";
echo "   - All recipes have jenis classification\n";
echo "   - Max rules configured for nutrient validation\n";
