<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::all();
        return view('pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_rm' => 'required|unique:pasiens',
            'nama' => 'required|string',
            'umur' => 'required|integer',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        Pasien::create($validated);

        return redirect('/pasien')->with('success', 'Pasien berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $validated = $request->validate([
            'no_rm' => 'required|unique:pasiens,no_rm,' . $id,
            'nama' => 'required|string',
            'umur' => 'required|integer',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        $pasien->update($validated);

        return redirect('/pasien')->with('success', 'Pasien berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pasien::findOrFail($id)->delete();
        return redirect('/pasien')->with('success', 'Pasien berhasil dihapus');
    }
}
