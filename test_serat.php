<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ids = [1,1,1,20,49,79,21,50,80,22,51,64];
$total = 0;
foreach ($ids as $id) {
    $n = \App\Models\NutrisiResep::where('resep_makanan_id', $id)->first();
    $serat = $n ? $n->serat : 0;
    $total += $serat;
    $nama = \App\Models\ResepMakanan::find($id)->nama_resep;
    echo $nama . ' (ID '.$id.'): ' . $serat . "g\n";
}
echo "Total Serat: " . $total . "g\n";
