<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuHarianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menu_harians')->insert([
            [
                'tanggal' => now()->toDateString(),
                'waktu_makan' => 'pagi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tanggal' => now()->toDateString(),
                'waktu_makan' => 'siang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tanggal' => now()->toDateString(),
                'waktu_makan' => 'malam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
