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
            ['id' => 1, 'nama_penyakit' => 'Normal',                    'nama_diet' => 'Diet Normal'],
            ['id' => 2, 'nama_penyakit' => 'Diabetes Mellitus',         'nama_diet' => 'Rendah Gula'],
            ['id' => 3, 'nama_penyakit' => 'Hipertensi',                'nama_diet' => 'Rendah Garam'],
            ['id' => 4, 'nama_penyakit' => 'Obesitas',                  'nama_diet' => 'Rendah Kalori'],
            ['id' => 5, 'nama_penyakit' => 'Malnutrisi/Pasca Operasi',  'nama_diet' => 'Tinggi Protein'],
            ['id' => 6, 'nama_penyakit' => 'CKD',                       'nama_diet' => 'Rendah Protein + Rendah Garam'],
            ['id' => 7, 'nama_penyakit' => 'Obesitas',                  'nama_diet' => 'Diet Rendah Kalori'],
            ['id' => 8, 'nama_penyakit' => 'Jantung Koroner, Dislipidemia', 'nama_diet' => 'Diet Rendah Lemak'],
            ['id' => 9, 'nama_penyakit' => 'Asam Urat / Gout',          'nama_diet' => 'Diet Rendah Purin'],
            ['id' => 10, 'nama_penyakit' => 'GERD, Gastritis, Ulkus Peptikum', 'nama_diet' => 'Diet Lambung'],
            ['id' => 11, 'nama_penyakit' => 'Diare Akut, Pasca Operasi Usus', 'nama_diet' => 'Diet Rendah Serat'],
        ]);
    }
}
