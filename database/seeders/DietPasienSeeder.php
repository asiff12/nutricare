<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DietPasienSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('diet_pasiens')->insert([
            [
                'pasien_id' => 1,
                'jenis_diet_id' => 2, // rendah garam
            ],
            [
                'pasien_id' => 2,
                'jenis_diet_id' => 4, // diabetes
            ],
            [
                'pasien_id' => 3,
                'jenis_diet_id' => 3, // tinggi protein
            ],
            [
                'pasien_id' => 4,
                'jenis_diet_id' => 1, // normal
            ],
            [
                'pasien_id' => 5,
                'jenis_diet_id' => 2, // rendah garam
            ],
        ]);
    }
}