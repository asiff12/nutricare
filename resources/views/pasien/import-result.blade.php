@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Hasil Import Pasien</h1>

    <div class="bg-green-50 border border-green-200 p-4 rounded mb-4">
        <p class="text-green-800 font-semibold">Berhasil diimpor: {{ $imported }} baris</p>
    </div>

    @if(!empty($errors))
        <div class="bg-red-50 border border-red-200 p-4 rounded mb-4">
            <p class="text-red-800 font-semibold">Gagal diimpor: {{ count($errors) }} baris</p>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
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
                                <ul class="list-disc pl-5">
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

    <div class="mt-4">
        <a href="/pasien" class="text-blue-600 hover:text-blue-800 font-semibold">← Kembali ke Pasien</a>
        <a href="/pasien/import" class="ml-4 text-blue-600 hover:text-blue-800 font-semibold">Import Lagi</a>
    </div>
</div>
@endsection
