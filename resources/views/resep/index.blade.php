@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Data Resep</h1>
            <a href="/resep/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                + Tambah Resep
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
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Resep</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kategori</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Cara Memasak</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Bahan</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($reseps as $resep)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ $resep->nama_resep }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $resep->kategori_makanan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ ucfirst($resep->cara_memasak) }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-white text-xs font-semibold {{ $resep->status_aktif === 'aktif' ? 'bg-green-600' : 'bg-red-600' }}">
                                    {{ ucfirst($resep->status_aktif) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ $resep->komposisiResep->count() }} bahan
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="/resep/{{ $resep->id }}/edit" class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-3">
                                    Edit
                                </a>
                                <form method="POST" action="/resep/{{ $resep->id }}" style="display:inline;">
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
                                Tidak ada data resep
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
