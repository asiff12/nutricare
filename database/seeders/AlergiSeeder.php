<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlergiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('alergis')->insert([
            [
                'pasien_id' => 1,
                'bahan_makanan_id' => 2, // Telur
            ],
            [
                'pasien_id' => 2,
                'bahan_makanan_id' => 11, // Ikan
            ],
            [
                'pasien_id' => 3,
                'bahan_makanan_id' => 3, // Ayam
            ],
            [
                'pasien_id' => 4,
                'bahan_makanan_id' => 17, // Kacang merah (legume allergy case)
            ],
        ]);
    }
}