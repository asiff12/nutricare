<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanSubstituisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data substitusi bahan berdasarkan kelompok protein dan nutrisi
        $substitusi = [
            // Telur -> Ayam, Ikan, Tahu
            ['bahan_asal_id' => 2, 'bahan_substitusi_id' => 3, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Telur dengan Ayam'],
            ['bahan_asal_id' => 2, 'bahan_substitusi_id' => 11, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Telur dengan Ikan'],
            ['bahan_asal_id' => 2, 'bahan_substitusi_id' => 4, 'kelompok_protein' => 'Protein Nabati', 'keterangan' => 'Substitusi dari Telur dengan Tahu'],

            // Ayam -> Telur, Ikan, Tahu
            ['bahan_asal_id' => 3, 'bahan_substitusi_id' => 2, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Ayam dengan Telur'],
            ['bahan_asal_id' => 3, 'bahan_substitusi_id' => 11, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Ayam dengan Ikan'],
            ['bahan_asal_id' => 3, 'bahan_substitusi_id' => 4, 'kelompok_protein' => 'Protein Nabati', 'keterangan' => 'Substitusi dari Ayam dengan Tahu'],

            // Tahu -> Ayam, Ikan, Telur
            ['bahan_asal_id' => 4, 'bahan_substitusi_id' => 3, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Tahu dengan Ayam'],
            ['bahan_asal_id' => 4, 'bahan_substitusi_id' => 11, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Tahu dengan Ikan'],
            ['bahan_asal_id' => 4, 'bahan_substitusi_id' => 2, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Tahu dengan Telur'],

            // Ikan -> Ayam, Tahu, Telur
            ['bahan_asal_id' => 11, 'bahan_substitusi_id' => 3, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Ikan dengan Ayam'],
            ['bahan_asal_id' => 11, 'bahan_substitusi_id' => 4, 'kelompok_protein' => 'Protein Nabati', 'keterangan' => 'Substitusi dari Ikan dengan Tahu'],
            ['bahan_asal_id' => 11, 'bahan_substitusi_id' => 2, 'kelompok_protein' => 'Protein Hewani', 'keterangan' => 'Substitusi dari Ikan dengan Telur'],

            // Beras -> Tidak ada substitusi langsung (ini bahan pokok)
            // Tempe -> Tahu
            ['bahan_asal_id' => 5, 'bahan_substitusi_id' => 4, 'kelompok_protein' => 'Protein Nabati', 'keterangan' => 'Substitusi dari Tempe dengan Tahu'],
            // Tahu -> Tempe
            ['bahan_asal_id' => 4, 'bahan_substitusi_id' => 5, 'kelompok_protein' => 'Protein Nabati', 'keterangan' => 'Substitusi dari Tahu dengan Tempe'],
        ];

        // Cek dan insert jika belum ada
        foreach ($substitusi as $data) {
            DB::table('bahan_substitusi')->updateOrInsert(
                [
                    'bahan_asal_id' => $data['bahan_asal_id'],
                    'bahan_substitusi_id' => $data['bahan_substitusi_id'],
                ],
                $data
            );
        }
    }
}
