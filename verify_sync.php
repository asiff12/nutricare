<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== KEBUTUHAN GIZI PASIEN (7 Nutrients) ===\n";
$kebutuhan = DB::table('kebutuhan_gizi_pasiens')->get();
foreach ($kebutuhan as $k) {
    echo sprintf("Patient %d: Kalori=%4.0f, Protein=%3.0f, Lemak=%2.0f, Karbohidrat=%3.0f, Gula=%2.0f, Natrium=%4.0f, Serat=%2.0f\n",
        $k->pasien_id, $k->kalori, $k->protein, $k->lemak, $k->karbohidrat, $k->gula, $k->natrium, $k->serat
    );
}

echo "\n=== NUTRISI RESEP (7 Nutrients) ===\n";
$nutrisi = DB::table('nutrisi_reseps')->limit(5)->get();
foreach ($nutrisi as $n) {
    echo sprintf("Recipe %d: Kalori=%4.0f, Protein=%3.0f, Lemak=%2.0f, Karbohidrat=%3.0f, Gula=%2.0f, Natrium=%4.0f, Serat=%2.0f\n",
        $n->resep_makanan_id, $n->kalori, $n->protein, $n->lemak, $n->karbohidrat, $n->gula, $n->natrium, $n->serat
    );
}

echo "\n✅ Both tables now have 7 nutrients (kalori, protein, lemak, karbohidrat, gula, natrium, serat)\n";
