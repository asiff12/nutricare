<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\JenisDiet;
use App\Models\DietPasien;
use App\Models\Alergi;
use App\Models\BahanMakanan;
use App\Models\KebutuhanGiziPasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::with(['dietPasien.jenisDiet', 'alergi.bahanMakanan'])->get();
        return view('pasien.index', compact('pasiens'));
    }

    public function create()
    {
        $jenisDiets = JenisDiet::orderBy('nama_diet')->get();
        $bahanMakanans = BahanMakanan::orderBy('nama_bahan')->get();
        return view('pasien.create', compact('jenisDiets', 'bahanMakanans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_rm'           => 'required|unique:pasiens',
            'nama'            => 'required|string',
            'umur'            => 'required|integer',
            'tanggal_lahir'   => 'required|date',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'nama_penyakit'   => 'nullable|string',
            'jenis_diet_ids'  => 'nullable|array',
            'jenis_diet_ids.*'=> 'exists:jenis_diets,id',
            'alergi_ids'      => 'nullable|array',
            'alergi_ids.*'    => 'exists:bahan_makanans,id',
            // Kebutuhan Gizi
            'kalori'          => 'required|numeric|min:0',
            'protein'         => 'required|numeric|min:0',
            'lemak'           => 'required|numeric|min:0',
            'karbohidrat'     => 'required|numeric|min:0',
            'gula'            => 'required|numeric|min:0',
            'natrium'         => 'required|numeric|min:0',
            'serat'           => 'required|numeric|min:0',
        ]);

        $pasien = Pasien::create([
            'no_rm'         => $validated['no_rm'],
            'nama'          => $validated['nama'],
            'umur'          => $validated['umur'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'nama_penyakit' => $validated['nama_penyakit'] ?? null,
        ]);

        // Simpan diet pasien
        if (!empty($validated['jenis_diet_ids'])) {
            foreach ($validated['jenis_diet_ids'] as $dietId) {
                DietPasien::create([
                    'pasien_id'     => $pasien->id,
                    'jenis_diet_id' => $dietId,
                ]);
            }
        }

        // Simpan alergi pasien
        if (!empty($validated['alergi_ids'])) {
            foreach ($validated['alergi_ids'] as $bahanId) {
                Alergi::create([
                    'pasien_id'       => $pasien->id,
                    'bahan_makanan_id'=> $bahanId,
                ]);
            }
        }

        // Simpan kebutuhan gizi
        $giziFields = ['kalori', 'protein', 'lemak', 'karbohidrat', 'gula', 'natrium', 'serat'];
        $giziData = array_intersect_key($validated, array_flip($giziFields));
        KebutuhanGiziPasien::create(array_merge(['pasien_id' => $pasien->id], $giziData));

        return redirect('/pasien')->with('success', 'Pasien berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pasien        = Pasien::with(['dietPasien', 'alergi', 'kebutuhanGizi'])->findOrFail($id);
        $jenisDiets    = JenisDiet::orderBy('nama_diet')->get();
        $bahanMakanans = BahanMakanan::orderBy('nama_bahan')->get();
        $selectedDiets = $pasien->dietPasien->pluck('jenis_diet_id')->toArray();
        $selectedAlergi= $pasien->alergi->pluck('bahan_makanan_id')->toArray();
        return view('pasien.edit', compact('pasien', 'jenisDiets', 'bahanMakanans', 'selectedDiets', 'selectedAlergi'));
    }

    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $validated = $request->validate([
            'no_rm'           => 'required|unique:pasiens,no_rm,' . $id,
            'nama'            => 'required|string',
            'umur'            => 'required|integer',
            'tanggal_lahir'   => 'required|date',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'nama_penyakit'   => 'nullable|string',
            'jenis_diet_ids'  => 'nullable|array',
            'jenis_diet_ids.*'=> 'exists:jenis_diets,id',
            'alergi_ids'      => 'nullable|array',
            'alergi_ids.*'    => 'exists:bahan_makanans,id',
            // Kebutuhan Gizi
            'kalori'          => 'required|numeric|min:0',
            'protein'         => 'required|numeric|min:0',
            'lemak'           => 'required|numeric|min:0',
            'karbohidrat'     => 'required|numeric|min:0',
            'gula'            => 'required|numeric|min:0',
            'natrium'         => 'required|numeric|min:0',
            'serat'           => 'required|numeric|min:0',
        ]);

        $pasien->update([
            'no_rm'         => $validated['no_rm'],
            'nama'          => $validated['nama'],
            'umur'          => $validated['umur'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'nama_penyakit' => $validated['nama_penyakit'] ?? null,
        ]);

        // Sync diet pasien
        DietPasien::where('pasien_id', $pasien->id)->delete();
        if (!empty($validated['jenis_diet_ids'])) {
            foreach ($validated['jenis_diet_ids'] as $dietId) {
                DietPasien::create([
                    'pasien_id'     => $pasien->id,
                    'jenis_diet_id' => $dietId,
                ]);
            }
        }

        // Sync alergi pasien
        Alergi::where('pasien_id', $pasien->id)->delete();
        if (!empty($validated['alergi_ids'])) {
            foreach ($validated['alergi_ids'] as $bahanId) {
                Alergi::create([
                    'pasien_id'       => $pasien->id,
                    'bahan_makanan_id'=> $bahanId,
                ]);
            }
        }

        // Upsert kebutuhan gizi
        $giziFields = ['kalori', 'protein', 'lemak', 'karbohidrat', 'gula', 'natrium', 'serat'];
        $giziData = array_intersect_key($validated, array_flip($giziFields));
        KebutuhanGiziPasien::updateOrCreate(
            ['pasien_id' => $pasien->id],
            $giziData
        );

        return redirect('/pasien')->with('success', 'Pasien berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pasien::findOrFail($id)->delete();
        return redirect('/pasien')->with('success', 'Pasien berhasil dihapus');
    }
}
