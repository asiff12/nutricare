@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Data Pasien</h1>
            <a href="/pasien/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                + Tambah Pasien
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No RM</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Umur</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Lahir</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Kelamin</th>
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
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data pasien
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
