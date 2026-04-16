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
        $filterStatus = in_array($status, ['pending', 'resolved', 'all']) ? $status : 'pending';

        // Query masalah menu
        $query = RekomendasiMenuIssue::with([
            'rekomendasiMenuDetail.resepMakanan',
            'rekomendasiMenuDetail.rekomendasiMenu',
            'pasien'
        ]);

        // Filter status
        if ($filterStatus !== 'all') {
            $query->where('status', $filterStatus);
        }

        $issues = $query->orderBy('status', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('rekomendasi-menu-issues.index', [
            'issues' => $issues,
            'filterStatus' => $filterStatus,
            'totalPending' => RekomendasiMenuIssue::where('status', 'pending')->count(),
            'totalResolved' => RekomendasiMenuIssue::where('status', 'resolved')->count(),
        ]);
    }

    /**
     * Halaman untuk menentukan substitusi manual
     */
    public function selectSubstitution($issueId)
    {
        $issue = RekomendasiMenuIssue::with([
            'rekomendasiMenuDetail.resepMakanan',
            'rekomendasiMenuDetail.rekomendasiMenu',
            'pasien'
        ])->findOrFail($issueId);

        $menuDetail = $issue->rekomendasiMenuDetail;
        $resepAsli = $menuDetail->resepMakanan;
        $pasien = $issue->pasien;
        
        // Ambil resep alternatif berdasarkan jenis resep
        $resepAlternatif = ResepMakanan::where('jenis', $resepAsli->jenis)
            ->where('id', '!=', $resepAsli->id)
            ->where('status_aktif', true)
            ->orderBy('nama_resep')
            ->get();

        // Tentukan kategori_masak yang disarankan berdasarkan diet pasien
        $suggestedKategori = 'normal';
        $dietPasien = \App\Models\DietPasien::where('pasien_id', $pasien->id)->first();
        if ($dietPasien) {
            $suggestedKategori = $this->determineSuggestedKategori($dietPasien, $resepAsli);
        }

        return view('rekomendasi-menu-issues.select-substitution', [
            'issue' => $issue,
            'resepAsli' => $resepAsli,
            'resepAlternatif' => $resepAlternatif,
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

        // Prioritas mapping: gula > natrium > lemak
        $priorityOrder = ['gula', 'natrium', 'lemak'];

        foreach ($priorityOrder as $nutrisiPriority) {
            $aturan = $aturanDietMax->firstWhere('nutrisi', $nutrisiPriority);

            if ($aturan) {
                if ($nutrisiPriority === 'gula') {
                    return 'rendah_gula';
                } elseif ($nutrisiPriority === 'natrium') {
                    return 'rendah_garam';
                } elseif ($nutrisiPriority === 'lemak') {
                    return 'rendah_lemak';
                }
            }
        }

        return 'normal';
    }

    /**
     * Simpan substitusi yang dipilih oleh ahli gizi
     */
    public function storeSubstitution(Request $request, $issueId)
    {
        $validated = $request->validate([
            'resep_makanan_id' => 'required|exists:resep_makanans,id',
            'kategori_masak' => 'required|in:normal,rendah_gula,rendah_garam,rendah_lemak',
            'catatan_ahli_gizi' => 'nullable|string',
        ]);

        $issue = RekomendasiMenuIssue::findOrFail($issueId);
        $menuDetail = $issue->rekomendasiMenuDetail;
        $resepAslId = $menuDetail->resep_makanan_id;

        // Update menu detail dengan resep substitusi
        $menuDetail->update([
            'resep_original_id' => $resepAslId,
            'resep_makanan_id' => $validated['resep_makanan_id'],
            'is_substituted' => true,
            'kategori_masak' => $validated['kategori_masak'],
            'catatan' => "Substitusi manual oleh ahli gizi dari '{$menuDetail->resepMakanan->nama_resep}' ke '" . 
                         ResepMakanan::find($validated['resep_makanan_id'])->nama_resep . "'",
        ]);

        // Update issue status menjadi resolved
        $issue->update([
            'status' => 'resolved',
            'catatan_ahli_gizi' => $validated['catatan_ahli_gizi'] ?? 'Substitusi diterima',
        ]);

        return redirect('/rekomendasi-menu-issues')->with('success', 'Substitusi menu berhasil disimpan');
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
}
