@extends('layouts.app')

@section('content')

<div class="mb-6">
    <a href="/rekomendasi" class="text-blue-500 hover:text-blue-700">← Kembali</a>
</div>

<h1 class="text-3xl font-bold mb-2">Rekomendasi Menu - {{ $pasien->nama }}</h1>
<p class="text-gray-600 mb-6">
    Generated: {{ $rekomendasi->created_at->format('d M Y H:i') }} | 
    Skor: <span class="font-bold text-yellow-600">{{ $rekomendasi->skor ?? '-' }}</span>
</p>

<!-- Waktu Makan Cards -->
<div class="grid md:grid-cols-3 gap-6">

    <!-- PAGI -->
    <div class="bg-yellow-50 p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold text-yellow-800 mb-4 flex items-center">
            🌅 Pagi
        </h2>
        
        @if($menuFormatted['pagi']->count() > 0)
            <div class="space-y-3">
                @foreach($menuFormatted['pagi'] as $detail)
                    @php
                        $isAlergi = $detail->kategori_masak === 'exclude';
                        $isSubstituted = $detail->is_substituted;
                        
                        $kategoriLabel = match($detail->kategori_masak) {
                            'exclude' => '❌ Exclude',
                            'rendah_gula' => '🍎 Rendah Gula',
                            'rendah_garam' => '🧂 Rendah Garam',
                            'rendah_lemak' => '🥤 Rendah Lemak',
                            default => '🍽️ Normal',
                        };
                        
                        // Jika di-substitute dari alergi, tampilkan ❌ Exclude
                        if ($isSubstituted && $detail->resepOriginal) {
                            $kategoriLabel = '❌ Exclude';
                            $kategoriColor = 'bg-red-200 text-red-900 border-red-500';
                        } else {
                            $kategoriColor = match($detail->kategori_masak) {
                                'exclude' => 'bg-red-200 text-red-900 border-red-500',
                                'rendah_gula' => 'bg-orange-100 text-orange-800 border-orange-300',
                                'rendah_garam' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'rendah_lemak' => 'bg-green-100 text-green-800 border-green-300',
                                default => 'bg-gray-100 text-gray-800 border-gray-300',
                            };
                        }
                        
                        $cardBackground = $isAlergi ? 'bg-red-50 border-red-500' : 'bg-white border-yellow-500';
                        
                        // Tampilkan nama resep original jika ada substitusi, atau nama resep final
                        $namaResepDisplay = $isSubstituted && $detail->resepOriginal 
                            ? $detail->resepOriginal->nama_resep 
                            : $detail->resepMakanan->nama_resep;
                    @endphp
                    <div class="{{ $cardBackground }} p-4 rounded border-l-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold {{ $isAlergi || $isSubstituted ? 'line-through text-red-600' : '' }}">{{ $namaResepDisplay }}</p>
                                @if($isSubstituted && $detail->resepOriginal)
                                    <p class="text-xs text-green-700 font-semibold mt-1">✅ Substitusi (dari alergi)</p>
                                @endif
                            </div>
                            <span class="text-xs px-2 py-1 rounded border {{ $kategoriColor }}">{{ $kategoriLabel }}</span>
                        </div>
                        <p class="text-sm mt-2">
                            Status: <span class="font-bold {{ ($isAlergi || $isSubstituted) ? 'text-red-600' : 'text-green-600' }}">{{ ($isAlergi || $isSubstituted) ? 'Terindikasi Alergi' : 'Direkomendasikan' }}</span>
                        </p>
                        @if($detail->skor && !$isAlergi && !$isSubstituted)
                            <p class="text-sm text-gray-600">Skor: {{ $detail->skor }}/100</p>
                        @endif
                        <p class="text-xs {{ $isAlergi ? 'text-red-700 font-semibold' : ($isSubstituted ? 'text-yellow-700 font-semibold' : ($detail->catatan ? 'text-gray-500 italic' : '')) }} mt-2">
                            @if($isAlergi)
                                Mengandung alergi
                            @elseif($isSubstituted && $detail->resepOriginal)
                                Substitusi dari {{ $detail->resepOriginal->nama_resep }} ke {{ $detail->resepMakanan->nama_resep }} (alergi)
                            @else
                                {{ $detail->catatan ?? '' }}
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic">Tidak ada menu</p>
        @endif
    </div>

    <!-- SIANG -->
    <div class="bg-blue-50 p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold text-blue-800 mb-4 flex items-center">
            ☀️ Siang
        </h2>
        
        @if($menuFormatted['siang']->count() > 0)
            <div class="space-y-3">
                @foreach($menuFormatted['siang'] as $detail)
                    @php
                        $isAlergi = $detail->kategori_masak === 'exclude';
                        $isSubstituted = $detail->is_substituted;
                        
                        $kategoriLabel = match($detail->kategori_masak) {
                            'exclude' => '❌ Exclude',
                            'rendah_gula' => '🍎 Rendah Gula',
                            'rendah_garam' => '🧂 Rendah Garam',
                            'rendah_lemak' => '🥤 Rendah Lemak',
                            default => '🍽️ Normal',
                        };
                        
                        // Jika di-substitute dari alergi, tampilkan ❌ Exclude
                        if ($isSubstituted && $detail->resepOriginal) {
                            $kategoriLabel = '❌ Exclude';
                            $kategoriColor = 'bg-red-200 text-red-900 border-red-500';
                        } else {
                            $kategoriColor = match($detail->kategori_masak) {
                                'exclude' => 'bg-red-200 text-red-900 border-red-500',
                                'rendah_gula' => 'bg-orange-100 text-orange-800 border-orange-300',
                                'rendah_garam' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'rendah_lemak' => 'bg-green-100 text-green-800 border-green-300',
                                default => 'bg-gray-100 text-gray-800 border-gray-300',
                            };
                        }
                        
                        $cardBackground = $isAlergi ? 'bg-red-50 border-red-500' : 'bg-white border-blue-500';
                        
                        // Tampilkan nama resep original jika ada substitusi, atau nama resep final
                        $namaResepDisplay = $isSubstituted && $detail->resepOriginal 
                            ? $detail->resepOriginal->nama_resep 
                            : $detail->resepMakanan->nama_resep;
                    @endphp
                    <div class="{{ $cardBackground }} p-4 rounded border-l-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold {{ $isAlergi || $isSubstituted ? 'line-through text-red-600' : '' }}">{{ $namaResepDisplay }}</p>
                                @if($isSubstituted && $detail->resepOriginal)
                                    <p class="text-xs text-green-700 font-semibold mt-1">✅ Substitusi (dari alergi)</p>
                                @endif
                            </div>
                            <span class="text-xs px-2 py-1 rounded border {{ $kategoriColor }}">{{ $kategoriLabel }}</span>
                        </div>
                        <p class="text-sm mt-2">
                            Status: <span class="font-bold {{ ($isAlergi || $isSubstituted) ? 'text-red-600' : 'text-green-600' }}">{{ ($isAlergi || $isSubstituted) ? 'Terindikasi Alergi' : 'Direkomendasikan' }}</span>
                        </p>
                        @if($detail->skor && !$isAlergi && !$isSubstituted)
                            <p class="text-sm text-gray-600">Skor: {{ $detail->skor }}/100</p>
                        @endif
                        <p class="text-xs {{ $isAlergi ? 'text-red-700 font-semibold' : ($isSubstituted ? 'text-yellow-700 font-semibold' : ($detail->catatan ? 'text-gray-500 italic' : '')) }} mt-2">
                            @if($isAlergi)
                                Mengandung alergi
                            @elseif($isSubstituted && $detail->resepOriginal)
                                Substitusi dari {{ $detail->resepOriginal->nama_resep }} ke {{ $detail->resepMakanan->nama_resep }} (alergi)
                            @else
                                {{ $detail->catatan ?? '' }}
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic">Tidak ada menu</p>
        @endif
    </div>

    <!-- MALAM -->
    <div class="bg-indigo-50 p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold text-indigo-800 mb-4 flex items-center">
            🌙 Malam
        </h2>
        
        @if($menuFormatted['malam']->count() > 0)
            <div class="space-y-3">
                @foreach($menuFormatted['malam'] as $detail)
                    @php
                        $isAlergi = $detail->kategori_masak === 'exclude';
                        $isSubstituted = $detail->is_substituted;
                        
                        $kategoriLabel = match($detail->kategori_masak) {
                            'exclude' => '❌ Exclude',
                            'rendah_gula' => '🍎 Rendah Gula',
                            'rendah_garam' => '🧂 Rendah Garam',
                            'rendah_lemak' => '🥤 Rendah Lemak',
                            default => '🍽️ Normal',
                        };
                        
                        // Jika di-substitute dari alergi, tampilkan ❌ Exclude
                        if ($isSubstituted && $detail->resepOriginal) {
                            $kategoriLabel = '❌ Exclude';
                            $kategoriColor = 'bg-red-200 text-red-900 border-red-500';
                        } else {
                            $kategoriColor = match($detail->kategori_masak) {
                                'exclude' => 'bg-red-200 text-red-900 border-red-500',
                                'rendah_gula' => 'bg-orange-100 text-orange-800 border-orange-300',
                                'rendah_garam' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'rendah_lemak' => 'bg-green-100 text-green-800 border-green-300',
                                default => 'bg-gray-100 text-gray-800 border-gray-300',
                            };
                        }
                        
                        $cardBackground = $isAlergi ? 'bg-red-50 border-red-500' : 'bg-white border-indigo-500';
                        
                        // Tampilkan nama resep original jika ada substitusi, atau nama resep final
                        $namaResepDisplay = $isSubstituted && $detail->resepOriginal 
                            ? $detail->resepOriginal->nama_resep 
                            : $detail->resepMakanan->nama_resep;
                    @endphp
                    <div class="{{ $cardBackground }} p-4 rounded border-l-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold {{ $isAlergi || $isSubstituted ? 'line-through text-red-600' : '' }}">{{ $namaResepDisplay }}</p>
                                @if($isSubstituted && $detail->resepOriginal)
                                    <p class="text-xs text-green-700 font-semibold mt-1">✅ Substitusi (dari alergi)</p>
                                @endif
                            </div>
                            <span class="text-xs px-2 py-1 rounded border {{ $kategoriColor }}">{{ $kategoriLabel }}</span>
                        </div>
                        <p class="text-sm mt-2">
                            Status: <span class="font-bold {{ ($isAlergi || $isSubstituted) ? 'text-red-600' : 'text-green-600' }}">{{ ($isAlergi || $isSubstituted) ? 'Terindikasi Alergi' : 'Direkomendasikan' }}</span>
                        </p>
                        @if($detail->skor && !$isAlergi && !$isSubstituted)
                            <p class="text-sm text-gray-600">Skor: {{ $detail->skor }}/100</p>
                        @endif
                        <p class="text-xs {{ $isAlergi ? 'text-red-700 font-semibold' : ($isSubstituted ? 'text-yellow-700 font-semibold' : ($detail->catatan ? 'text-gray-500 italic' : '')) }} mt-2">
                            @if($isAlergi)
                                Mengandung alergi
                            @elseif($isSubstituted && $detail->resepOriginal)
                                Substitusi dari {{ $detail->resepOriginal->nama_resep }} ke {{ $detail->resepMakanan->nama_resep }} (alergi)
                            @else
                                {{ $detail->catatan ?? '' }}
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic">Tidak ada menu</p>
        @endif
    </div>

</div>

@endsection
