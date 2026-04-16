<?php

namespace App\Http\Controllers;

use App\Models\AturanDiet;
use App\Models\JenisDiet;
use Illuminate\Http\Request;

class AturanDietController extends Controller
{
    public function index()
    {
        $aturanDiets = AturanDiet::with('diet')->get();
        return view('aturan-diet.index', compact('aturanDiets'));
    }

    public function create()
    {
        $jenisDiets = JenisDiet::all();
        return view('aturan-diet.create', compact('jenisDiets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'diet_id' => 'required|exists:jenis_diets,id',
            'nutrisi' => 'required|string|in:kalori,protein,lemak,karbohidrat',
            'tipe' => 'required|in:min,max',
            'nilai' => 'required|numeric|min:0',
        ]);

        AturanDiet::create($validated);

        return redirect('/aturan-diet')->with('success', 'Aturan diet berhasil ditambahkan');
    }

    public function edit($id)
    {
        $aturanDiet = AturanDiet::findOrFail($id);
        $jenisDiets = JenisDiet::all();
        return view('aturan-diet.edit', compact('aturanDiet', 'jenisDiets'));
    }

    public function update(Request $request, $id)
    {
        $aturanDiet = AturanDiet::findOrFail($id);

        $validated = $request->validate([
            'diet_id' => 'required|exists:jenis_diets,id',
            'nutrisi' => 'required|string|in:kalori,protein,lemak,karbohidrat',
            'tipe' => 'required|in:min,max',
            'nilai' => 'required|numeric|min:0',
        ]);

        $aturanDiet->update($validated);

        return redirect('/aturan-diet')->with('success', 'Aturan diet berhasil diperbarui');
    }

    public function destroy($id)
    {
        AturanDiet::findOrFail($id)->delete();
        return redirect('/aturan-diet')->with('success', 'Aturan diet berhasil dihapus');
    }
}
