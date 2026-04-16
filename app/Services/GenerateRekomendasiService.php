<?php

namespace App\Services;

use App\Models\Pasien;
use App\Models\MenuHarian;
use App\Models\DietPasien;
use App\Models\AturanDiet;
use App\Models\Alergi;

class GenerateRekomendasiService
{
    public function handle($pasienId)
    {
        // =========================
        // 1. Ambil Data Pasien
        // =========================
        $pasien = Pasien::findOrFail($pasienId);

        // =========================
        // 2. Ambil Diet Pasien
        // =========================
        $dietPasien = DietPasien::where('pasien_id', $pasienId)->first();

        $aturanDiet = collect();
        if ($dietPasien) {
            $aturanDiet = AturanDiet::where('diet_id', $dietPasien->jenis_diet_id)->get();
        }

        // =========================
        // 3. Ambil Alergi Pasien
        // =========================
        $alergiBahanIds = Alergi::where('pasien_id', $pasienId)
            ->pluck('bahan_makanan_id')
            ->toArray();

        // =========================
        // 4. Ambil Menu Hari Ini
        // =========================
        $menus = MenuHarian::with(
            'menuHarianDetail.resepMakanan.komposisiResep',
            'menuHarianDetail.resepMakanan.nutrisiResep'
        )
        ->whereDate('tanggal', now()->toDateString())
        ->get();

        if ($menus->isEmpty()) {
            return [
                'menu' => [],
                'total' => [],
                'validasi' => [],
                'kebutuhan' => []
            ];
        }

        // =========================
        // 5. Total Nutrisi
        // =========================
        $total = [
            'kalori' => 0,
            'protein' => 0,
            'lemak' => 0,
            'karbohidrat' => 0,
            'gula' => 0,
            'natrium' => 0,
            'serat' => 0,
        ];

        // =========================
        // 6. Grouping
        // =========================
        $hasilByWaktu = [
            'pagi' => [],
            'siang' => [],
            'malam' => []
        ];

        // =========================
        // 7. Loop Menu
        // =========================
        foreach ($menus as $menu) {

            // 🔥 FIX: pastikan konsisten
            $waktu = strtolower($menu->waktu_makan);
            $urutan = 1; // Counter urutan per waktu makan

            foreach ($menu->menuHarianDetail as $detail) {

                $resep = $detail->resepMakanan;
                if (!$resep) continue;

                $status = 'direkomendasikan';
                $catatan = [];

                // =====================
                // AKUMULASI NUTRISI
                // =====================
                if ($resep->nutrisiResep) {
                    $total['kalori'] += $resep->nutrisiResep->kalori ?? 0;
                    $total['protein'] += $resep->nutrisiResep->protein ?? 0;
                    $total['lemak'] += $resep->nutrisiResep->lemak ?? 0;
                    $total['karbohidrat'] += $resep->nutrisiResep->karbohidrat ?? 0;
                    $total['gula'] += $resep->nutrisiResep->gula ?? 0;
                    $total['natrium'] += $resep->nutrisiResep->natrium ?? 0;
                    $total['serat'] += $resep->nutrisiResep->serat ?? 0;
                }

                // =====================
                // CEK ALERGI
                // =====================
                foreach ($resep->komposisiResep as $komposisi) {
                    if (in_array($komposisi->bahan_makanan_id, $alergiBahanIds)) {
                        $status = 'terindikasi_alergi';
                        $catatan[] = 'Mengandung alergi';
                        break;
                    }
                }

                // =====================
                // HITUNG SKOR
                // =====================
                $skor = 0;

                if ($status === 'direkomendasikan' && $resep->nutrisiResep) {
                    $skor = (
                        ($resep->nutrisiResep->protein ?? 0) * 2
                        - ($resep->nutrisiResep->lemak ?? 0)
                    );
                }

                // =====================
                // SIMPAN
                // =====================
                if (isset($hasilByWaktu[$waktu])) {
                    $hasilByWaktu[$waktu][] = [
                        'resep_id' => $resep->id,              // ✅ TAMBAHAN: ID resep
                        'resep' => $resep->nama_resep,
                        'urutan' => $urutan,                   // ✅ TAMBAHAN: Urutan
                        'status' => $status,
                        'catatan' => implode(', ', $catatan),
                        'skor' => $skor,
                    ];
                    $urutan++; // Increment urutan
                }
            }
        }

        // =========================
        // 8. VALIDASI TOTAL
        // =========================
        $validasi = [];

        foreach ($aturanDiet as $aturan) {

            $nutrisi = $aturan->nutrisi;
            $nilai = $aturan->nilai;
            $tipe = $aturan->tipe;

            $aktual = $total[$nutrisi] ?? 0;

            if ($tipe === 'min' && $aktual < $nilai) {
                $validasi[] = "$nutrisi kurang ($aktual < $nilai)";
            }

            if ($tipe === 'max' && $aktual > $nilai) {
                $validasi[] = "$nutrisi berlebih ($aktual > $nilai)";
            }
        }

        // =========================
        // 9. SORTING
        // =========================
        foreach ($hasilByWaktu as $waktu => $hasil) {

            usort($hasil, function ($a, $b) {
                return $b['skor'] <=> $a['skor'];
            });

            $hasilByWaktu[$waktu] = collect($hasil)
                ->unique('resep')
                ->values()
                ->toArray();
        }

        // =========================
        // 10. KEBUTUHAN
        // =========================
        $kebutuhan = [];

        foreach ($aturanDiet as $aturan) {
            $kebutuhan[$aturan->nutrisi] = [
                'nilai' => $aturan->nilai,
                'tipe' => $aturan->tipe
            ];
        }

        // =========================
        // 11. RETURN
        // =========================
        return [
            'menu' => $hasilByWaktu,
            'total' => $total,
            'validasi' => $validasi,
            'kebutuhan' => $kebutuhan
        ];
    }
}