@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Preview Hasil Import</h1>
        <div class="flex gap-2">
            <a href="/pasien/import" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 font-semibold">← Kembali</a>
            @if(!empty($validRows))
                <form action="/pasien/import/confirm" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="import_key" value="{{ $importKey }}">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">
                        Konfirmasi & Simpan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="bg-white border rounded p-3 mb-4 text-sm text-gray-700">
        <span class="font-semibold">Valid:</span> {{ count($validRows ?? []) }} baris
        <span class="ml-4 font-semibold">Error:</span> {{ count($errors ?? []) }} baris
    </div>

    @if(!empty($errors))
        <div class="bg-red-50 border border-red-200 p-4 rounded mb-4">
            <p class="text-red-800 font-semibold">Ditemukan error pada beberapa baris.</p>
        </div>

        <div class="bg-white rounded shadow overflow-hidden mb-6">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="text-left p-4">Row</th>
                        <th class="text-left p-4">no_rm</th>
                        <th class="text-left p-4">Error</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($errors as $err)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4 font-semibold">{{ $err['row'] }}</td>
                            <td class="p-4">{{ $err['no_rm'] }}</td>
                            <td class="p-4">
                                <ul class="list-disc pl-5 text-sm text-red-600">
                                    @foreach($err['errors'] as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if(!empty($validRows))
        <div class="mt-2">
            <h2 class="text-lg font-semibold mb-2">Data Valid (Preview)</h2>
            <div class="bg-white rounded shadow overflow-auto" style="max-height: 60vh;">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 border-b sticky top-0">
                            <th class="text-left p-3">Row</th>
                            <th class="text-left p-3">no_rm</th>
                            <th class="text-left p-3">nama</th>
                            <th class="text-left p-3">umur</th>
                            <th class="text-left p-3">tanggal_lahir</th>
                            <th class="text-left p-3">jenis_kelamin</th>
                            <th class="text-left p-3">penyakit</th>
                            <th class="text-left p-3">diet</th>
                            <th class="text-left p-3">alergi</th>
                            <th class="text-left p-3">kalori</th>
                            <th class="text-left p-3">protein</th>
                            <th class="text-left p-3">lemak</th>
                            <th class="text-left p-3">karbo</th>
                            <th class="text-left p-3">gula</th>
                            <th class="text-left p-3">natrium</th>
                            <th class="text-left p-3">serat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($validRows as $row)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $row['row'] }}</td>
                                <td class="p-3">{{ $row['no_rm'] }}</td>
                                <td class="p-3">{{ $row['nama'] }}</td>
                                <td class="p-3">{{ $row['umur'] }}</td>
                                <td class="p-3">{{ $row['tanggal_lahir'] }}</td>
                                <td class="p-3">{{ $row['jenis_kelamin'] }}</td>
                                <td class="p-3">{{ $row['penyakit'] ?? '-' }}</td>
                                <td class="p-3">{{ empty($row['diet_names']) ? '-' : implode(', ', $row['diet_names']) }}</td>
                                <td class="p-3">
                                    {{ empty($row['alergi_names']) ? '-' : implode(', ', $row['alergi_names']) }}
                                </td>
                                <td class="p-3">{{ $row['kalori'] ?? 0 }}</td>
                                <td class="p-3">{{ $row['protein'] ?? 0 }}</td>
                                <td class="p-3">{{ $row['lemak'] ?? 0 }}</td>
                                <td class="p-3">{{ $row['karbohidrat'] ?? 0 }}</td>
                                <td class="p-3">{{ $row['gula'] ?? 0 }}</td>
                                <td class="p-3">{{ $row['natrium'] ?? 0 }}</td>
                                <td class="p-3">{{ $row['serat'] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

