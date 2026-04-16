<?php

namespace App\Http\Controllers;

use App\Models\RekomendasiMenu;
use App\Models\BahanMakanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KebutuhanDapurController extends Controller
{
    /**
     * Tampilkan kebutuhan bahan dapur dengan filter waktu makan
     */
    public function index(Request $request)
    {
        // =========================
        // 1. AMBIL PARAMETER FILTER
        // =========================
        $waktuMakanFilter = $request->get('waktu_makan', 'semua');
        $waktuMakanList = ['pagi', 'siang', 'malam'];
        
        // Validasi filter
        if (!in_array($waktuMakanFilter, array_merge($waktuMakanList, ['semua']))) {
            $waktuMakanFilter = 'semua';
        }

        // =========================
        // 2. AMBIL REKOMENDASI TERBARU
        // =========================
        $rekomendasiTerbaru = RekomendasiMenu::whereNotNull('status')
            ->latest('tanggal_generate')
            ->latest('created_at')
            ->get()
            ->unique('pasien_id')
            ->pluck('id')
            ->toArray();

        // Jika tidak ada rekomendasi sama sekali
        if (empty($rekomendasiTerbaru)) {
            return view('kebutuhan-dapur.index', [
                'kebutuhanBahan' => [],
                'produksiMenu' => [],
                'totalPerSatuan' => [
                    'gram' => 0,
                    'ml' => 0,
                    'pcs' => 0,
                    'porsi' => 0,
                ],
                'jumlahBahan' => 0,
                'jumlahMenu' => 0,
                'tanggal' => now()->toDateString(),
                'waktuMakanFilter' => $waktuMakanFilter,
                'waktuMakanList' => $waktuMakanList,
                'pesan' => 'Belum ada rekomendasi menu'
            ]);
        }

        // =========================
        // 3. QUERY 1: KEBUTUHAN BAHAN (GROUP BY BAHAN SAJA - EXCLUDE ISSUES & ALERGI)
        // =========================
        $queryBahan = DB::table('rekomendasi_menu_details')
            ->join('komposisi_reseps', 'rekomendasi_menu_details.resep_makanan_id', '=', 'komposisi_reseps.resep_makanan_id')
            ->join('bahan_makanans', 'komposisi_reseps.bahan_makanan_id', '=', 'bahan_makanans.id')
            ->leftJoin('rekomendasi_menu_issues', function ($join) {
                $join->on('rekomendasi_menu_details.id', '=', 'rekomendasi_menu_issues.rekomendasi_menu_detail_id')
                     ->where(function ($subquery) {
                         $subquery->where('rekomendasi_menu_issues.status', 'pending')
                                  ->orWhere('rekomendasi_menu_issues.jenis_masalah', 'alergi');
                     });
            })
            ->whereIn('rekomendasi_menu_details.rekomendasi_menu_id', $rekomendasiTerbaru)
            ->where('rekomendasi_menu_details.status', '!=', 'alergi') // Exclude menu alergi
            ->whereIn('rekomendasi_menu_details.kategori_masak', ['normal', 'rendah_gula', 'rendah_garam', 'rendah_lemak'])
            ->whereNull('rekomendasi_menu_issues.id'); // Exclude yang memiliki pending issue atau alergi

        // Filter berdasarkan waktu_makan jika tidak dipilih "semua"
        if ($waktuMakanFilter !== 'semua') {
            $queryBahan->where('rekomendasi_menu_details.waktu_makan', $waktuMakanFilter);
        }

        $kebutuhanBahan = $queryBahan
            ->select(
                'bahan_makanans.id',
                'bahan_makanans.nama_bahan',
                DB::raw('SUM(komposisi_reseps.jumlah) as total_jumlah'),
                'komposisi_reseps.satuan'
            )
            ->groupBy('bahan_makanans.id', 'bahan_makanans.nama_bahan', 'komposisi_reseps.satuan')
            ->orderBy('bahan_makanans.nama_bahan')
            ->get();

        // =========================
        // 4. QUERY 2: PRODUKSI MENU (GROUP BY RESEP + KATEGORI MASAK - EXCLUDE ISSUES & ALERGI)
        // =========================
        $queryMenu = DB::table('rekomendasi_menu_details')
            ->join('resep_makanans', 'rekomendasi_menu_details.resep_makanan_id', '=', 'resep_makanans.id')
            ->leftJoin('rekomendasi_menu_issues', function ($join) {
                $join->on('rekomendasi_menu_details.id', '=', 'rekomendasi_menu_issues.rekomendasi_menu_detail_id')
                     ->where(function ($subquery) {
                         $subquery->where('rekomendasi_menu_issues.status', 'pending')
                                  ->orWhere('rekomendasi_menu_issues.jenis_masalah', 'alergi');
                     });
            })
            ->whereIn('rekomendasi_menu_details.rekomendasi_menu_id', $rekomendasiTerbaru)
            ->where('rekomendasi_menu_details.status', '!=', 'alergi') // Exclude menu alergi
            ->whereIn('rekomendasi_menu_details.kategori_masak', ['normal', 'rendah_gula', 'rendah_garam', 'rendah_lemak'])
            ->whereNull('rekomendasi_menu_issues.id'); // Exclude yang memiliki pending issue atau alergi

        // Filter berdasarkan waktu_makan jika tidak dipilih "semua"
        if ($waktuMakanFilter !== 'semua') {
            $queryMenu->where('rekomendasi_menu_details.waktu_makan', $waktuMakanFilter);
        }

        $produksiMenu = $queryMenu
            ->select(
                'resep_makanans.id',
                'resep_makanans.nama_resep',
                'rekomendasi_menu_details.kategori_masak',
                'rekomendasi_menu_details.waktu_makan',
                DB::raw('COUNT(rekomendasi_menu_details.id) as jumlah_porsi')
            )
            ->groupBy('resep_makanans.id', 'resep_makanans.nama_resep', 'rekomendasi_menu_details.kategori_masak', 'rekomendasi_menu_details.waktu_makan')
            ->orderBy('resep_makanans.nama_resep')
            ->orderBy('rekomendasi_menu_details.kategori_masak')
            ->get();

        // =========================
        // 5. FORMAT BAHAN UNTUK VIEW
        // =========================
        $bahanFormatted = [];
        $totalPerSatuan = [
            'gram' => 0,
            'ml' => 0,
            'pcs' => 0,
            'porsi' => 0,
        ];
        
        foreach ($kebutuhanBahan as $bahan) {
            $satuan = $bahan->satuan ?? 'gram';
            
            $bahanFormatted[] = [
                'id' => $bahan->id,
                'nama' => $bahan->nama_bahan,
                'jumlah' => $bahan->total_jumlah,
                'satuan' => $satuan,
            ];
            
            // Akumulasi per satuan
            if (array_key_exists($satuan, $totalPerSatuan)) {
                $totalPerSatuan[$satuan] += $bahan->total_jumlah;
            }
        }

        // =========================
        // 6. FORMAT MENU UNTUK VIEW
        // =========================
        $menuFormatted = [];
        foreach ($produksiMenu as $menu) {
            $menuFormatted[] = [
                'nama_resep' => $menu->nama_resep,
                'kategori_masak' => $menu->kategori_masak,
                'waktu_makan' => $menu->waktu_makan,
                'jumlah_porsi' => $menu->jumlah_porsi,
            ];
        }

        return view('kebutuhan-dapur.index', [
            'kebutuhanBahan' => $bahanFormatted,
            'produksiMenu' => $menuFormatted,
            'totalPerSatuan' => $totalPerSatuan,
            'tanggal' => now()->toDateString(),
            'waktuMakanFilter' => $waktuMakanFilter,
            'waktuMakanList' => $waktuMakanList,
            'jumlahBahan' => count($bahanFormatted),
            'jumlahMenu' => count($menuFormatted),
            'jumlahRecipe' => count($rekomendasiTerbaru),
        ]);
    }
}
