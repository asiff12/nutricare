<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisDietSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jenis_diets')->insert([
            ['id' => 1, 'nama_diet' => 'Diet Normal'],
            ['id' => 2, 'nama_diet' => 'Diet Rendah Garam'],
            ['id' => 3, 'nama_diet' => 'Diet Tinggi Protein'],
            ['id' => 4, 'nama_diet' => 'Diet Diabetes'],
        ]);
    }
}
