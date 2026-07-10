@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">
    Rekomendasi Menu - {{ $pasien->nama }}
</h1>

<div class="flex justify-between items-center mb-6">
    <a href="/rekomendasi" class="text-blue-500 hover:text-blue-700">← Kembali</a>
    
    <!-- Generate Ulang Button -->
    <form action="/rekomendasi/{{ $pasien->id }}/regenerate" method="POST" class="m-0">
        @csrf
        <button type="submit" 
                class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600 text-sm"
                onclick="return confirm('Yakin ingin generate ulang? Data lama akan dihapus.')">
            Generate Ulang
        </button>
    </form>
</div>

<!-- ===================== -->
<!-- SUMMARY NUTRISI -->
<!-- ===================== -->
<div class="bg-white p-6 rounded shadow mb-6">

    <h2 class="text-lg font-bold mb-3">Total Nutrisi Harian</h2>

    <div class="grid grid-cols-2 gap-4 md:grid-cols-4 gap-2">

        <div>
            <span class="text-gray-600 text-sm">Kalori</span><br>
            <b class="text-lg">{{ $total['kalori'] ?? 0 }}</b>
        </div>

        <div>
            <span class="text-gray-600 text-sm">Protein (g)</span><br>
            @if(($total['protein'] ?? 0) < 60)
                <span class="text-red-600 font-bold text-lg">{{ $total['protein'] ?? 0 }}</span>
            @else
                <span class="text-green-600 font-bold text-lg">{{ $total['protein'] ?? 0 }}</span>
            @endif
        </div>

        <div>
            <span class="text-gray-600 text-sm">Lemak (g)</span><br>
            <b class="text-lg">{{ $total['lemak'] ?? 0 }}</b>
        </div>

        <div>
            <span class="text-gray-600 text-sm">Karbohidrat (g)</span><br>
            <b class="text-lg">{{ $total['karbohidrat'] ?? 0 }}</b>
        </div>

        <div>
            <span class="text-gray-600 text-sm">Gula (g)</span><br>
            <b class="text-lg">{{ $total['gula'] ?? 0 }}</b>
        </div>

        <div>
            <span class="text-gray-600 text-sm">Natrium (mg)</span><br>
            <b class="text-lg">{{ $total['natrium'] ?? 0 }}</b>
        </div>

        <div>
            <span class="text-gray-600 text-sm">Serat (g)</span><br>
            <b class="text-lg">{{ $total['serat'] ?? 0 }}</b>
        </div>

    </div>

</div>

<!-- ===================== -->
<!-- PERBANDINGAN NUTRISI -->
<!-- ===================== -->
<div class="bg-white p-6 rounded shadow mb-6">

    <h2 class="text-lg font-bold mb-3">Perbandingan Kebutuhan vs Menu</h2>

    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left p-2">Nutrisi</th>
                <th class="text-left p-2">Kebutuhan</th>
                <th class="text-left p-2">Aktual</th>
                <th class="text-left p-2">Status</th>
            </tr>
        </thead>
        <tbody>

            @foreach (($kebutuhan ?? []) as $nutrisi => $rule)

                @php
                    $aktual = $total[$nutrisi] ?? 0;
                    $nilai = $rule['nilai'];
                    $tipe = $rule['tipe'];

                    $status = 'OK';
                    $warna = 'green';

                    if ($tipe == 'min' && $aktual < $nilai) {
                        $status = 'Kurang';
                        $warna = 'red';
                    }

                    if ($tipe == 'max' && $aktual > $nilai) {
                        $status = 'Berlebih';
                        $warna = 'red';
                    }
                @endphp

                <tr class="border-b">
                    <td class="p-2 capitalize">{{ $nutrisi }}</td>

                    <td class="p-2">
                        {{ $nilai }} ({{ $tipe }})
                    </td>

                    <td class="p-2 font-semibold">
                        {{ $aktual }}
                    </td>

                    <td class="p-2">
                        <span class="text-{{ $warna }}-600 font-bold">
                            {{ $status }}
                        </span>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>

</div>

<!-- ===================== -->
<!-- ALERT MASALAH -->
<!-- ===================== -->
@if(!empty($validasi))
<div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded mb-6">

    <b>Masalah Nutrisi:</b>

    <ul class="list-disc ml-5 mt-2">
        @foreach($validasi as $v)
            <li>{{ $v }}</li>
        @endforeach
    </ul>

</div>
@endif

<!-- Info Masalah Menu -->
@php
    $issuesCount = \App\Models\RekomendasiMenuIssue::where('pasien_id', $pasien->id)->where('status', 'pending')->count();
@endphp
@if($issuesCount > 0)
<div class="bg-yellow-100 border border-yellow-300 text-yellow-800 p-4 rounded mb-6 flex items-center justify-between">
    <div>
        <b>Ada {{ $issuesCount }} Menu yang Memerlukan Substitusi Manual</b>
        <p class="text-sm mt-1">Menu ini tidak sesuai dengan diet. Ahli gizi perlu menentukan menu pengganti.</p>
    </div>
    <a href="/rekomendasi-menu-issues?pasien_id={{ $pasien->id }}" class="ml-4 bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700 whitespace-nowrap">
        Lihat Masalah →
    </a>
</div>
@endif

<!-- ===================== -->
<!-- REKOMENDASI -->
<!-- ===================== -->
@if(!empty($validasi))
<div class="bg-blue-100 border border-blue-300 text-blue-700 p-4 rounded mb-6">

    <b>Rekomendasi Perbaikan:</b>

    <ul class="list-disc ml-5 mt-2">
        @foreach($validasi as $v)
            @php $vLower = strtolower($v); @endphp

            @if(str_contains($vLower, 'protein'))
                @if(str_contains($vLower, 'kurang'))
                    <li>Tambahkan sumber protein seperti ayam, telur, ikan, atau tempe</li>
                @else
                    <li>Kurangi porsi lauk hewani atau nabati (sumber protein)</li>
                @endif
            @endif

            @if(str_contains($vLower, 'karbohidrat'))
                @if(str_contains($vLower, 'kurang'))
                    <li>Tambahkan porsi nasi, kentang, atau sumber karbohidrat lainnya</li>
                @else
                    <li>Kurangi makanan tinggi karbohidrat (seperti porsi nasi)</li>
                @endif
            @endif

            @if(str_contains($vLower, 'lemak'))
                @if(str_contains($vLower, 'kurang'))
                    <li>Tambahkan menu masakan yang ditumis atau digoreng secara wajar</li>
                @else
                    <li>Kurangi makanan berlemak / gorengan dan pilih metode rebus/kukus</li>
                @endif
            @endif

            @if(str_contains($vLower, 'serat'))
                @if(str_contains($vLower, 'kurang'))
                    <li>Perbanyak porsi sayuran atau buah-buahan untuk memenuhi kebutuhan serat</li>
                @else
                    <li>Kurangi sayuran kasar dan pilih makanan rendah serat sesuai kebutuhan diet</li>
                @endif
            @endif

            @if(str_contains($vLower, 'gula'))
                @if(str_contains($vLower, 'kurang'))
                    <li>Tambahkan sedikit sumber energi atau gula alami</li>
                @else
                    <li>Hindari bumbu manis (seperti kecap manis/gula merah) dan pilih makanan rendah gula</li>
                @endif
            @endif

            @if(str_contains($vLower, 'natrium'))
                @if(str_contains($vLower, 'kurang'))
                    <li>Pastikan penggunaan garam seimbang pada masakan</li>
                @else
                    <li>Kurangi penggunaan garam, kecap, saus, dan penyedap rasa (Diet Rendah Garam)</li>
                @endif
            @endif

            @if(str_contains($vLower, 'kalori'))
                @if(str_contains($vLower, 'kurang'))
                    <li>Tingkatkan porsi makan secara keseluruhan untuk memenuhi kalori</li>
                @else
                    <li>Kurangi porsi makan atau pilih menu yang lebih rendah kalori</li>
                @endif
            @endif

        @endforeach
    </ul>

</div>
@endif


<!-- ===================== -->
<!-- MENU PAGI -->
<!-- ===================== -->
<div class="bg-white p-4 rounded shadow mb-6">
    <h2 class="text-xl font-bold mb-4 text-blue-600">Menu Pagi</h2>

    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left">Menu</th>
                <th class="text-left">Status</th>
                <th class="text-left">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $detailPagi = $rekomendasiDetails->get('pagi', collect());
                $detailMap = $detailPagi->keyBy(function($item, $index) { return $index; });
            @endphp
            @foreach (($data['pagi'] ?? []) as $index => $item)
                @php
                    $detail = $detailPagi->get($index);
                    $statusDb = $detail ? $detail->status : $item['status'];
                    $isSubstituted = $detail ? $detail->is_substituted : false;
                    $resepOriginalName = $detail && $detail->resepOriginal ? $detail->resepOriginal->nama_resep : null;
                @endphp
            <tr class="border-b {{ $statusDb === 'terindikasi_alergi' ? 'bg-red-100' : (in_array($statusDb, ['tidak_sesuai_diet']) ? 'bg-yellow-50' : 'hover:bg-gray-50') }}">
                <td class="font-semibold {{ $statusDb === 'terindikasi_alergi' ? 'text-red-700' : (in_array($statusDb, ['tidak_sesuai_diet']) ? 'text-yellow-700' : '') }}">
                    <div class="flex items-center gap-2">
                        @if($isSubstituted)
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">✓</span>
                        @endif
                        {{ $item['resep'] }}
                        @if($isSubstituted && $resepOriginalName)
                            <span class="text-xs text-gray-500">(dari: {{ $resepOriginalName }})</span>
                        @endif
                    </div>
                </td>
                <td>
                    @if($statusDb != 'direkomendasikan' && $statusDb === 'terindikasi_alergi')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-500 text-white">
                            Terindikasi Alergi
                        </span>
                    @elseif($statusDb === 'direkomendasikan' || is_null($statusDb))
                        @if($isSubstituted)
                            <span class="text-green-600 font-semibold">✓ Sudah Disubstitusi</span>
                        @else
                            <span class="text-green-600 font-semibold">✓ OK</span>
                        @endif
                    @elseif($statusDb === 'tidak_sesuai_diet')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-yellow-200 text-yellow-900">
                            Tidak Sesuai Diet
                        </span>
                    @else
                        <span class="text-gray-600 font-semibold">-</span>
                    @endif
                </td>
                <td class="text-sm">
                    @if($isSubstituted && $detail)
                        {{ $detail->catatan ?? 'Sudah disubstitusi oleh ahli gizi' }}
                    @else
                        {{ $statusDb === 'terindikasi_alergi' ? 'Mengandung alergi' : ($item['catatan'] ?? '-') }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<!-- ===================== -->
<!-- MENU SIANG -->
<!-- ===================== -->
<div class="bg-white p-4 rounded shadow mb-6">
    <h2 class="text-xl font-bold mb-4 text-blue-600">Menu Siang</h2>

    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left">Menu</th>
                <th class="text-left">Status</th>
                <th class="text-left">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $detailSiang = $rekomendasiDetails->get('siang', collect());
            @endphp
            @foreach (($data['siang'] ?? []) as $index => $item)
                @php
                    $detail = $detailSiang->get($index);
                    $statusDb = $detail ? $detail->status : $item['status'];
                    $isSubstituted = $detail ? $detail->is_substituted : false;
                    $resepOriginalName = $detail && $detail->resepOriginal ? $detail->resepOriginal->nama_resep : null;
                @endphp
            <tr class="border-b {{ $statusDb === 'terindikasi_alergi' ? 'bg-red-100' : (in_array($statusDb, ['tidak_sesuai_diet']) ? 'bg-yellow-50' : 'hover:bg-gray-50') }}">
                <td class="font-semibold {{ $statusDb === 'terindikasi_alergi' ? 'text-red-700' : (in_array($statusDb, ['tidak_sesuai_diet']) ? 'text-yellow-700' : '') }}">
                    <div class="flex items-center gap-2">
                        @if($isSubstituted)
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">✓</span>
                        @endif
                        {{ $item['resep'] }}
                        @if($isSubstituted && $resepOriginalName)
                            <span class="text-xs text-gray-500">(dari: {{ $resepOriginalName }})</span>
                        @endif
                    </div>
                </td>
                <td>
                    @if($statusDb != 'direkomendasikan' && $statusDb === 'terindikasi_alergi')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-500 text-white">
                            Terindikasi Alergi
                        </span>
                    @elseif($statusDb === 'direkomendasikan' || is_null($statusDb))
                        @if($isSubstituted)
                            <span class="text-green-600 font-semibold">✓ Sudah Disubstitusi</span>
                        @else
                            <span class="text-green-600 font-semibold">✓ OK</span>
                        @endif
                    @elseif($statusDb === 'tidak_sesuai_diet')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-yellow-200 text-yellow-900">
                            Tidak Sesuai Diet
                        </span>
                    @else
                        <span class="text-gray-600 font-semibold">-</span>
                    @endif
                </td>
                <td class="text-sm">
                    @if($isSubstituted && $detail)
                        {{ $detail->catatan ?? 'Sudah disubstitusi oleh ahli gizi' }}
                    @else
                        {{ $statusDb === 'terindikasi_alergi' ? 'Mengandung alergi' : ($item['catatan'] ?? '-') }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<!-- ===================== -->
<!-- MENU SORE -->
<!-- ===================== -->
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl font-bold mb-4 text-blue-600">Menu Sore</h2>

    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left">Menu</th>
                <th class="text-left">Status</th>
                <th class="text-left">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $detailSore = $rekomendasiDetails->get('sore', collect());
            @endphp
            @foreach (($data['sore'] ?? []) as $index => $item)
                @php
                    $detail = $detailSore->get($index);
                    $statusDb = $detail ? $detail->status : $item['status'];
                    $isSubstituted = $detail ? $detail->is_substituted : false;
                    $resepOriginalName = $detail && $detail->resepOriginal ? $detail->resepOriginal->nama_resep : null;
                @endphp
            <tr class="border-b {{ $statusDb === 'terindikasi_alergi' ? 'bg-red-100' : (in_array($statusDb, ['tidak_sesuai_diet']) ? 'bg-yellow-50' : 'hover:bg-gray-50') }}">
                <td class="font-semibold {{ $statusDb === 'terindikasi_alergi' ? 'text-red-700' : (in_array($statusDb, ['tidak_sesuai_diet']) ? 'text-yellow-700' : '') }}">
                    <div class="flex items-center gap-2">
                        @if($isSubstituted)
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">✓</span>
                        @endif
                        {{ $item['resep'] }}
                        @if($isSubstituted && $resepOriginalName)
                            <span class="text-xs text-gray-500">(dari: {{ $resepOriginalName }})</span>
                        @endif
                    </div>
                </td>
                <td>
                    @if($statusDb != 'direkomendasikan' && $statusDb === 'terindikasi_alergi')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-500 text-white">
                            Terindikasi Alergi
                        </span>
                    @elseif($statusDb === 'direkomendasikan' || is_null($statusDb))
                        @if($isSubstituted)
                            <span class="text-green-600 font-semibold">✓ Sudah Disubstitusi</span>
                        @else
                            <span class="text-green-600 font-semibold">✓ OK</span>
                        @endif
                    @elseif($statusDb === 'tidak_sesuai_diet')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-yellow-200 text-yellow-900">
                            Tidak Sesuai Diet
                        </span>
                    @else
                        <span class="text-gray-600 font-semibold">-</span>
                    @endif
                </td>
                <td class="text-sm">
                    @if($isSubstituted && $detail)
                        {{ $detail->catatan ?? 'Sudah disubstitusi oleh ahli gizi' }}
                    @else
                        {{ $statusDb === 'terindikasi_alergi' ? 'Mengandung alergi' : ($item['catatan'] ?? '-') }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection