<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DEBUG: Checking Kategori Masak Data ===\n\n";

// 1. Check Pasien 4 (Diet Lemak Rendah)
echo "PASIEN 4 - Diet Lemak Rendah:\n";
$pasien4Diet = DB::table('diet_pasiens')->where('pasien_id', 4)->first();
if ($pasien4Diet) {
    $dietName = DB::table('jenis_diets')->find($pasien4Diet->jenis_diet_id);
    echo "  - Diet ID: {$pasien4Diet->jenis_diet_id} ({$dietName->nama_diet})\n";
}

// 2. Check aturan diet untuk Diet Lemak Rendah (ID=1)
echo "\n  Aturan Diet Lemak Rendah:\n";
$rules = DB::table('aturan_diets')->where('diet_id', 1)->get();
foreach ($rules as $rule) {
    echo "    - {$rule->nutrisi}: {$rule->tipe} {$rule->nilai}\n";
}

// 3. Check rekomendasi menu untuk pasien 4
echo "\n  Rekomendasi Menu Pasien 4:\n";
$rekomendasi = DB::table('rekomendasi_menus')->where('pasien_id', 4)->latest()->first();
if ($rekomendasi) {
    echo "    - ID: {$rekomendasi->id}\n";
    echo "    - Status: {$rekomendasi->status}\n";
    echo "    - Tanggal: {$rekomendasi->tanggal_generate}\n";
    
    // Decode catatan
    $catatan = json_decode($rekomendasi->catatan, true);
    echo "    - Total Nutrisi:\n";
    foreach ($catatan['total_nutrisi'] as $nutrisi => $nilai) {
        echo "      • {$nutrisi}: {$nilai}\n";
    }
    
    echo "    - Validasi:\n";
    if (!empty($catatan['validasi'])) {
        foreach ($catatan['validasi'] as $val) {
            echo "      • {$val}\n";
        }
    } else {
        echo "      • (none)\n";
    }
} else {
    echo "    - Tidak ada rekomendasi!\n";
}

// 4. Check detail rekomendasi menu untuk pasien 4
echo "\n  Detail Menu (Kategori Masak):\n";
if ($rekomendasi) {
    $details = DB::table('rekomendasi_menu_details')
        ->where('rekomendasi_menu_id', $rekomendasi->id)
        ->join('resep_makanans', 'rekomendasi_menu_details.resep_makanan_id', '=', 'resep_makanans.id')
        ->select('rekomendasi_menu_details.kategori_masak', 'resep_makanans.nama_resep', 'resep_makanans.jenis')
        ->orderBy('resep_makanans.jenis')
        ->get();
    
    $categoryCount = [];
    foreach ($details as $detail) {
        if (!isset($categoryCount[$detail->kategori_masak])) {
            $categoryCount[$detail->kategori_masak] = 0;
        }
        $categoryCount[$detail->kategori_masak]++;
        echo "    - {$detail->nama_resep} ({$detail->jenis}) → {$detail->kategori_masak}\n";
    }
    
    echo "\n  Summary:\n";
    foreach ($categoryCount as $cat => $count) {
        echo "    - {$cat}: {$count} items\n";
    }
} else {
    echo "    - Tidak ada detail (rekomendasi tidak ada)\n";
}

echo "\n";
