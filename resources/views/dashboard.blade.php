@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">Dashboard Ahli Gizi</h1>

<div class="bg-white p-6 rounded shadow">

    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left p-2">Nomor RM</th>
                <th class="text-left p-2">Nama</th>
                <th class="text-left p-2">Umur</th>
                <th class="text-left p-2">Jenis Kelamin</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pasiens as $pasien)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-2">{{ $pasien->no_rm }}</td>
                <td class="p-2">{{ $pasien->nama }}</td>
                <td class="p-2">{{ $pasien->umur }} tahun</td>
                <td class="p-2">
                    {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection