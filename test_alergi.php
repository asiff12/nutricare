<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$s = new \App\Services\GenerateRekomendasiService();
$r = $s->handle(2); // Teguh Santoso

foreach ($r['menu'] as $waktu => $menus) {
    foreach ($menus as $m) {
        if (in_array($m['resep'], ['Perkedel Tempe', 'Sop Wortel + Buncis + Kol'])) {
            echo "{$m['resep']} status: {$m['status']} catatan: {$m['catatan']}\n";
        }
    }
}
