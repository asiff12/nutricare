<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuHarianDetailSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menu_harian_details')->insert([

            // =====================
            // PAGI (menu_harian_id = 1)
            // =====================
            ['menu_harian_id' => 1, 'resep_makanan_id' => 1], // nasi
            ['menu_harian_id' => 1, 'resep_makanan_id' => 3], // telur fuyung hai
            ['menu_harian_id' => 1, 'resep_makanan_id' => 4], // tahu opor
            ['menu_harian_id' => 1, 'resep_makanan_id' => 5], // tumis sawi
            ['menu_harian_id' => 1, 'resep_makanan_id' => 6], // jeruk

            // =====================
            // SIANG (menu_harian_id = 2)
            // =====================
            ['menu_harian_id' => 2, 'resep_makanan_id' => 2], // bubur nasi
            ['menu_harian_id' => 2, 'resep_makanan_id' => 7], // ayam semur
            ['menu_harian_id' => 2, 'resep_makanan_id' => 8], // tumis tempe
            ['menu_harian_id' => 2, 'resep_makanan_id' => 9], // sup kacang merah
            ['menu_harian_id' => 2, 'resep_makanan_id' => 10], // plecing kangkung
            ['menu_harian_id' => 2, 'resep_makanan_id' => 11], // lengkeng

            // =====================
            // MALAM (menu_harian_id = 3)
            // =====================
            ['menu_harian_id' => 3, 'resep_makanan_id' => 1], // nasi putih
            ['menu_harian_id' => 3, 'resep_makanan_id' => 12], // ikan masak sard
            ['menu_harian_id' => 3, 'resep_makanan_id' => 13], // perkedel jagung
            ['menu_harian_id' => 3, 'resep_makanan_id' => 14], // gulai kacang panjang
            ['menu_harian_id' => 3, 'resep_makanan_id' => 15], // rambutan
        ]);
    }
}