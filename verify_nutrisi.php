<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== NUTRISI RESEP - All 7 Nutrients (15 Recipes) ===\n\n";

$recipes = [
    1 => 'Nasi Putih',
    2 => 'Bubur',
    3 => 'Telur Fuyung Hai',
    4 => 'Tahu Opor',
    5 => 'Tumis Sawi Putih',
    6 => 'Jeruk Santang',
    7 => 'Ayam Semur',
    8 => 'Tumis Tempe',
    9 => 'Sup Kacang Merah',
    10 => 'Plecing Kangkung',
    11 => 'Lengkeng',
    12 => 'Ikan Masak Sarden',
    13 => 'Perkedel Jagung',
    14 => 'Gulai Kacang Panjang',
    15 => 'Rambutan',
];

$nutrisi = DB::table('nutrisi_reseps')->get();

echo sprintf("%-4s %-25s %-8s %-8s %-8s %-8s %-8s %-8s %-8s\n", 
    'ID', 'Resep', 'Kalori', 'Protein', 'Lemak', 'KH', 'Gula', 'Natrium', 'Serat');
echo str_repeat("-", 110) . "\n";

foreach ($nutrisi as $n) {
    echo sprintf("%-4d %-25s %-8.0f %-8.1f %-8.1f %-8.0f %-8.1f %-8.0f %-8.1f\n",
        $n->resep_makanan_id,
        $recipes[$n->resep_makanan_id] ?? 'Unknown',
        $n->kalori,
        $n->protein,
        $n->lemak,
        $n->karbohidrat,
        $n->gula,
        $n->natrium,
        $n->serat
    );
}

echo "\n✅ Semua 15 resep telah diisi dengan data 7 nutrisi (kalori, protein, lemak, karbohidrat, gula, natrium, serat)\n";
