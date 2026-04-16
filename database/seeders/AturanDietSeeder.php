<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AturanDietSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('aturan_diets')->insert([

            // Diet Lemak Rendah
            [
                'diet_id' => 1,
                'nutrisi' => 'lemak',
                'tipe' => 'max',
                'nilai' => 50,
            ],
            [
                'diet_id' => 1,
                'nutrisi' => 'kalori',
                'tipe' => 'min',
                'nilai' => 1800,
            ],
            [
                'diet_id' => 1,
                'nutrisi' => 'serat',
                'tipe' => 'min',
                'nilai' => 25,
            ],

            // Diet Rendah Garam
            [
                'diet_id' => 2,
                'nutrisi' => 'protein',
                'tipe' => 'min',
                'nilai' => 50,
            ],
            [
                'diet_id' => 2,
                'nutrisi' => 'natrium',
                'tipe' => 'max',
                'nilai' => 2300,
            ],
            [
                'diet_id' => 2,
                'nutrisi' => 'serat',
                'tipe' => 'min',
                'nilai' => 25,
            ],

            // Diet Tinggi Protein
            [
                'diet_id' => 3,
                'nutrisi' => 'protein',
                'tipe' => 'min',
                'nilai' => 120,
            ],
            [
                'diet_id' => 3,
                'nutrisi' => 'serat',
                'tipe' => 'min',
                'nilai' => 25,
            ],

            // Diet Diabetes
            [
                'diet_id' => 4,
                'nutrisi' => 'karbohidrat',
                'tipe' => 'max',
                'nilai' => 300,
            ],
            [
                'diet_id' => 4,
                'nutrisi' => 'gula',
                'tipe' => 'max',
                'nilai' => 50,
            ],
            [
                'diet_id' => 4,
                'nutrisi' => 'serat',
                'tipe' => 'min',
                'nilai' => 25,
            ],
        ]);
    }
}
