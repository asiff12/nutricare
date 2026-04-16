<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanMakananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bahan_makanans')->insert([
            ['id' => 1, 'nama_bahan' => 'Beras'],
            ['id' => 2, 'nama_bahan' => 'Telur'],
            ['id' => 3, 'nama_bahan' => 'Ayam'],
            ['id' => 4, 'nama_bahan' => 'Tahu'],
            ['id' => 5, 'nama_bahan' => 'Tempe'],
            ['id' => 6, 'nama_bahan' => 'Sawi Putih'],
            ['id' => 7, 'nama_bahan' => 'Jeruk'],
            ['id' => 8, 'nama_bahan' => 'Kacang Merah'],
            ['id' => 9, 'nama_bahan' => 'Kangkung'],
            ['id' => 10, 'nama_bahan' => 'Lengkeng'],
            ['id' => 11, 'nama_bahan' => 'Ikan'],
            ['id' => 12, 'nama_bahan' => 'Jagung'],
            ['id' => 13, 'nama_bahan' => 'Kacang Panjang'],
            ['id' => 14, 'nama_bahan' => 'Rambutan'],
            ['id' => 15, 'nama_bahan' => 'Minyak Goreng'],
            ['id' => 16, 'nama_bahan' => 'Garam'],
        ]);
    }
}