<?php

namespace App\Http\Controllers;

use App\Models\Alergi;
use App\Models\Pasien;
use App\Models\BahanMakanan;
use Illuminate\Http\Request;

class AlergiController extends Controller
{
    public function index()
    {
        $alergi = Alergi::with('pasien', 'bahanMakanan')->get();
        return view('alergi.index', compact('alergi'));
    }

    public function create()
    {
        $pasiens = Pasien::all();
        $bahans = BahanMakanan::all();
        return view('alergi.create', compact('pasiens', 'bahans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'bahan_makanan_id' => 'required|exists:bahan_makanans,id',
        ]);

        // Prevent duplicate
        $exists = Alergi::where('pasien_id', $validated['pasien_id'])
            ->where('bahan_makanan_id', $validated['bahan_makanan_id'])
            ->first();

        if ($exists) {
            return redirect('/alergi')->with('warning', 'Alergi sudah ada');
        }

        Alergi::create($validated);

        return redirect('/alergi')->with('success', 'Alergi berhasil ditambahkan');
    }

    public function destroy($id)
    {
        Alergi::findOrFail($id)->delete();
        return redirect('/alergi')->with('success', 'Alergi berhasil dihapus');
    }
}
