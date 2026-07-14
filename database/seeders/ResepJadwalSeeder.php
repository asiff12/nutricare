<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * ResepJadwalSeeder
 *
 * Mengisi tabel resep_jadwals berdasarkan pemetaan menu harian detail.
 * Data ini menentukan resep mana digunakan di nomor menu dan waktu makan berapa.
 *
 * Referensi ID resep (sesuai MenuHarianDetailSeeder):
 * 1  = Nasi Putih         (karbohidrat - semua menu, semua waktu)
 * 2  = Telur Bumbu Kare   (lauk hewani)
 * 3  = Botok Daging       (lauk hewani)
 * 4  = Bali Ayam          (lauk hewani)
 * 5  = Telur Ceplok       (lauk hewani)
 * ... dst sesuai komentar di MenuHarianDetailSeeder
 */
class ResepJadwalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('resep_jadwals')->truncate();

        // Pemetaan: [resep_makanan_id => [[nomor_menu, waktu_makan], ...]]
        // Berdasarkan data dari MenuHarianDetailSeeder
        $jadwalMap = [
            // ── KARBOHIDRAT ──────────────────────────────────────────────────
            // Nasi Putih (id=1): hadir di semua 11 menu × 3 waktu makan
            1  => array_merge(
                ...array_map(fn($m) => [
                    [$m, 'pagi'],
                    [$m, 'siang'],
                    [$m, 'sore'],
                ], range(1, 11))
            ),

            // ── LAUK HEWANI ──────────────────────────────────────────────────
            2  => [[1, 'pagi']],   // Telur Bumbu Kare
            3  => [[1, 'siang']],  // Botok Daging
            4  => [[1, 'sore']],   // Bali Ayam
            5  => [[2, 'pagi']],   // Telur Ceplok
            6  => [[2, 'siang']],  // Soto Daging
            7  => [[2, 'sore']],   // Pepes Ayam
            8  => [[3, 'pagi']],   // Bali Telur
            9  => [[3, 'siang']],  // Ayam Kentucky
            10 => [[3, 'sore']],   // Rolade Daging
            11 => [[4, 'pagi']],   // Omelet Sayur
            12 => [[4, 'siang']],  // Sambal Goreng Daging
            13 => [[4, 'sore']],   // Ayam Kecap
            14 => [[5, 'pagi']],   // Telur Bumbu Kemangi
            15 => [[5, 'siang']],  // Perkedel Daging
            16 => [[5, 'sore']],   // Ayam Bakar Bumbu Merah
            17 => [[6, 'pagi']],   // Telur Ceplok
            18 => [[6, 'siang']],  // Soto Ayam + Telur Puyuh
            19 => [[6, 'sore']],   // Nugget Ayam
            20 => [[7, 'pagi']],   // Telur Bumbu Semur
            21 => [[7, 'siang'], [11, 'sore']],  // Ayam Goreng
            22 => [[7, 'sore']],   // Bakso Daging
            23 => [[8, 'pagi']],   // Dadar Cetak
            24 => [[8, 'siang']],  // Ayam Teriyaki
            25 => [[8, 'sore']],   // Bakso Telur
            26 => [[9, 'pagi']],   // Telur Asam Manis
            27 => [[9, 'siang']],  // Asem-asem Daging
            28 => [[9, 'sore']],   // Rolade Ayam
            29 => [[10, 'pagi']],  // Telur Ceplok (menu 10)
            30 => [[10, 'siang']], // Ayam Bumbu Kemangi
            31 => [[10, 'sore']],  // Ayam Bakar Bumbu Sate
            32 => [[11, 'pagi']],  // Omelet Sayuran
            33 => [[11, 'siang']], // Rawon Daging

            // ── LAUK NABATI ──────────────────────────────────────────────────
            34 => [[1, 'pagi'], [4, 'sore'], [11, 'siang']],  // Tempe Goreng
            35 => [[1, 'siang']], // Tahu Goreng
            36 => [[1, 'sore']],  // Perkedel Tempe
            37 => [[2, 'pagi']],  // Tahu Bumbu Semur
            38 => [[2, 'siang'], [9, 'siang']], // Kering Tempe
            39 => [[2, 'sore'], [4, 'siang'], [8, 'siang']], // Tahu Gimbal
            40 => [[3, 'pagi']],  // Rolade Tahu
            41 => [[3, 'siang'], [10, 'pagi']], // Tempe Kecap
            42 => [[3, 'sore']],  // Tahu Kuning
            43 => [[4, 'pagi']],  // Tempe Bumbu Opor
            44 => [[5, 'siang']], // Orek Tahu
            45 => [[5, 'sore']],  // Tempe Mendoan
            46 => [[6, 'pagi']],  // Bali Tempe
            47 => [[6, 'siang']], // Tahu Kecap
            48 => [[6, 'sore']],  // Tempe Asam Manis
            49 => [[7, 'pagi']],  // Tahu Goreng (menu 7)
            50 => [[7, 'siang']], // Pepes Tahu
            51 => [[7, 'sore']],  // Perkedel Tempe (menu 7)
            52 => [[8, 'pagi']],  // Tempe Bumbu Kuning
            53 => [[8, 'sore']],  // Sambal Goreng Tempe
            54 => [[5, 'pagi'], [9, 'pagi']],  // Tahu Fantasi
            55 => [],             // (tidak muncul di detail)
            56 => [[10, 'siang']], // Tempe Mendoan (menu 10)
            57 => [[10, 'sore']], // Perkedel Tahu
            58 => [[11, 'pagi']], // Tahu Asam Manis
            59 => [[11, 'siang']], // Tempe Goreng (menu 11)
            60 => [[11, 'sore']], // Semur Tahu
            61 => [[9, 'sore']],  // Bali Tahu
            62 => [],             // (tidak muncul di detail)

            // ── SAYUR ────────────────────────────────────────────────────────
            63 => [[1, 'pagi']],  // Tumis Kacang Panjang + Wortel
            64 => [[1, 'siang'], [7, 'sore']], // Sayur Menir Bayam
            65 => [[1, 'sore']],  // Sop Wortel + Buncis + Kol
            66 => [[2, 'pagi']],  // Cah Sawi Putih + Wortel + Bakso
            67 => [[2, 'siang']], // Toge + Wortel
            68 => [[2, 'sore']],  // Sayur Asem Jakarta
            69 => [[3, 'pagi']],  // Tumis Toge + Kacang Panjang
            70 => [[3, 'siang']], // Sop Oyong + Wortel
            71 => [[3, 'sore']],  // Kare Sayuran
            72 => [[4, 'pagi']],  // Tumis Labu Siam + Wortel
            73 => [[4, 'siang']], // Sayur Bening Bayam + Labu
            74 => [[4, 'sore']],  // Cah Sawi Putih + Wortel + Bakso (menu 4)
            75 => [[5, 'pagi'], [10, 'sore']], // Asem-asem Buncis + Wortel / Acar Timun
            76 => [[5, 'siang']], // Sop Wortel + Kembang Kol + Makaroni
            77 => [[5, 'sore']],  // Acar Timun + Wortel
            78 => [[6, 'pagi']], // Tumis Kacang Panjang + Wortel (menu 6)
            79 => [[6, 'siang']], // Toge + Wortel (menu 6)
            80 => [[6, 'sore']],  // Capcay Wortel + Kol + Sawi
            81 => [[7, 'pagi']],  // Sambal Goreng Manisa
            82 => [[7, 'siang']], // Sayur Menir Bayam (menu 7)
            83 => [[7, 'sore']],  // Sop Wortel + Buncis + Kol (menu 7)
            84 => [[8, 'pagi']],  // Cah Toge + Wortel
            85 => [[8, 'siang']], // Sayur Bening Oyong + Bayam + Wortel
            86 => [[8, 'sore']],  // Tumis Jamur Tiram + Pakcoy
            87 => [[9, 'pagi']],  // Tumis Kacang Panjang + Labu
            88 => [[9, 'siang']], // Wortel + Buncis
            89 => [[9, 'sore']],  // Tumis Pelangi
            90 => [[10, 'pagi']], // Lodeh Labu Siam + Kacang Panjang
            91 => [[10, 'siang']], // Sayur Asem Kangkung + Krai + Kubis
            92 => [[10, 'sore']], // Acar Timun + Wortel (menu 10)
            93 => [[11, 'pagi']], // Tumis Toge + Wortel (menu 11)
            94 => [[11, 'siang']], // Toge Pendek
            95 => [[11, 'sore']], // Capcay Wortel + Kol + Sawi (menu 11)

            // ── SNACK ────────────────────────────────────────────────────────
            // Kerupuk (id=92 di komentar seeder, tapi ada di beberapa menu siang)
        ];

        $data = [];
        $now  = now();

        foreach ($jadwalMap as $resepId => $jadwals) {
            foreach ($jadwals as [$nomorMenu, $waktuMakan]) {
                $data[] = [
                    'resep_makanan_id' => $resepId,
                    'nomor_menu'       => $nomorMenu,
                    'waktu_makan'      => $waktuMakan,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ];
            }
        }

        // Insert hanya untuk resep yang benar-benar ada di DB
        $existingIds = DB::table('resep_makanans')->pluck('id')->toArray();

        $filtered = array_filter($data, fn($d) => in_array($d['resep_makanan_id'], $existingIds));

        if (!empty($filtered)) {
            DB::table('resep_jadwals')->insert(array_values($filtered));
        }
    }
}
