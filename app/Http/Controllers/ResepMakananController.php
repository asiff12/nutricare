<?php

namespace App\Http\Controllers;

use App\Models\ResepMakanan;
use App\Models\BahanMakanan;
use App\Models\KomposisiResep;
use Illuminate\Http\Request;

class ResepMakananController extends Controller
{
    public function index()
    {
        $reseps = ResepMakanan::with('komposisiResep')->get();
        return view('resep.index', compact('reseps'));
    }

    public function create()
    {
        $bahans = BahanMakanan::all();
        return view('resep.create', compact('bahans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_resep'       => 'required|string',
            'kategori_makanan' => 'required|in:karbohidrat,lauk hewani,lauk nabati,sayur,snack',
            'cara_memasak'     => 'required|in:boiling,steaming,stewing,braising,grilling,sauteing,frying',
            'status_aktif'     => 'required|in:aktif,nonaktif',
            'nomor_menu'       => 'required|array',
            'nomor_menu.*'     => 'required|integer|min:1|max:11',
            'waktu_makan'      => 'required|array',
            'waktu_makan.*'    => 'required|in:pagi,siang,sore',
        ]);

        $resep = ResepMakanan::create($request->except(['nomor_menu', 'waktu_makan', 'bahan', 'jumlah', 'satuan']));

        // Tambah jadwal resep
        if ($request->has('nomor_menu')) {
            foreach ($request->nomor_menu as $index => $nm) {
                if ($nm && $request->waktu_makan[$index]) {
                    \App\Models\ResepJadwal::create([
                        'resep_makanan_id' => $resep->id,
                        'nomor_menu' => $nm,
                        'waktu_makan' => $request->waktu_makan[$index],
                    ]);
                }
            }
        }

        // Tambah komposisi resep jika ada
        if ($request->has('bahan')) {
            foreach ($request->bahan as $index => $bahan_id) {
                if ($bahan_id && $request->jumlah[$index] && $request->satuan[$index]) {
                    KomposisiResep::create([
                        'resep_makanan_id' => $resep->id,
                        'bahan_makanan_id' => $bahan_id,
                        'jumlah' => $request->jumlah[$index],
                        'satuan' => $request->satuan[$index],
                    ]);
                }
            }
        }

        return redirect('/resep')->with('success', 'Resep berhasil ditambahkan');
    }

    public function edit($id)
    {
        $resep = ResepMakanan::with(['komposisiResep', 'resepJadwals'])->findOrFail($id);
        $bahans = BahanMakanan::all();
        return view('resep.edit', compact('resep', 'bahans'));
    }

    public function update(Request $request, $id)
    {
        $resep = ResepMakanan::findOrFail($id);

        $validated = $request->validate([
            'nama_resep'       => 'required|string',
            'kategori_makanan' => 'required|in:karbohidrat,lauk hewani,lauk nabati,sayur,snack',
            'cara_memasak'     => 'required|in:boiling,steaming,stewing,braising,grilling,sauteing,frying',
            'status_aktif'     => 'required|in:aktif,nonaktif',
            'nomor_menu'       => 'required|array',
            'nomor_menu.*'     => 'required|integer|min:1|max:11',
            'waktu_makan'      => 'required|array',
            'waktu_makan.*'    => 'required|in:pagi,siang,sore',
        ]);

        $resep->update($request->except(['nomor_menu', 'waktu_makan', 'bahan', 'jumlah', 'satuan']));

        // Update Jadwal Resep
        \App\Models\ResepJadwal::where('resep_makanan_id', $id)->delete();
        if ($request->has('nomor_menu')) {
            foreach ($request->nomor_menu as $index => $nm) {
                if ($nm && $request->waktu_makan[$index]) {
                    \App\Models\ResepJadwal::create([
                        'resep_makanan_id' => $resep->id,
                        'nomor_menu' => $nm,
                        'waktu_makan' => $request->waktu_makan[$index],
                    ]);
                }
            }
        }

        // Hapus komposisi lama
        KomposisiResep::where('resep_makanan_id', $id)->delete();

        // Tambah komposisi baru
        if ($request->has('bahan')) {
            foreach ($request->bahan as $index => $bahan_id) {
                if ($bahan_id && $request->jumlah[$index] && $request->satuan[$index]) {
                    KomposisiResep::create([
                        'resep_makanan_id' => $resep->id,
                        'bahan_makanan_id' => $bahan_id,
                        'jumlah' => $request->jumlah[$index],
                        'satuan' => $request->satuan[$index],
                    ]);
                }
            }
        }

        return redirect('/resep')->with('success', 'Resep berhasil diperbarui');
    }

    public function destroy($id)
    {
        ResepMakanan::findOrFail($id)->delete();
        return redirect('/resep')->with('success', 'Resep berhasil dihapus');
    }
}
