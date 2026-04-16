<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResepMakananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('resep_makanans')->insert([

            // KARBO
            [
                'nama_resep' => 'Nasi Putih',
                'jenis' => 'karbo',
                'kategori_makanan' => 'karbohidrat',
                'cara_memasak' => 'steaming',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Bubur',
                'jenis' => 'karbo',
                'kategori_makanan' => 'karbohidrat',
                'cara_memasak' => 'boiling',
                'status_aktif' => 'aktif',
            ],

            // PAGI
            [
                'nama_resep' => 'Telur Fuyung Hai',
                'jenis' => 'lauk',
                'kategori_makanan' => 'lauk hewani',
                'cara_memasak' => 'frying',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Tahu Opor',
                'jenis' => 'lauk',
                'kategori_makanan' => 'lauk nabati',
                'cara_memasak' => 'stewing',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Tumis Sawi Putih',
                'jenis' => 'sayur',
                'kategori_makanan' => 'sayur',
                'cara_memasak' => 'sauteing',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Jeruk Santang',
                'jenis' => 'buah',
                'kategori_makanan' => 'buah',
                'cara_memasak' => 'boiling',
                'status_aktif' => 'aktif',
            ],

            // SIANG
            [
                'nama_resep' => 'Ayam Semur',
                'jenis' => 'lauk',
                'kategori_makanan' => 'lauk hewani',
                'cara_memasak' => 'stewing',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Tumis Tempe',
                'jenis' => 'lauk',
                'kategori_makanan' => 'lauk nabati',
                'cara_memasak' => 'sauteing',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Sup Kacang Merah',
                'jenis' => 'sayur',
                'kategori_makanan' => 'sayur',
                'cara_memasak' => 'boiling',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Plecing Kangkung',
                'jenis' => 'sayur',
                'kategori_makanan' => 'sayur',
                'cara_memasak' => 'boiling',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Lengkeng',
                'jenis' => 'buah',
                'kategori_makanan' => 'buah',
                'cara_memasak' => 'boiling',
                'status_aktif' => 'aktif',
            ],

            // MALAM
            [
                'nama_resep' => 'Ikan Masak Sarden',
                'jenis' => 'lauk',
                'kategori_makanan' => 'lauk hewani',
                'cara_memasak' => 'stewing',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Perkedel Jagung',
                'jenis' => 'lauk',
                'kategori_makanan' => 'lauk nabati',
                'cara_memasak' => 'frying',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Gulai Kacang Panjang',
                'jenis' => 'sayur',
                'kategori_makanan' => 'sayur',
                'cara_memasak' => 'stewing',
                'status_aktif' => 'aktif',
            ],
            [
                'nama_resep' => 'Rambutan',
                'jenis' => 'buah',
                'kategori_makanan' => 'buah',
                'cara_memasak' => 'boiling',
                'status_aktif' => 'aktif',
            ],
        ]);
    }
}