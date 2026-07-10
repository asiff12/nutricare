@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="page-title">Data Pasien</h1>
            <div class="flex items-center gap-3">
                <a href="/pasien/import" class="btn-secondary">
                    Import Excel
                </a>
                <a href="/pasien/create" class="btn-primary">
                    + Tambah Pasien
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="card overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No RM</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Umur</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Lahir</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Kelamin</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Diet</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Penyakit</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Alergi</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($pasiens as $pasien)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $pasien->no_rm }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $pasien->nama }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $pasien->umur }} tahun</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $pasien->tanggal_lahir->format('d-m-Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $pasien->jenis_kelamin }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if($pasien->dietPasien->isNotEmpty())
                                    @foreach($pasien->dietPasien as $diet)
                                        <span class="inline-block px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-semibold mr-1 mb-1">
                                            {{ $diet->jenisDiet->nama_diet ?? '-' }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ $pasien->nama_penyakit ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($pasien->alergi->isNotEmpty())
                                    @foreach($pasien->alergi as $alergiItem)
                                        <span class="inline-block px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-semibold mr-1 mb-1">
                                            {{ $alergiItem->bahanMakanan->nama_bahan ?? '-' }}
                                        </span>
                                    @endforeach
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="/pasien/{{ $pasien->id }}/edit" class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-3">
                                    Edit
                                </a>
                                <form method="POST" action="/pasien/{{ $pasien->id }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data pasien
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
