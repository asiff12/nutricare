<?php

namespace App\Http\Controllers;

use App\Models\RekomendasiMenuIssue;
use App\Models\RekomendasiMenuDetail;
use App\Models\ResepMakanan;
use App\Models\DietPasien;
use App\Models\AturanDiet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekomendasiMenuIssueController extends Controller
{
    /**
     * Tampilkan daftar masalah menu yang perlu substitusi manual
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $filterStatus = in_array($status, ['pending', 'resolved']) ? $status : 'pending';

        // Query masalah menu
        $query = RekomendasiMenuIssue::with([
            'rekomendasiMenuDetail.resepMakanan.komposisiResep.bahanMakanan.nutrisiBahan',
            'rekomendasiMenuDetail.rekomendasiMenu',
            'pasien'
        ]);

        // Filter status
        if ($filterStatus === 'resolved') {
            $query->where('status', 'resolved');
        } else {
            $query->whereIn('status', ['pending', 'perlu_penanganan']);
        }

        $issues = $query->orderBy('status', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $recommendations = [];
        foreach ($issues as $issue) {
            $recommendations[$issue->id] = $this->buildRecommendations($issue, 3);
        }

        return view('rekomendasi-menu-issues.index', [
            'issues' => $issues,
            'filterStatus' => $filterStatus,
            'recommendations' => $recommendations,
            'totalPending' => RekomendasiMenuIssue::whereIn('status', ['pending', 'perlu_penanganan'])->count(),
            'totalResolved' => RekomendasiMenuIssue::where('status', 'resolved')->count(),
        ]);
    }

    /**
     * Halaman untuk menentukan substitusi manual
     */
    public function selectSubstitution($issueId)
    {
        $issue = RekomendasiMenuIssue::with([
            'rekomendasiMenuDetail.resepMakanan.komposisiResep.bahanMakanan',
            'rekomendasiMenuDetail.rekomendasiMenu',
            'pasien'
        ])->findOrFail($issueId);

        $menuDetail = $issue->rekomendasiMenuDetail;
        $resepAsli = $menuDetail->resepMakanan;
        $pasien = $issue->pasien;
        
        // Ambil alergi pasien
        $alergiPasien = \App\Models\Alergi::where('pasien_id', $pasien->id)
            ->pluck('bahan_makanan_id')
            ->toArray();

        // Cari bahan alergi dalam resep asli
        $bahanAlergi = $resepAsli->komposisiResep()
            ->whereIn('bahan_makanan_id', $alergiPasien)
            ->with('bahanMakanan.nutrisiBahan')
            ->first();

        // Ambil opsi bahan pengganti berdasarkan jenis + kategori
        $bahanPengganti = [];
        if ($bahanAlergi && $bahanAlergi->bahanMakanan) {
            $asalJenis     = $bahanAlergi->bahanMakanan->jenis;
            $asalKategori  = $bahanAlergi->bahanMakanan->kategori;
            $excludedIds   = $this->getExcludedIds($alergiPasien, $bahanAlergi->bahanMakanan);

            if ($asalJenis === 'lauk') {
                // Cari lauk dari kategori yang sama
                $bahanPengganti = \App\Models\BahanMakanan::where('jenis', 'lauk')
                    ->where('kategori', $asalKategori)
                    ->whereNotIn('id', $excludedIds)
                    ->get()
                    ->map(fn($b) => ['id' => $b->id, 'nama' => $b->nama_bahan, 'kelompok_protein' => $b->kategori])
                    ->sortBy('nama', SORT_NATURAL | SORT_FLAG_CASE)
                    ->values()
                    ->toArray();

                // Fallback: lauk dari kategori berkebalikan (nabati <-> hewani)
                if (empty($bahanPengganti)) {
                    $fallbackKategori = $asalKategori === 'Protein Nabati' ? 'Protein Hewani' : 'Protein Nabati';
                    $bahanPengganti = \App\Models\BahanMakanan::where('jenis', 'lauk')
                        ->where('kategori', $fallbackKategori)
                        ->whereNotIn('id', $excludedIds)
                        ->get()
                        ->map(fn($b) => ['id' => $b->id, 'nama' => $b->nama_bahan, 'kelompok_protein' => $b->kategori])
                        ->sortBy('nama', SORT_NATURAL | SORT_FLAG_CASE)
                        ->values()
                        ->toArray();
                }
            } elseif ($asalJenis === 'sayur') {
                // Sayuran hanya diganti sayuran
                $bahanPengganti = \App\Models\BahanMakanan::where('jenis', 'sayur')
                    ->whereNotIn('id', $excludedIds)
                    ->get()
                    ->map(fn($b) => ['id' => $b->id, 'nama' => $b->nama_bahan, 'kelompok_protein' => $b->kategori])
                    ->sortBy('nama', SORT_NATURAL | SORT_FLAG_CASE)
                    ->values()
                    ->toArray();
            }
            // bumbu, karbohidrat, lainnya → tidak ada pengganti otomatis (perlu ahli gizi)
        }

        // Tentukan kategori_masak yang disarankan berdasarkan diet pasien
        $suggestedKategori = 'normal';
        $dietPasien = \App\Models\DietPasien::where('pasien_id', $pasien->id)->first();
        if ($dietPasien) {
            $suggestedKategori = $this->determineSuggestedKategori($dietPasien, $resepAsli);
        }

        return view('rekomendasi-menu-issues.select-substitution', [
            'issue' => $issue,
            'resepAsli' => $resepAsli,
            'bahanAlergi' => $bahanAlergi ? $bahanAlergi->bahanMakanan : null,
            'bahanPengganti' => $bahanPengganti,
            'suggestedKategori' => $suggestedKategori,
        ]);
    }

    /**
     * Tentukan kategori yang disarankan berdasarkan aturan diet pasien
     * 
     * PENTING: Kategori masak HANYA untuk jenis='lauk'
     */
    private function determineSuggestedKategori($dietPasien, $resepMakanan = null)
    {
        // Jika resep bukan lauk, return normal
        if ($resepMakanan && $resepMakanan->jenis !== 'lauk') {
            return 'normal';
        }

        $aturanDietMax = \App\Models\AturanDiet::where('diet_id', $dietPasien->jenis_diet_id)
            ->where('tipe', 'max')
            ->get();

        if ($aturanDietMax->isEmpty()) {
            return 'normal';
        }

        $komposisiNames = collect();
        if ($resepMakanan) {
            $komposisiNames = $resepMakanan->komposisiResep->map(function($k) {
                return strtolower($k->bahanMakanan->nama_bahan);
            });
        }

        // Prioritas mapping: gula > natrium > lemak
        $priorityOrder = ['gula', 'natrium', 'lemak'];

        foreach ($priorityOrder as $nutrisiPriority) {
            $aturan = $aturanDietMax->firstWhere('nutrisi', $nutrisiPriority);

            if ($aturan && $resepMakanan) {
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
     * Simpan substitusi bahan yang dipilih oleh ahli gizi
     */
    public function storeSubstitution(Request $request, $issueId)
    {
        $validated = $request->validate([
            'bahan_makanan_id' => 'required|exists:bahan_makanans,id',
            'kategori_masak' => 'required|in:normal,rendah_gula,rendah_garam,rendah_lemak',
            'catatan_ahli_gizi' => 'nullable|string',
        ]);

        $issue = RekomendasiMenuIssue::with('rekomendasiMenuDetail')
            ->findOrFail($issueId);
        $menuDetail = $issue->rekomendasiMenuDetail;

        // Ambil nama bahan dari ID yang dipilih
        $bahanNames = \App\Models\BahanMakanan::find($validated['bahan_makanan_id'])
            ->pluck('nama_bahan')
            ->toArray();

        // Ambil nama bahan yang dipilih
        $bahanPilih = \App\Models\BahanMakanan::find($validated['bahan_makanan_id']);
        
        // Update menu detail dengan bahan substitusi
        $menuDetail->update([
            'is_substituted' => true,
            'substitusi_data' => json_encode([$validated['bahan_makanan_id']]),
            'kategori_masak' => $validated['kategori_masak'],
            'catatan' => 'Substitusi ke bahan dasar: ' . ($bahanPilih ? $bahanPilih->nama_bahan : 'Tidak diketahui'),
        ]);

        // Update issue status menjadi resolved
        $issue->update([
            'status' => 'resolved',
            'catatan_ahli_gizi' => $validated['catatan_ahli_gizi'] ?? 'Substitusi diterima',
        ]);

        return redirect('/rekomendasi-menu-issues')->with('success', 'Substitusi bahan dasar berhasil disimpan');
    }

    /**
     * Auto substitusi untuk satu issue
     */
    public function autoSubstitution($issueId)
    {
        $issue = RekomendasiMenuIssue::with([
            'rekomendasiMenuDetail.resepMakanan.komposisiResep.bahanMakanan.nutrisiBahan',
            'pasien'
        ])->findOrFail($issueId);

        if ($issue->status !== 'pending' || $issue->jenis_masalah !== 'alergi') {
            return redirect('/rekomendasi-menu-issues')->with('error', 'Issue tidak memenuhi syarat auto substitusi');
        }

        $result = $this->resolveIssueAuto($issue);

        return redirect('/rekomendasi-menu-issues')->with($result['type'], $result['message']);
    }

    /**
     * Auto substitusi untuk semua issue pending alergi
     */
    public function autoGenerateAll()
    {
        $issues = RekomendasiMenuIssue::with([
            'rekomendasiMenuDetail.resepMakanan.komposisiResep.bahanMakanan.nutrisiBahan',
            'pasien'
        ])
            ->where('status', 'pending')
            ->where('jenis_masalah', 'alergi')
            ->get();

        $resolvedCount = 0;
        $needsAttentionCount = 0;

        foreach ($issues as $issue) {
            $result = $this->resolveIssueAuto($issue);

            if ($result['type'] === 'success') {
                $resolvedCount++;
            } elseif ($result['type'] === 'warning') {
                $needsAttentionCount++;
            }
        }

        return redirect('/rekomendasi-menu-issues')->with(
            'success',
            "Auto-substitusi selesai. Berhasil: {$resolvedCount}, Perlu penanganan: {$needsAttentionCount}."
        );
    }

    /**
     * Reject issue (biarkan menu asli tetap)
     */
    public function reject(Request $request, $issueId)
    {
        $validated = $request->validate([
            'alasan' => 'required|string',
        ]);

        $issue = RekomendasiMenuIssue::findOrFail($issueId);

        // Mark issue as resolved tanpa substitusi
        $issue->update([
            'status' => 'resolved',
            'catatan_ahli_gizi' => 'Ditolak - ' . $validated['alasan'],
        ]);

        return redirect('/rekomendasi-menu-issues')->with('success', 'Menu issue berhasil ditolak');
    }

    private function resolveIssueAuto(RekomendasiMenuIssue $issue): array
    {
        $menuDetail = $issue->rekomendasiMenuDetail;
        $resepAsli = $menuDetail?->resepMakanan;
        $pasien = $issue->pasien;

        if (!$menuDetail || !$resepAsli || !$pasien) {
            return $this->markNeedAttention($issue, 'Perlu penanganan ahli gizi');
        }

        $candidates = $this->getSortedCandidates($issue);
        $selected = $candidates->take(3);

        if ($selected->isEmpty()) {
            return $this->markNeedAttention($issue, 'Perlu penanganan ahli gizi');
        }

        $suggestedKategori = $this->determineSuggestedKategori(
            \App\Models\DietPasien::where('pasien_id', $pasien->id)->first(),
            $resepAsli
        );

        $substitusiIds = $selected->pluck('id')->toArray();
        $namaBahan = $selected->pluck('nama_bahan')->implode(', ');

        $menuDetail->update([
            'is_substituted' => true,
            'substitusi_data' => json_encode($substitusiIds),
            'kategori_masak' => $suggestedKategori,
            'catatan' => 'Substitusi otomatis ke bahan dasar: ' . $namaBahan,
        ]);

        $issue->update([
            'status' => 'resolved',
            'catatan_ahli_gizi' => 'Substitusi otomatis',
        ]);

        return [
            'type' => 'success',
            'message' => 'Substitusi otomatis berhasil',
        ];
    }

    private function buildRecommendations(RekomendasiMenuIssue $issue, int $limit): array
    {
        return $this->getSortedCandidates($issue)
            ->take($limit)
            ->map(function ($bahan) {
                return $bahan->nama_bahan;
            })
            ->filter()
            ->values()
            ->toArray();
    }

    private function getSortedCandidates(RekomendasiMenuIssue $issue)
    {
        $menuDetail = $issue->rekomendasiMenuDetail;
        $resepAsli  = $menuDetail?->resepMakanan;
        $pasien     = $issue->pasien;

        if (!$menuDetail || !$resepAsli || !$pasien) {
            return collect();
        }

        $alergiPasien = \App\Models\Alergi::where('pasien_id', $pasien->id)
            ->pluck('bahan_makanan_id')
            ->toArray();

        $bahanAlergi = $resepAsli->komposisiResep()
            ->whereIn('bahan_makanan_id', $alergiPasien)
            ->with('bahanMakanan.nutrisiBahan')
            ->first();

        if (!$bahanAlergi || !$bahanAlergi->bahanMakanan) {
            return collect();
        }

        $asalJenis    = $bahanAlergi->bahanMakanan->jenis;
        $asalKategori = $bahanAlergi->bahanMakanan->kategori;
        $excludedIds  = $this->getExcludedIds($alergiPasien, $bahanAlergi->bahanMakanan);

        // Hanya lauk dan sayur yang bisa disubstitusi otomatis
        if (!in_array($asalJenis, ['lauk', 'sayur'])) {
            return collect();
        }

        if ($asalJenis === 'lauk') {
            // Step 1: lauk dengan kategori persis sama
            $candidates = \App\Models\BahanMakanan::where('jenis', 'lauk')
                ->where('kategori', $asalKategori)
                ->whereNotIn('id', $excludedIds)
                ->with('nutrisiBahan')
                ->get();

            // Step 2: fallback lauk kategori serumpun (nabati <-> hewani)
            if ($candidates->isEmpty()) {
                $fallbackKategori = $asalKategori === 'Protein Nabati' ? 'Protein Hewani' : 'Protein Nabati';
                $candidates = \App\Models\BahanMakanan::where('jenis', 'lauk')
                    ->where('kategori', $fallbackKategori)
                    ->whereNotIn('id', $excludedIds)
                    ->with('nutrisiBahan')
                    ->get();
            }
        } else {
            // Sayuran: hanya diganti sayuran lain
            $candidates = \App\Models\BahanMakanan::where('jenis', 'sayur')
                ->whereNotIn('id', $excludedIds)
                ->with('nutrisiBahan')
                ->get();
        }

        return $candidates
            ->sort(function ($a, $b) {
                $proteinA = $a->nutrisiBahan->protein ?? 0;
                $proteinB = $b->nutrisiBahan->protein ?? 0;
                if ($proteinA === $proteinB) {
                    return strcasecmp($a->nama_bahan ?? '', $b->nama_bahan ?? '');
                }
                return $proteinB <=> $proteinA;
            })
            ->values();
    }

    private function markNeedAttention(RekomendasiMenuIssue $issue, string $message): array
    {
        $issue->update([
            'status' => 'perlu_penanganan',
            'catatan_ahli_gizi' => $message,
        ]);

        return [
            'type' => 'warning',
            'message' => $message,
        ];
    }

    private function getExcludedIds(array $alergiPasien, $bahanMakanan): array
    {
        $excludedIds = $alergiPasien;
        $excludedIds[] = $bahanMakanan->id;

        // Exclude induk and siblings (e.g. if allergen is Tahu, exclude Kedelai and Tempe)
        if ($bahanMakanan->bahan_induk_id) {
            $indukId = $bahanMakanan->bahan_induk_id;
            $excludedIds[] = $indukId;
            $siblings = \App\Models\BahanMakanan::where('bahan_induk_id', $indukId)->pluck('id')->toArray();
            $excludedIds = array_merge($excludedIds, $siblings);
        }

        // Exclude children (e.g. if allergen is Kedelai, exclude Tahu and Tempe)
        $children = \App\Models\BahanMakanan::where('bahan_induk_id', $bahanMakanan->id)->pluck('id')->toArray();
        $excludedIds = array_merge($excludedIds, $children);

        return array_unique($excludedIds);
    }
}
