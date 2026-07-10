<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AturanDietSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('aturan_diets')->truncate();

        $data = [
            // Diet Normal (ID 1)
            ['diet_id' => 1, 'nutrisi' => 'kalori',  'tipe' => 'min', 'nilai' => 1800],
            ['diet_id' => 1, 'nutrisi' => 'kalori',  'tipe' => 'max', 'nilai' => 2200],
            ['diet_id' => 1, 'nutrisi' => 'lemak',   'tipe' => 'max', 'nilai' => 75],
            ['diet_id' => 1, 'nutrisi' => 'natrium', 'tipe' => 'max', 'nilai' => 2300],

            // Rendah Gula (ID 2)
            ['diet_id' => 2, 'nutrisi' => 'gula',        'tipe' => 'max', 'nilai' => 25],
            ['diet_id' => 2, 'nutrisi' => 'karbohidrat', 'tipe' => 'max', 'nilai' => 200],
            ['diet_id' => 2, 'nutrisi' => 'serat',       'tipe' => 'min', 'nilai' => 25],

            // Rendah Garam (ID 3)
            ['diet_id' => 3, 'nutrisi' => 'natrium', 'tipe' => 'max', 'nilai' => 1500],
            ['diet_id' => 3, 'nutrisi' => 'lemak',   'tipe' => 'max', 'nilai' => 60],
            ['diet_id' => 3, 'nutrisi' => 'kalori',  'tipe' => 'max', 'nilai' => 2200],

            // Rendah Kalori (ID 4)
            ['diet_id' => 4, 'nutrisi' => 'kalori', 'tipe' => 'max', 'nilai' => 1500],
            ['diet_id' => 4, 'nutrisi' => 'kalori', 'tipe' => 'min', 'nilai' => 1200],
            ['diet_id' => 4, 'nutrisi' => 'lemak',  'tipe' => 'max', 'nilai' => 45],
            ['diet_id' => 4, 'nutrisi' => 'gula',   'tipe' => 'max', 'nilai' => 25],
            ['diet_id' => 4, 'nutrisi' => 'serat',  'tipe' => 'min', 'nilai' => 30],

            // Tinggi Protein (ID 5)
            ['diet_id' => 5, 'nutrisi' => 'protein', 'tipe' => 'min', 'nilai' => 100],
            ['diet_id' => 5, 'nutrisi' => 'protein', 'tipe' => 'max', 'nilai' => 150],
            ['diet_id' => 5, 'nutrisi' => 'kalori',  'tipe' => 'min', 'nilai' => 2000],

            // Rendah Protein + Rendah Garam (ID 6)
            ['diet_id' => 6, 'nutrisi' => 'protein', 'tipe' => 'max', 'nilai' => 50],
            ['diet_id' => 6, 'nutrisi' => 'natrium', 'tipe' => 'max', 'nilai' => 1000],
            ['diet_id' => 6, 'nutrisi' => 'kalori',  'tipe' => 'min', 'nilai' => 1800],

            // Rendah Lemak (ID 8)
            ['diet_id' => 8, 'nutrisi' => 'lemak',  'tipe' => 'max', 'nilai' => 40],
            ['diet_id' => 8, 'nutrisi' => 'kalori', 'tipe' => 'max', 'nilai' => 2000],
            ['diet_id' => 8, 'nutrisi' => 'serat',  'tipe' => 'min', 'nilai' => 25],

            // Rendah Purin (ID 9)
            ['diet_id' => 9, 'nutrisi' => 'protein', 'tipe' => 'max', 'nilai' => 50],
            ['diet_id' => 9, 'nutrisi' => 'kalori',  'tipe' => 'max', 'nilai' => 2000],

            // Diet Lambung (ID 10)
            ['diet_id' => 10, 'nutrisi' => 'lemak',  'tipe' => 'max', 'nilai' => 45],
            ['diet_id' => 10, 'nutrisi' => 'kalori', 'tipe' => 'max', 'nilai' => 2000],
            ['diet_id' => 10, 'nutrisi' => 'serat',  'tipe' => 'max', 'nilai' => 20],

            // Rendah Serat (ID 11)
            ['diet_id' => 11, 'nutrisi' => 'serat',  'tipe' => 'max', 'nilai' => 10],
            ['diet_id' => 11, 'nutrisi' => 'lemak',  'tipe' => 'max', 'nilai' => 45],
            ['diet_id' => 11, 'nutrisi' => 'kalori', 'tipe' => 'min', 'nilai' => 1500],
        ];

        // Add timestamps
        $now = now();
        $dataWithTimestamps = array_map(function ($item) use ($now) {
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
            return $item;
        }, $data);

        DB::table('aturan_diets')->insert($dataWithTimestamps);
    }
}
