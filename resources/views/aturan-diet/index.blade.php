@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Aturan Diet</h1>
            <a href="/aturan-diet/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                + Tambah Aturan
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
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Diet</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nutrisi</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tipe</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nilai</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($aturanDiets as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ $item->diet->nama_diet }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-800 text-xs font-semibold">
                                    {{ ucfirst($item->nutrisi) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full {{ $item->tipe === 'min' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} text-xs font-semibold">
                                    {{ strtoupper($item->tipe) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ $item->nilai }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="/aturan-diet/{{ $item->id }}/edit" class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-3">
                                    Edit
                                </a>
                                <form method="POST" action="/aturan-diet/{{ $item->id }}" style="display:inline;">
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
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data aturan diet
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
