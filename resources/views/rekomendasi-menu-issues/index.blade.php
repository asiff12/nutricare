@extends('layouts.app')

@section('content')

<div class="mb-6">
    <a href="/rekomendasi" class="text-blue-500 hover:text-blue-700">← Kembali ke Rekomendasi</a>
</div>

<h1 class="text-3xl font-bold mb-2">📋 Daftar Masalah Menu</h1>
<p class="text-gray-600 mb-6">Menu yang memerlukan substitusi manual oleh ahli gizi</p>

<!-- Summary Cards -->
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div class="bg-red-50 p-4 rounded-lg border border-red-200">
        <p class="text-red-600 text-sm font-semibold">🔴 Pending (Perlu Ditangani)</p>
        <p class="text-3xl font-bold text-red-600">{{ $totalPending }}</p>
    </div>
    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
        <p class="text-green-600 text-sm font-semibold">✅ Resolved (Selesai)</p>
        <p class="text-3xl font-bold text-green-600">{{ $totalResolved }}</p>
    </div>
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
        <p class="text-blue-600 text-sm font-semibold">📊 Total</p>
        <p class="text-3xl font-bold text-blue-600">{{ $totalPending + $totalResolved }}</p>
    </div>
</div>

<!-- Filter Tabs -->
<div class="mb-6 border-b border-gray-200">
    <div class="flex gap-4">
        <a href="?status=pending" class="py-3 px-4 font-semibold {{ $filterStatus === 'pending' ? 'text-red-600 border-b-2 border-red-600' : 'text-gray-600' }}">
            Pending ({{ $totalPending }})
        </a>
        <a href="?status=resolved" class="py-3 px-4 font-semibold {{ $filterStatus === 'resolved' ? 'text-green-600 border-b-2 border-green-600' : 'text-gray-600' }}">
            Resolved ({{ $totalResolved }})
        </a>
        <a href="?status=all" class="py-3 px-4 font-semibold {{ $filterStatus === 'all' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600' }}">
            Semua
        </a>
    </div>
</div>

@if($issues->isEmpty())
    <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
        <p class="text-blue-800 font-semibold">✅ Tidak ada masalah menu</p>
    </div>
@else
    <!-- Tabel Masalah Menu -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="text-left p-4">No</th>
                    <th class="text-left p-4">Pasien</th>
                    <th class="text-left p-4">Menu Bermasalah</th>
                    <th class="text-left p-4">Jenis Masalah</th>
                    <th class="text-left p-4">Status</th>
                    <th class="text-left p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($issues as $index => $issue)
                    @php
                        $statusLabel = match($issue->status) {
                            'pending' => '🔴 Pending',
                            'resolved' => '✅ Resolved',
                            default => $issue->status,
                        };
                        $statusColor = match($issue->status) {
                            'pending' => 'bg-red-100 text-red-900',
                            'resolved' => 'bg-green-100 text-green-900',
                            default => 'bg-gray-100',
                        };

                        $masalahLabel = match($issue->jenis_masalah) {
                            'alergi' => '🚫 Alergi',
                            'tidak_sesuai_diet' => '⚠️ Tidak Sesuai Diet',
                            default => '❓ Lainnya',
                        };
                        $masalahColor = match($issue->jenis_masalah) {
                            'alergi' => 'bg-red-50 text-red-900',
                            'tidak_sesuai_diet' => 'bg-yellow-50 text-yellow-900',
                            default => 'bg-gray-50',
                        };
                    @endphp
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 font-semibold text-gray-600">{{ ($issues->currentPage() - 1) * $issues->perPage() + $loop->iteration }}</td>
                        <td class="p-4">
                            <div class="font-semibold">{{ $issue->pasien->nama_pasien }}</div>
                            <div class="text-xs text-gray-500">ID: {{ $issue->pasien_id }}</div>
                        </td>
                        <td class="p-4">
                            <div class="font-semibold">{{ $issue->rekomendasiMenuDetail->resepMakanan->nama_resep }}</div>
                            <div class="text-xs text-gray-500">{{ $issue->rekomendasiMenuDetail->waktu_makan }}</div>
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $masalahColor }}">
                                {{ $masalahLabel }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColor }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="p-4">
                            @if($issue->status === 'pending')
                                <a href="/rekomendasi-menu-issues/{{ $issue->id }}/select-substitution" class="text-blue-600 hover:text-blue-900 font-semibold">
                                    Tentukan Substitusi →
                                </a>
                            @else
                                <span class="text-gray-500 text-sm">Sudah ditangani</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $issues->links() }}
    </div>
@endif

@endsection
