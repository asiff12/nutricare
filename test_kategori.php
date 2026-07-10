<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$d = \App\Models\RekomendasiMenuDetail::whereHas('resepMakanan', function($q) { $q->where('nama_resep', 'Ayam Goreng'); })->get();
foreach($d as $item) {
    echo $item->kategori_masak . "\n";
}
