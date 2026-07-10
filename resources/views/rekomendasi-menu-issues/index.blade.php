@extends('layouts.app')

@section('content')



<h1 class="page-title mb-1" style="font-size:18px;">Daftar Alergi</h1>
<p class="page-subtitle mb-3">Menu yang memerlukan substitusi oleh ahli gizi</p>

<div class="mb-4">
    <form action="/rekomendasi-menu-issues/auto-generate" method="POST">
        @csrf
        <button type="submit" class="btn-primary">
            Generate Otomatis Semua
        </button>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid md:grid-cols-2 gap-3 mb-4">
    <div class="card p-3 border border-red-100">
        <p class="font-semibold text-red-600" style="font-size:11px;">Menunggu Penanganan</p>
        <p class="font-bold text-red-600" style="font-size:22px; line-height:1.2;">{{ $totalPending }}</p>
    </div>
    <div class="card p-3 border border-green-100">
        <p class="font-semibold text-green-600" style="font-size:11px;">Selesai Ditangani</p>
        <p class="font-bold text-green-600" style="font-size:22px; line-height:1.2;">{{ $totalResolved }}</p>
    </div>
</div>

<!-- Filter Tabs -->
<div class="mb-4 border-b border-gray-200">
    <div class="flex gap-3">
        <a href="?status=pending" class="tab-button {{ $filterStatus === 'pending' ? 'active' : '' }}">
            Menunggu ({{ $totalPending }})
        </a>
        <a href="?status=resolved" class="tab-button {{ $filterStatus === 'resolved' ? 'active' : '' }}">
            Selesai ({{ $totalResolved }})
        </a>
    </div>
</div>

@if($issues->isEmpty())
    <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
        <p class="text-blue-800 font-semibold" style="font-size:11px;">Tidak ada masalah menu</p>
    </div>
@else
    <!-- Tabel Masalah Menu -->
    <div class="card overflow-hidden">
        @php
            $aksiLabel = $filterStatus === 'resolved' ? 'Rekomendasi' : 'Aksi';
        @endphp
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="text-left p-2">No</th>
                    <th class="text-left p-2">Pasien</th>
                    <th class="text-left p-2">Menu Bermasalah</th>
                    <th class="text-left p-2">Bahan Dasar</th>
                    <th class="text-left p-2">Jenis Masalah</th>
                    <th class="text-left p-2">Status</th>
                    <th class="text-left p-2">{{ $filterStatus === 'resolved' ? 'Hasil Substitusi' : 'Rekomendasi' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($issues as $index => $issue)
                    @php
                        $statusLabel = match($issue->status) {
                            'pending' => 'Menunggu',
                            'resolved' => 'Selesai',
                            'perlu_penanganan' => 'Perlu Penanganan',
                            default => $issue->status,
                        };
                        $statusColor = match($issue->status) {
                            'pending' => 'bg-red-100 text-red-900',
                            'resolved' => 'bg-green-100 text-green-900',
                            'perlu_penanganan' => 'bg-red-200 text-red-900',
                            default => 'bg-gray-100',
                        };
                        $rowClass = $issue->status === 'perlu_penanganan' ? 'bg-red-50' : '';

                        $masalahLabel = match($issue->jenis_masalah) {
                            'alergi' => 'Alergi',
                            'tidak_sesuai_diet' => 'Tidak Sesuai Diet',
                            default => 'Lainnya',
                        };
                        $masalahColor = match($issue->jenis_masalah) {
                            'alergi' => 'bg-red-50 text-red-900',
                            'tidak_sesuai_diet' => 'bg-yellow-50 text-yellow-900',
                            default => 'bg-gray-50',
                        };
                    @endphp
                    <tr class="border-b hover:bg-gray-50 {{ $rowClass }}">
                        <td class="p-2 font-semibold text-gray-600">{{ ($issues->currentPage() - 1) * $issues->perPage() + $loop->iteration }}</td>
                        <td class="p-2">
                            <div class="font-semibold">{{ $issue->pasien->nama }}</div>
                        </td>
                        <td class="p-2">
                            <div class="font-semibold">{{ $issue->rekomendasiMenuDetail->resepMakanan->nama_resep }}</div>
                            <div class="text-gray-500" style="font-size:10px;">{{ $issue->rekomendasiMenuDetail->waktu_makan }}</div>
                        </td>
                        <td class="p-2">
                            @php
                                $alergiPasienIds = \App\Models\Alergi::where('pasien_id', $issue->pasien_id)->pluck('bahan_makanan_id')->toArray();
                                $bahanDasar = $issue->rekomendasiMenuDetail->resepMakanan->komposisiResep
                                    ->whereIn('bahan_makanan_id', $alergiPasienIds)
                                    ->first();
                            @endphp
                            @if($bahanDasar && $bahanDasar->bahanMakanan)
                                <div class="font-semibold">{{ $bahanDasar->bahanMakanan->nama_bahan }}</div>
                            @else
                                <div class="text-gray-400" style="font-size:10px;">-</div>
                            @endif
                        </td>
                        <td class="p-2">
                            <span class="px-2 py-0.5 rounded-full font-semibold {{ $masalahColor }}" style="font-size:10px;">
                                {{ $masalahLabel }}
                            </span>
                        </td>
                        <td class="p-2">
                            <span class="px-2 py-0.5 rounded-full font-semibold {{ $statusColor }}" style="font-size:10px;">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="p-2">
                            @if($issue->status === 'pending')
                                <form action="/rekomendasi-menu-issues/{{ $issue->id }}/auto-substitution" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-secondary">
                                        Substitusi Otomatis
                                    </button>
                                </form>
                            @else
                                @if($issue->status === 'perlu_penanganan')
                                    <span class="font-semibold text-red-700" style="font-size:10px;">Perlu penanganan ahli gizi</span>
                                @else
                                    @if($filterStatus === 'resolved')
                                        @php
                                            $subIds = json_decode($issue->rekomendasiMenuDetail->substitusi_data ?? '[]', true);
                                            $subNames = \App\Models\BahanMakanan::whereIn('id', $subIds)->pluck('nama_bahan')->toArray();
                                        @endphp
                                        @if(empty($subNames))
                                            <span class="text-gray-500" style="font-size:10px;">-</span>
                                        @else
                                            <span class="font-semibold text-green-700" style="font-size:11px;">
                                                {{ implode(', ', $subNames) }}
                                            </span>
                                        @endif
                                    @else
                                        @php
                                            $recs = $recommendations[$issue->id] ?? [];
                                        @endphp
                                        @if(empty($recs))
                                            <span class="text-gray-500" style="font-size:10px;">-</span>
                                        @else
                                            <ul class="list-disc list-inside text-green-700" style="font-size:10px;">
                                                @foreach($recs as $rec)
                                                    <li>{{ $rec }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    @endif
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $issues->links() }}
    </div>
@endif

@endsection
