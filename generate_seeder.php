<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$nutrisi = \App\Models\NutrisiResep::orderBy('resep_makanan_id')->get();

$out = "<?php\n\nnamespace Database\Seeders;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass NutrisiResepSeeder extends Seeder\n{\n    public function run(): void\n    {\n        DB::table('nutrisi_reseps')->truncate();\n\n        \$data = [\n";

foreach($nutrisi as $n) {
    $out .= "            [\n";
    $out .= "                'resep_makanan_id' => {$n->resep_makanan_id},\n";
    $out .= "                'kalori' => {$n->kalori},\n";
    $out .= "                'protein' => {$n->protein},\n";
    $out .= "                'lemak' => {$n->lemak},\n";
    $out .= "                'karbohidrat' => {$n->karbohidrat},\n";
    $out .= "                'gula' => {$n->gula},\n";
    $out .= "                'natrium' => {$n->natrium},\n";
    $out .= "                'serat' => {$n->serat},\n";
    $out .= "            ],\n";
}

$out .= "        ];\n\n        DB::table('nutrisi_reseps')->insert(\$data);\n    }\n}\n";

file_put_contents(__DIR__.'/database/seeders/NutrisiResepSeeder.php', $out);
echo "Seeder updated.\n";
