<?php

namespace App\Http\Controllers;

use App\Models\DietPasien;
use App\Models\Pasien;
use App\Models\JenisDiet;
use Illuminate\Http\Request;

class DietPasienController extends Controller
{
    public function index()
    {
        $dietPasiens = DietPasien::with('pasien', 'jenisDiet')->get();
        return view('diet-pasien.index', compact('dietPasiens'));
    }

    public function create()
    {
        $pasiens = Pasien::all();
        $jenisDiets = JenisDiet::all();
        return view('diet-pasien.create', compact('pasiens', 'jenisDiets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'jenis_diet_id' => 'required|exists:jenis_diets,id',
        ]);

        // Prevent duplicate
        $exists = DietPasien::where('pasien_id', $validated['pasien_id'])
            ->where('jenis_diet_id', $validated['jenis_diet_id'])
            ->first();

        if ($exists) {
            return redirect('/diet-pasien')->with('warning', 'Diet pasien sudah ada');
        }

        DietPasien::create($validated);

        return redirect('/diet-pasien')->with('success', 'Diet pasien berhasil ditambahkan');
    }

    public function edit($id)
    {
        $dietPasien = DietPasien::findOrFail($id);
        $pasiens = Pasien::all();
        $jenisDiets = JenisDiet::all();
        return view('diet-pasien.edit', compact('dietPasien', 'pasiens', 'jenisDiets'));
    }

    public function update(Request $request, $id)
    {
        $dietPasien = DietPasien::findOrFail($id);

        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'jenis_diet_id' => 'required|exists:jenis_diets,id',
        ]);

        $dietPasien->update($validated);

        return redirect('/diet-pasien')->with('success', 'Diet pasien berhasil diperbarui');
    }

    public function destroy($id)
    {
        DietPasien::findOrFail($id)->delete();
        return redirect('/diet-pasien')->with('success', 'Diet pasien berhasil dihapus');
    }
}
