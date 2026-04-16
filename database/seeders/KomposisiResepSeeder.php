<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KomposisiResepSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('komposisi_reseps')->insert([

            // =====================
            // NASI / BUBUR
            // =====================
            [
                'resep_makanan_id' => 1,
                'bahan_makanan_id' => 1, // beras
                'jumlah' => 100,
                'satuan' => 'gram'
            ],
            [
                'resep_makanan_id' => 2,
                'bahan_makanan_id' => 1, // beras
                'jumlah' => 50,
                'satuan' => 'gram'
            ],

            // =====================
            // PAGI
            // =====================
            [
                'resep_makanan_id' => 3,
                'bahan_makanan_id' => 2, // telur
                'jumlah' => 1,
                'satuan' => 'porsi'
            ],
            [
                'resep_makanan_id' => 3,
                'bahan_makanan_id' => 12, // jagung
                'jumlah' => 20,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 4,
                'bahan_makanan_id' => 4, // tahu
                'jumlah' => 100,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 5,
                'bahan_makanan_id' => 6, // sawi putih
                'jumlah' => 50,
                'satuan' => 'gram'
            ],
            [
                'resep_makanan_id' => 5,
                'bahan_makanan_id' => 15, // minyak
                'jumlah' => 5,
                'satuan' => 'ml'
            ],

            [
                'resep_makanan_id' => 6,
                'bahan_makanan_id' => 7, // jeruk
                'jumlah' => 1,
                'satuan' => 'porsi'
            ],

            // =====================
            // SIANG
            // =====================
            [
                'resep_makanan_id' => 7,
                'bahan_makanan_id' => 3, // ayam
                'jumlah' => 100,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 8,
                'bahan_makanan_id' => 5, // tempe
                'jumlah' => 100,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 9,
                'bahan_makanan_id' => 8, // kacang merah
                'jumlah' => 50,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 10,
                'bahan_makanan_id' => 9, // kangkung
                'jumlah' => 50,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 11,
                'bahan_makanan_id' => 10, // lengkeng
                'jumlah' => 100,
                'satuan' => 'gram'
            ],

            // =====================
            // MALAM
            // =====================
            [
                'resep_makanan_id' => 12,
                'bahan_makanan_id' => 11, // ikan
                'jumlah' => 100,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 13,
                'bahan_makanan_id' => 12, // jagung
                'jumlah' => 50,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 14,
                'bahan_makanan_id' => 13, // kacang panjang
                'jumlah' => 50,
                'satuan' => 'gram'
            ],

            [
                'resep_makanan_id' => 15,
                'bahan_makanan_id' => 14, // rambutan
                'jumlah' => 100,
                'satuan' => 'gram'
            ],
        ]);
    }
}