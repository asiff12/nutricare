<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuHarianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Pola penjadwalan menu berdasarkan tanggal:
     * - Menu 1  → tanggal  1, 11, 21
     * - Menu 2  → tanggal  2, 12, 22
     * - Menu 3  → tanggal  3, 13, 23
     * - Menu 4  → tanggal  4, 14, 24
     * - Menu 5  → tanggal  5, 15, 25
     * - Menu 6  → tanggal  6, 16, 26
     * - Menu 7  → tanggal  7, 17, 27
     * - Menu 8  → tanggal  8, 18, 28
     * - Menu 9  → tanggal  9, 19, 29
     * - Menu 10 → tanggal 10, 20, 30
     * - Menu 11 → tanggal 31
     *
     * Formula: $nomorMenu = ($tanggal == 31) ? 11 : (($tanggal - 1) % 10) + 1
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('menu_harian_details')->truncate();
        DB::table('menu_harians')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $rows = [];
        $waktuMakans = ['pagi', 'siang', 'sore'];

        for ($nomorMenu = 1; $nomorMenu <= 11; $nomorMenu++) {
            foreach ($waktuMakans as $waktu) {
                $rows[] = [
                    'tanggal'     => now()->toDateString(), // diisi dengan tanggal hari ini (placeholder)
                    'waktu_makan' => $waktu,
                    'nomor_menu'  => $nomorMenu,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }
        }

        DB::table('menu_harians')->insert($rows);
    }
}
