<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NutrisiResepSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nutrisi_reseps')->insert([

            // =====================
            // KARBO
            // =====================
            [
                'resep_makanan_id' => 1, // Nasi Putih
                'kalori' => 180,
                'protein' => 4,
                'lemak' => 0.5,
                'karbohidrat' => 40,
                'gula' => 0,
                'natrium' => 0,
                'serat' => 0.5,
            ],
            [
                'resep_makanan_id' => 2, // Bubur
                'kalori' => 100,
                'protein' => 2,
                'lemak' => 0.3,
                'karbohidrat' => 22,
                'gula' => 0,
                'natrium' => 0,
                'serat' => 0,
            ],

            // =====================
            // PAGI
            // =====================
            [
                'resep_makanan_id' => 3, // Telur Fuyung Hai
                'kalori' => 200,
                'protein' => 12,
                'lemak' => 15,
                'karbohidrat' => 5,
                'gula' => 2,
                'natrium' => 200,
                'serat' => 0,
            ],
            [
                'resep_makanan_id' => 4, // Tahu Opor
                'kalori' => 180,
                'protein' => 10,
                'lemak' => 12,
                'karbohidrat' => 8,
                'gula' => 1,
                'natrium' => 300,
                'serat' => 0.5,
            ],
            [
                'resep_makanan_id' => 5, // Tumis Sawi Putih
                'kalori' => 80,
                'protein' => 3,
                'lemak' => 5,
                'karbohidrat' => 6,
                'gula' => 0.5,
                'natrium' => 200,
                'serat' => 1.5,
            ],
            [
                'resep_makanan_id' => 6, // Jeruk Santang
                'kalori' => 60,
                'protein' => 1,
                'lemak' => 0,
                'karbohidrat' => 15,
                'gula' => 12,
                'natrium' => 0,
                'serat' => 2,
            ],

            // =====================
            // SIANG
            // =====================
            [
                'resep_makanan_id' => 7, // Ayam Semur
                'kalori' => 220,
                'protein' => 25,
                'lemak' => 10,
                'karbohidrat' => 5,
                'gula' => 1,
                'natrium' => 400,
                'serat' => 0,
            ],
            [
                'resep_makanan_id' => 8, // Tumis Tempe
                'kalori' => 200,
                'protein' => 12,
                'lemak' => 10,
                'karbohidrat' => 15,
                'gula' => 1,
                'natrium' => 250,
                'serat' => 0.5,
            ],
            [
                'resep_makanan_id' => 9, // Sup Kacang Merah
                'kalori' => 150,
                'protein' => 8,
                'lemak' => 2,
                'karbohidrat' => 25,
                'gula' => 2,
                'natrium' => 300,
                'serat' => 4,
            ],
            [
                'resep_makanan_id' => 10, // Plecing Kangkung
                'kalori' => 70,
                'protein' => 3,
                'lemak' => 3,
                'karbohidrat' => 8,
                'gula' => 0.5,
                'natrium' => 300,
                'serat' => 1.5,
            ],
            [
                'resep_makanan_id' => 11, // Lengkeng
                'kalori' => 80,
                'protein' => 1,
                'lemak' => 0,
                'karbohidrat' => 20,
                'gula' => 18,
                'natrium' => 0,
                'serat' => 0.5,
            ],

            // =====================
            // MALAM
            // =====================
            [
                'resep_makanan_id' => 12, // Ikan Masak Sarden
                'kalori' => 200,
                'protein' => 22,
                'lemak' => 10,
                'karbohidrat' => 5,
                'gula' => 0,
                'natrium' => 500,
                'serat' => 0,
            ],
            [
                'resep_makanan_id' => 13, // Perkedel Jagung
                'kalori' => 180,
                'protein' => 5,
                'lemak' => 8,
                'karbohidrat' => 25,
                'gula' => 1,
                'natrium' => 250,
                'serat' => 1.5,
            ],
            [
                'resep_makanan_id' => 14, // Gulai Kacang Panjang
                'kalori' => 120,
                'protein' => 4,
                'lemak' => 6,
                'karbohidrat' => 15,
                'gula' => 1,
                'natrium' => 350,
                'serat' => 2,
            ],
            [
                'resep_makanan_id' => 15, // Rambutan
                'kalori' => 70,
                'protein' => 1,
                'lemak' => 0,
                'karbohidrat' => 18,
                'gula' => 16,
                'natrium' => 0,
                'serat' => 0.5,
            ],
        ]);
    }
}