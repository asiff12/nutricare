@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Jenis Diet Pasien</h1>
            <a href="/diet-pasien/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                + Tambah Diet
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="mb-4 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded-lg">
                {{ session('warning') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No RM</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Pasien</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Diet</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($dietPasiens as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $item->pasien->no_rm }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ $item->pasien->nama }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-semibold">
                                    {{ $item->jenisDiet->nama_diet }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="/diet-pasien/{{ $item->id }}/edit" class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-3">
                                    Edit
                                </a>
                                <form method="POST" action="/diet-pasien/{{ $item->id }}" style="display:inline;">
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
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data diet pasien
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
