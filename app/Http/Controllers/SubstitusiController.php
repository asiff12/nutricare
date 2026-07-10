<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RekomendasiMenuDetail;
use App\Models\BahanSubstitusi;
use App\Models\BahanMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubstitusiController extends Controller
{
    /**
     * Tampilkan halaman untuk memilih substitusi menu
     * Menampilkan BAHAN DASAR pengganti, bukan menu
     */
    public function index(Request $request)
    {
        $pasienId = $request->query('pasien_id');
        $rekomendasiDetailId = $request->query('rekomendasi_detail_id');

        if (!$pasienId || !$rekomendasiDetailId) {
            return redirect()->back()->with('error', 'Parameter tidak lengkap');
        }

        $pasien = Pasien::findOrFail($pasienId);
        $rekomendasiDetail = RekomendasiMenuDetail::findOrFail($rekomendasiDetailId);

        // Ambil bahan yang ada di menu yang bermasalah
        $resep = $rekomendasiDetail->resepMakanan;
        $bahanDiMenu = $resep->komposisiResep()->pluck('bahan_makanan_id')->toArray();

        // Ambil bahan alergi dari pasien
        $bahanAlergi = $pasien->alergi()->pluck('bahan_makanan_id')->toArray();

        // Cari bahan yang bermasalah di menu ini
        $bahanBermasalah = array_intersect($bahanDiMenu, $bahanAlergi);

        $substitusi = [];
        
        foreach ($bahanBermasalah as $bahanId) {
            $bahan = BahanMakanan::findOrFail($bahanId);
            
            // Cari substitusi untuk bahan ini (ambil BAHAN DASAR saja, tidak menu)
            $substitusiOptions = BahanSubstitusi::where('bahan_asal_id', $bahanId)
                ->with('bahanSubstitusi')
                ->get();

            // Extract hanya bahan dasar, tanpa menu
            $bahanPengganti = $substitusiOptions->map(function ($sub) {
                return [
                    'id' => $sub->bahanSubstitusi->id,
                    'nama' => $sub->bahanSubstitusi->nama_bahan,
                    'kelompok_protein' => $sub->kelompok_protein,
                    'keterangan' => $sub->keterangan,
                ];
            })->toArray();

            if (count($bahanPengganti) > 0) {
                $substitusi[] = [
                    'bahan_asal_id' => $bahan->id,
                    'bahan_asal_nama' => $bahan->nama_bahan,
                    'options' => $bahanPengganti,
                ];
            }
        }

        return view('substitusi.index', [
            'pasien' => $pasien,
            'rekomendasiDetail' => $rekomendasiDetail,
            'resep' => $resep,
            'substitusi' => $substitusi,
        ]);
    }

    /**
     * Simpan substitusi yang dipilih
     */
    public function store(Request $request)
    {
        $request->validate([
            'rekomendasi_detail_id' => 'required|exists:rekomendasi_menu_details,id',
            'bahan_pilih' => 'required|array',
            'bahan_pilih.*' => 'exists:bahan_makanans,id',
        ]);

        $rekomendasiDetail = RekomendasiMenuDetail::findOrFail($request->rekomendasi_detail_id);

        // Ambil nama bahan dari bahan_pilih
        $bahanNames = BahanMakanan::whereIn('id', $request->bahan_pilih)
            ->pluck('nama_bahan')
            ->toArray();

        // Update status substitusi dengan menyimpan JSON array ID bahan
        $rekomendasiDetail->update([
            'is_substituted' => true,
            'substitusi_data' => json_encode($request->bahan_pilih),
            'catatan' => 'Substitusi ke bahan dasar: ' . implode(', ', $bahanNames),
        ]);

        return redirect()
            ->route('rekomendasi.show', $rekomendasiDetail->rekomendasiMenu->pasien_id)
            ->with('success', 'Substitusi berhasil disimpan: ' . implode(', ', $bahanNames));
    }

    /**
     * API: Dapatkan substitusi untuk bahan tertentu
     */
    public function getSubstitusi($bahanId)
    {
        $bahan = BahanMakanan::findOrFail($bahanId);

        $substitusi = BahanSubstitusi::where('bahan_asal_id', $bahanId)
            ->with('bahanSubstitusi')
            ->get()
            ->map(function ($sub) {
                return [
                    'id' => $sub->bahanSubstitusi->id,
                    'nama' => $sub->bahanSubstitusi->nama_bahan,
                    'kelompok_protein' => $sub->kelompok_protein,
                    'keterangan' => $sub->keterangan,
                ];
            });

        return response()->json([
            'bahan_asal' => [
                'id' => $bahan->id,
                'nama' => $bahan->nama_bahan,
            ],
            'substitusi' => $substitusi,
        ]);
    }

    /**
     * API: Dapatkan menu bermasalah untuk pasien
     */
    public function getMenuBermasalah($pasienId)
    {
        $pasien = Pasien::with(['diet_pasien.jenis_diet'])->findOrFail($pasienId);
        
        // Ambil bahan alergi pasien
        $bahanAlergiIds = $pasien->alergi()->pluck('bahan_makanan_id')->toArray();

        if (empty($bahanAlergiIds)) {
            return response()->json([
                'message' => 'Pasien tidak memiliki alergi',
                'menu_bermasalah' => [],
            ]);
        }

        // Cari menu yang mengandung bahan alergi
        $menuBermasalah = RekomendasiMenuDetail::whereHas('resepMakanan.komposisiResep', function ($query) use ($bahanAlergiIds) {
            $query->whereIn('bahan_makanan_id', $bahanAlergiIds);
        })
        ->with(['resepMakanan', 'rekomendasiMenu'])
        ->whereHas('rekomendasiMenu', function ($query) use ($pasienId) {
            $query->where('pasien_id', $pasienId);
        })
        ->where('status', '!=', 'direkomendasikan')
        ->get()
        ->map(function ($detail) {
            return [
                'id' => $detail->id,
                'menu' => $detail->resepMakanan->nama_resep,
                'waktu_makan' => $detail->waktu_makan,
                'status' => $detail->status,
            ];
        });

        return response()->json([
            'pasien' => [
                'id' => $pasien->id,
                'nama' => $pasien->nama_pasien,
            ],
            'menu_bermasalah' => $menuBermasalah,
        ]);
    }
}
