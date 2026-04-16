<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KebutuhanGiziSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kebutuhan_gizi_pasiens')->insert([
            
            [
                'pasien_id' => 1,
                'kalori' => 2000,
                'protein' => 60,
                'lemak' => 50,
                'karbohidrat' => 300,
                'gula' => 50,
                'natrium' => 2300,
                'serat' => 25,
            ],
            [
                'pasien_id' => 2,
                'kalori' => 1800,
                'protein' => 55,
                'lemak' => 45,
                'karbohidrat' => 250,
                'gula' => 40,
                'natrium' => 1500,
                'serat' => 30,
            ],
            [
                'pasien_id' => 3,
                'kalori' => 2200,
                'protein' => 70,
                'lemak' => 60,
                'karbohidrat' => 320,
                'gula' => 55,
                'natrium' => 2300,
                'serat' => 25,
            ],
            [
                'pasien_id' => 4,
                'kalori' => 1700,
                'protein' => 50,
                'lemak' => 40,
                'karbohidrat' => 230,
                'gula' => 35,
                'natrium' => 1500,
                'serat' => 28,
            ],
            [
                'pasien_id' => 5,
                'kalori' => 2100,
                'protein' => 65,
                'lemak' => 55,
                'karbohidrat' => 310,
                'gula' => 50,
                'natrium' => 2300,
                'serat' => 25,
            ],

        ]);
    }
}