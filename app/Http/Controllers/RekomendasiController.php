<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RekomendasiMenu;
use App\Models\RekomendasiMenuDetail;
use App\Models\RekomendasiMenuIssue;
use App\Models\DietPasien;
use App\Models\JenisDiet;
use App\Models\Alergi;
use App\Models\ResepMakanan;
use App\Services\GenerateRekomendasiService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RekomendasiController extends Controller
{
    protected $service;

    /**
     * Inject service
     */

    public function index()
    {
        $pasiens = \App\Models\Pasien::with([
            'rekomendasiMenu' => function($q) {
                $q->latest()->with([
                    'rekomendasiMenuDetails.resepMakanan',
                    'rekomendasiMenuDetails.resepOriginal',
                ]);
            },
            'dietPasien.jenisDiet',
            'alergi',
        ])->get();

        return view('rekomendasi.index', compact('pasiens'));
    }
    public function __construct(GenerateRekomendasiService $service)
    {
        $this->service = $service;
    }

    /**
     * Halaman rekomendasi berdasarkan pasien
     */
    public function show($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);
        
        // Ambil rekomendasi terbaru (jika ada)
        $rekomendasi = RekomendasiMenu::where('pasien_id', $pasienId)->latest()->first();
        
        // Jika belum ada atau generate ulang, jalankan generate dan simpan
        if (!$rekomendasi) {
            $this->generateAndSave($pasienId);
            $rekomendasi = RekomendasiMenu::where('pasien_id', $pasienId)->latest()->first();
        }
        
        // Ambil data untuk view
        $catatan = json_decode($rekomendasi->catatan, true);
        $data = $catatan['menu'] ?? [];
        $total = $catatan['total_nutrisi'] ?? [];
        $validasi = $catatan['validasi'] ?? [];
        
        // Ambil kebutuhan gizi
        $kebutuhan = [];
        $dietPasien = \App\Models\DietPasien::where('pasien_id', $pasienId)->first();
        if ($dietPasien) {
            $aturanDiet = \App\Models\AturanDiet::where('diet_id', $dietPasien->jenis_diet_id)->get();
            foreach ($aturanDiet as $aturan) {
                $kebutuhan[$aturan->nutrisi] = [
                    'nilai' => $aturan->nilai,
                    'tipe' => $aturan->tipe
                ];
            }
        }

        // Ambil detail menu dengan info substitusi dan jenis resep
        $rekomendasiDetails = RekomendasiMenuDetail::where('rekomendasi_menu_id', $rekomendasi->id)
            ->with(['resepMakanan', 'resepOriginal'])
            ->get()
            ->groupBy('waktu_makan');

        return view('rekomendasi-detail', compact('data', 'total', 'validasi', 'kebutuhan', 'pasien', 'rekomendasi', 'rekomendasiDetails'));
    }

    /**
     * Generate dan simpan rekomendasi ke database
     */
    private function generateAndSave($pasienId)
    {
        // Jalankan service
        $result = $this->service->handle($pasienId);
        
        $data = $result['menu'] ?? [];
        $total = $result['total'] ?? [];
        $validasi = $result['validasi'] ?? [];
        $kebutuhan = $result['kebutuhan'] ?? [];

        // 1. Simpan/update header ke rekomendasi_menus
        $rekomendasi = RekomendasiMenu::updateOrCreate(
            ['pasien_id' => $pasienId],
            [
                'status' => 'selesai',
                'skor' => collect($total)->average() ?? 0,
                'tanggal_generate' => now()->toDateString(),
                'catatan' => json_encode([
                    'total_nutrisi' => $total,
                    'validasi' => $validasi,
                    'menu' => $data,
                ])
            ]
        );

        // 2. Hapus data lama di detail (agar tidak duplikasi)
        $rekomendasi->rekomendasiMenuDetails()->delete();

        // 3. Ambil data pasien untuk substitusi
        $dietPasien = DietPasien::where('pasien_id', $pasienId)->first();
        $alergiBahanIds = Alergi::where('pasien_id', $pasienId)
            ->pluck('bahan_makanan_id')
            ->toArray();

        // 4. Simpan detail dari hasil service (TANPA substitusi otomatis - hanya tandai masalah)
        if (!empty($data)) {
            foreach ($data as $waktuMakan => $menuList) {
                foreach ($menuList as $menu) {
                    $resepId = $menu['resep_id'];
                    $catatan = $menu['catatan'] ?? null;
                    $status = $menu['status'];

                    // Tentukan kategori_masak berdasarkan aturan diet pasien
                    $resepMakanan = ResepMakanan::find($resepId);
                    $kategoriMasak = $this->determineKategoriMasak($dietPasien, $resepMakanan);

                    // Simpan detail menu (tidak ada substitusi otomatis)
                    $detail = $rekomendasi->rekomendasiMenuDetails()->create([
                        'resep_makanan_id' => $resepId,
                        'resep_original_id' => null, // Tidak ada substitusi otomatis
                        'is_substituted' => false,
                        'waktu_makan' => $waktuMakan,
                        'kategori_masak' => $kategoriMasak, // Set berdasarkan aturan diet
                        'urutan_resep' => $menu['urutan'] ?? 1,
                        'status' => $status,
                        'skor' => $menu['skor'] ?? 0,
                        'catatan' => $catatan,
                    ]);

                    // BUAT ISSUE ENTRY jika ada masalah
                    if (strtolower($status) === 'terindikasi_alergi') {
                        RekomendasiMenuIssue::create([
                            'rekomendasi_menu_detail_id' => $detail->id,
                            'pasien_id' => $pasienId,
                            'jenis_masalah' => 'alergi',
                            'deskripsi' => "Menu ini mengandung alergen untuk pasien",
                            'aksi' => 'manual_substitusi',
                            'status' => 'pending',
                            'catatan_ahli_gizi' => 'Perlu substitusi manual oleh ahli gizi',
                        ]);
                    } elseif (strtolower($status) === 'tidak_sesuai_diet') {
                        RekomendasiMenuIssue::create([
                            'rekomendasi_menu_detail_id' => $detail->id,
                            'pasien_id' => $pasienId,
                            'jenis_masalah' => 'tidak_sesuai_diet',
                            'deskripsi' => "Menu ini tidak sesuai dengan aturan diet pasien",
                            'aksi' => 'manual_substitusi',
                            'status' => 'pending',
                            'catatan_ahli_gizi' => 'Perlu substitusi manual oleh ahli gizi',
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Tentukan kategori_masak berdasarkan aturan diet pasien
     * 
     * PENTING: Kategori masak HANYA untuk jenis='lauk'
     * Untuk jenis lain (karbo/sayur/buah) → 'normal'
     * 
     * Aturan:
     * 1. Jika jenis != 'lauk' → return 'normal'
     * 2. Ambil aturan_diet dengan tipe='max' untuk diet pasien
     * 3. Prioritas: gula > natrium > lemak
     * 4. Map: gula→rendah_gula, natrium→rendah_garam, lemak→rendah_lemak
     * 5. Jika tidak ada aturan max → 'normal'
     */
    private function determineKategoriMasak($dietPasien, $resepMakanan)
    {
        // PENTING: Kategori masak HANYA untuk lauk
        if (!$resepMakanan || $resepMakanan->jenis !== 'lauk') {
            return 'normal';
        }

        // Jika tidak ada diet pasien, return normal
        if (!$dietPasien) {
            return 'normal';
        }

        // Ambil semua aturan diet dengan tipe='max' untuk diet pasien
        $aturanDietMax = \App\Models\AturanDiet::where('diet_id', $dietPasien->jenis_diet_id)
            ->where('tipe', 'max')
            ->get();

        if ($aturanDietMax->isEmpty()) {
            return 'normal';
        }

        $komposisiNames = $resepMakanan->komposisiResep->map(function($k) {
            return strtolower($k->bahanMakanan->nama_bahan);
        });

        // Prioritas mapping: gula > natrium > lemak
        $priorityOrder = ['gula', 'natrium', 'lemak'];

        foreach ($priorityOrder as $nutrisiPriority) {
            $aturan = $aturanDietMax->firstWhere('nutrisi', $nutrisiPriority);

            if ($aturan) {
                // HANYA berikan label modifikasi jika bahan masakannya BENAR-BENAR mengandung zat tersebut.
                if ($nutrisiPriority === 'gula') {
                    $hasGula = $komposisiNames->contains(function($name) { 
                        return str_contains($name, 'gula') || str_contains($name, 'kecap') || str_contains($name, 'madu') || str_contains($name, 'sirup'); 
                    });
                    if ($hasGula) return 'rendah_gula';
                } elseif ($nutrisiPriority === 'natrium') {
                    $hasGaram = $komposisiNames->contains(function($name) { 
                        return str_contains($name, 'garam') || str_contains($name, 'penyedap') || str_contains($name, 'kecap') || str_contains($name, 'saus') || str_contains($name, 'kaldu') || str_contains($name, 'micin'); 
                    });
                    if ($hasGaram) return 'rendah_garam';
                } elseif ($nutrisiPriority === 'lemak') {
                    $hasLemak = $komposisiNames->contains(function($name) { 
                        return str_contains($name, 'minyak') || str_contains($name, 'santan') || str_contains($name, 'margarin') || str_contains($name, 'mentega') || str_contains($name, 'lemak') || str_contains($name, 'keju') || str_contains($name, 'mayones'); 
                    });
                    if ($hasLemak) return 'rendah_lemak';
                }
            }
        }

        return 'normal';
    }

    /**
     * Generate ulang rekomendasi menu
     */
    public function regenerate($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);

        // Hapus rekomendasi lama untuk hari ini
        RekomendasiMenu::where('pasien_id', $pasienId)
            ->whereDate('tanggal_generate', now()->toDateString())
            ->delete();

        // Generate dan simpan ulang
        $this->generateAndSave($pasienId);

        // Redirect kembali ke halaman detail
        return redirect("/rekomendasi/{$pasienId}")
            ->with('success', 'Rekomendasi menu telah diperbarui!');
    }

    /**
     * Tampilkan detail menu rekomendasi per waktu makan
     */
    public function showMenuDetail($pasienId)
    {
        // Ambil pasien
        $pasien = Pasien::findOrFail($pasienId);
        
        // Ambil rekomendasi menu terbaru pasien ini
        $rekomendasi = RekomendasiMenu::where('pasien_id', $pasienId)
            ->latest()
            ->firstOrFail();
        
        // Ambil detail menu dengan relasi resep, grouped by waktu_makan
        $menuByWaktuMakan = $rekomendasi->rekomendasiMenuDetails()
            ->with('resepMakanan', 'resepOriginal')
            ->orderBy('waktu_makan')
            ->get()
            ->groupBy('waktu_makan');
        
        // Format untuk view
        $menuFormatted = [];
        foreach (['pagi', 'siang', 'sore'] as $waktu) {
            $menuFormatted[$waktu] = $menuByWaktuMakan->get($waktu, collect());
        }
        
        return view('rekomendasi.detail-menu', compact('rekomendasi', 'pasien', 'menuFormatted'));
    }

    /**
     * (Optional) API JSON untuk testing / future mobile
     */
    public function api($pasienId)
    {
        $data = $this->service->handle($pasienId);

        return response()->json($data);
    }

    /**
     * Analisis Semua Pasien - Generate rekomendasi untuk semua pasien sekaligus
     */
    public function analyzeAllPatients()
    {
        try {
            $pasiens = Pasien::all();
            
            if ($pasiens->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data pasien untuk dianalisis'
                ], 400);
            }

            $successCount = 0;
            $failedCount = 0;
            $errors = [];

            foreach ($pasiens as $pasien) {
                try {
                    // Hapus rekomendasi lama untuk pasien ini
                    $oldRecommendations = RekomendasiMenu::where('pasien_id', $pasien->id)->get();
                    foreach ($oldRecommendations as $old) {
                        // Hapus detail dulu
                        $old->rekomendasiMenuDetails()->delete();
                        // Hapus issues yang terkait
                        RekomendasiMenuIssue::whereIn(
                            'rekomendasi_menu_detail_id',
                            $old->rekomendasiMenuDetails()->pluck('id')
                        )->delete();
                        // Hapus header
                        $old->delete();
                    }

                    // Generate dan simpan rekomendasi baru
                    $this->generateAndSave($pasien->id);
                    $successCount++;
                } catch (\Exception $e) {
                    $failedCount++;
                    $errors[] = [
                        'pasien_id' => $pasien->id,
                        'nama_pasien' => $pasien->nama,
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Analisis semua pasien selesai",
                'summary' => [
                    'total_pasien' => $pasiens->count(),
                    'berhasil' => $successCount,
                    'gagal' => $failedCount,
                ],
                'errors' => $errors
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
