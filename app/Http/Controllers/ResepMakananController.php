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
            'nama_resep' => 'required|string',
            'kategori_makanan' => 'required|string',
            'cara_memasak' => 'required|in:boiling,steaming,stewing,braising,grilling,sauteing,frying',
            'status_aktif' => 'required|in:aktif,nonaktif',
        ]);

        $resep = ResepMakanan::create($validated);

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
        $resep = ResepMakanan::with('komposisiResep')->findOrFail($id);
        $bahans = BahanMakanan::all();
        return view('resep.edit', compact('resep', 'bahans'));
    }

    public function update(Request $request, $id)
    {
        $resep = ResepMakanan::findOrFail($id);

        $validated = $request->validate([
            'nama_resep' => 'required|string',
            'kategori_makanan' => 'required|string',
            'cara_memasak' => 'required|in:boiling,steaming,stewing,braising,grilling,sauteing,frying',
            'status_aktif' => 'required|in:aktif,nonaktif',
        ]);

        $resep->update($validated);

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
