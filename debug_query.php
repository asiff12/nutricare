<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DEBUG: Kebutuhan Dapur Query Result ===\n\n";

// Simulate the query from KebutuhanDapurController
$rekomendasiTerbaru = DB::table('rekomendasi_menus')
    ->whereNotNull('status')
    ->latest('tanggal_generate')
    ->latest('created_at')
    ->get()
    ->unique('pasien_id')
    ->pluck('id')
    ->toArray();

echo "Rekomendasi terbaru IDs: " . implode(', ', $rekomendasiTerbaru) . "\n\n";

// Run the exact query
$kebutuhanBahan = DB::table('rekomendasi_menu_details')
    ->join('komposisi_reseps', 'rekomendasi_menu_details.resep_makanan_id', '=', 'komposisi_reseps.resep_makanan_id')
    ->join('bahan_makanans', 'komposisi_reseps.bahan_makanan_id', '=', 'bahan_makanans.id')
    ->whereIn('rekomendasi_menu_details.rekomendasi_menu_id', $rekomendasiTerbaru)
    ->whereIn('rekomendasi_menu_details.kategori_masak', ['normal', 'rendah_gula', 'rendah_garam', 'rendah_lemak'])
    ->select(
        'bahan_makanans.id',
        'bahan_makanans.nama_bahan',
        'rekomendasi_menu_details.kategori_masak',
        DB::raw('SUM(komposisi_reseps.jumlah) as total_jumlah'),
        'komposisi_reseps.satuan'
    )
    ->groupBy('bahan_makanans.id', 'bahan_makanans.nama_bahan', 'rekomendasi_menu_details.kategori_masak', 'komposisi_reseps.satuan')
    ->orderBy('bahan_makanans.nama_bahan')
    ->orderBy('rekomendasi_menu_details.kategori_masak')
    ->get();

echo "Total items retrieved: " . $kebutuhanBahan->count() . "\n\n";

$categoryCount = [];
foreach ($kebutuhanBahan as $item) {
    if (!isset($categoryCount[$item->kategori_masak])) {
        $categoryCount[$item->kategori_masak] = 0;
    }
    $categoryCount[$item->kategori_masak]++;
    echo "{$item->nama_bahan} ({$item->kategori_masak}): {$item->total_jumlah} {$item->satuan}\n";
}

echo "\n=== Summary by Category ===\n";
foreach ($categoryCount as $cat => $count) {
    echo "  {$cat}: {$count} items\n";
}
