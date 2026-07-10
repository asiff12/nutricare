<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RekomendasiMenuIssueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create RekomendasiMenu for Pasien 2 (alergi Ikan)
        $rekomendasiMenuId = DB::table('rekomendasi_menus')->insertGetId([
            'pasien_id' => 2,
            'menu_harian_id' => 1,
            'skor' => 85.5,
            'status' => 'aktif',
            'catatan' => 'Rekomendasi menu untuk pasien dengan alergi Ikan',
            'tanggal_generate' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create RekomendasiMenuDetail with Ikan Masak Sarden (Recipe ID 12)
        $rekomendasiDetailId = DB::table('rekomendasi_menu_details')->insertGetId([
            'rekomendasi_menu_id' => $rekomendasiMenuId,
            'resep_makanan_id' => 12, // Ikan Masak Sarden
            'waktu_makan' => 'malam',
            'status' => 'direkomendasikan',
            'catatan' => 'Menu malam yang direkomendasikan',
            'skor' => 80,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create RekomendasiMenuIssue - detected allergy with Ikan
        DB::table('rekomendasi_menu_issues')->insert([
            'rekomendasi_menu_detail_id' => $rekomendasiDetailId,
            'pasien_id' => 2,
            'jenis_masalah' => 'alergi',
            'deskripsi' => 'Menu ini mengandung alergen untuk pasien',
            'aksi' => 'manual_substitusi',
            'status' => 'pending',
            'catatan_ahli_gizi' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
