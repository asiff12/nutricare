<?php

namespace Database\Seeders;

use App\Models\BahanSubstitusi;
use Illuminate\Database\Seeder;

class BahanSubstitusiNormalizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BahanSubstitusi::with('bahanSubstitusi.nutrisiBahan')
            ->get()
            ->each(function (BahanSubstitusi $substitusi) {
                $kelompok = $substitusi->bahanSubstitusi?->nutrisiBahan?->kelompok_protein;

                if (!empty($kelompok) && $substitusi->kelompok_protein !== $kelompok) {
                    $substitusi->update(['kelompok_protein' => $kelompok]);
                }
            });
    }
}
