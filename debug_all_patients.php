<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DEBUG: All Patients Kategori Masak ===\n\n";

for ($pasienId = 1; $pasienId <= 5; $pasienId++) {
    echo "PASIEN $pasienId:\n";
    
    $rekomendasi = DB::table('rekomendasi_menus')->where('pasien_id', $pasienId)->latest()->first();
    if (!$rekomendasi) {
        echo "  - Tidak ada rekomendasi\n\n";
        continue;
    }
    
    $catatan = json_decode($rekomendasi->catatan, true);
    $lemak = $catatan['total_nutrisi']['lemak'] ?? 0;
    $validasi = $catatan['validasi'] ?? [];
    
    echo "  - Lemak total: {$lemak}g\n";
    echo "  - Validasi: " . implode(', ', $validasi) . "\n";
    
    $details = DB::table('rekomendasi_menu_details')
        ->where('rekomendasi_menu_id', $rekomendasi->id)
        ->join('resep_makanans', 'rekomendasi_menu_details.resep_makanan_id', '=', 'resep_makanans.id')
        ->where('resep_makanans.jenis', 'lauk')
        ->select('rekomendasi_menu_details.kategori_masak')
        ->distinct()
        ->pluck('kategori_masak');
    
    echo "  - Lauk Categories: " . implode(', ', $details->toArray()) . "\n\n";
}
