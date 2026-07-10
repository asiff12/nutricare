@extends('layouts.app')

@section('content')

<div class="mb-3">
    <a href="/rekomendasi" class="text-blue-500 hover:text-blue-700" style="font-size:11px;">← Kembali</a>
</div>

<h1 class="font-bold mb-1" style="font-size:14px;">Rekomendasi Menu - {{ $pasien->nama }}</h1>
<p class="text-gray-500 mb-3" style="font-size:10px;">
    Generated: {{ $rekomendasi->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
</p>

<!-- Waktu Makan Cards -->
<div class="grid md:grid-cols-3 gap-3">

    <!-- PAGI -->
    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <h2 class="text-sm font-bold text-blue-800 mb-2 flex items-center">
            Pagi
        </h2>
        
        @if($menuFormatted['pagi']->count() > 0)
            <div class="space-y-1.5">
                @foreach($menuFormatted['pagi'] as $detail)
                    @php
                        $isAlergi = $detail->status === 'terindikasi_alergi';
                        $isSubstituted = $detail->is_substituted;
                        
                        $kategoriLabel = match($detail->kategori_masak) {
                            'exclude' => 'Exclude',
                            'rendah_gula' => 'Rendah Gula',
                            'rendah_garam' => 'Rendah Garam',
                            'rendah_lemak' => 'Rendah Lemak',
                            default => 'Normal',
                        };
                        
                        // Jika di-substitute dari alergi, tampilkan Exclude
                        if ($isSubstituted && $detail->resepOriginal) {
                            $kategoriLabel = 'Exclude';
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
                        
                        $namaResepDisplay = $isSubstituted && $detail->resepOriginal 
                            ? $detail->resepOriginal->nama_resep 
                            : $detail->resepMakanan->nama_resep;
                    @endphp
                    <div class="{{ $cardBackground }} p-2 rounded border-l-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold {{ $isAlergi || $isSubstituted ? 'line-through text-red-600' : '' }}" style="font-size:11px;">{{ $namaResepDisplay }}</p>
                                @if($isSubstituted && $detail->resepOriginal)
                                    <p style="font-size:9px;" class="text-green-700 font-semibold mt-0.5">Substitusi (dari alergi)</p>
                                @endif
                            </div>
                            <span style="font-size:9px;" class="px-1.5 py-0.5 rounded border {{ $kategoriColor }}">{{ $kategoriLabel }}</span>
                        </div>
                        <p style="font-size:10px;" class="mt-1">
                            Status: <span class="font-bold {{ ($isAlergi || $isSubstituted) ? 'text-red-600' : 'text-green-600' }}">{{ ($isAlergi || $isSubstituted) ? 'Terindikasi Alergi' : 'Direkomendasikan' }}</span>
                        </p>
                        @php
                            $subIds = json_decode($detail->substitusi_data ?? '[]', true);
                            $subNames = !empty($subIds) ? \App\Models\BahanMakanan::whereIn('id', $subIds)->pluck('nama_bahan')->toArray() : [];
                        @endphp
                        @if(!empty($subNames))
                            <p style="font-size:10px;" class="mt-1">
                                Substitusi: <span class="font-bold text-green-700">{{ implode(', ', $subNames) }}</span>
                            </p>
                        @endif

                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic" style="font-size:10px;">Tidak ada menu</p>
        @endif
    </div>

    <!-- SIANG -->
    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <h2 class="text-sm font-bold text-blue-800 mb-2 flex items-center">
            Siang
        </h2>
        
        @if($menuFormatted['siang']->count() > 0)
            <div class="space-y-1.5">
                @foreach($menuFormatted['siang'] as $detail)
                    @php
                        $isAlergi = $detail->status === 'terindikasi_alergi';
                        $isSubstituted = $detail->is_substituted;
                        
                        $kategoriLabel = match($detail->kategori_masak) {
                            'exclude' => 'Exclude',
                            'rendah_gula' => 'Rendah Gula',
                            'rendah_garam' => 'Rendah Garam',
                            'rendah_lemak' => 'Rendah Lemak',
                            default => 'Normal',
                        };
                        
                        if ($isSubstituted && $detail->resepOriginal) {
                            $kategoriLabel = 'Exclude';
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
                        
                        $namaResepDisplay = $isSubstituted && $detail->resepOriginal 
                            ? $detail->resepOriginal->nama_resep 
                            : $detail->resepMakanan->nama_resep;
                    @endphp
                    <div class="{{ $cardBackground }} p-2 rounded border-l-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold {{ $isAlergi || $isSubstituted ? 'line-through text-red-600' : '' }}" style="font-size:11px;">{{ $namaResepDisplay }}</p>
                                @if($isSubstituted && $detail->resepOriginal)
                                    <p style="font-size:9px;" class="text-green-700 font-semibold mt-0.5">Substitusi (dari alergi)</p>
                                @endif
                            </div>
                            <span style="font-size:9px;" class="px-1.5 py-0.5 rounded border {{ $kategoriColor }}">{{ $kategoriLabel }}</span>
                        </div>
                        <p style="font-size:10px;" class="mt-1">
                            Status: <span class="font-bold {{ ($isAlergi || $isSubstituted) ? 'text-red-600' : 'text-green-600' }}">{{ ($isAlergi || $isSubstituted) ? 'Terindikasi Alergi' : 'Direkomendasikan' }}</span>
                        </p>
                        @php
                            $subIds = json_decode($detail->substitusi_data ?? '[]', true);
                            $subNames = !empty($subIds) ? \App\Models\BahanMakanan::whereIn('id', $subIds)->pluck('nama_bahan')->toArray() : [];
                        @endphp
                        @if(!empty($subNames))
                            <p style="font-size:10px;" class="mt-1">
                                Substitusi: <span class="font-bold text-green-700">{{ implode(', ', $subNames) }}</span>
                            </p>
                        @endif

                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic" style="font-size:10px;">Tidak ada menu</p>
        @endif
    </div>

    <!-- SORE -->
    <div class="bg-indigo-50 p-3 rounded-lg shadow">
        <h2 class="text-sm font-bold text-indigo-800 mb-2 flex items-center">
            Sore
        </h2>
        
        @if($menuFormatted['sore']->count() > 0)
            <div class="space-y-1.5">
                @foreach($menuFormatted['sore'] as $detail)
                    @php
                        $isAlergi = $detail->status === 'terindikasi_alergi';
                        $isSubstituted = $detail->is_substituted;
                        
                        $kategoriLabel = match($detail->kategori_masak) {
                            'exclude' => 'Exclude',
                            'rendah_gula' => 'Rendah Gula',
                            'rendah_garam' => 'Rendah Garam',
                            'rendah_lemak' => 'Rendah Lemak',
                            default => 'Normal',
                        };
                        
                        if ($isSubstituted && $detail->resepOriginal) {
                            $kategoriLabel = 'Exclude';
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
                        
                        $namaResepDisplay = $isSubstituted && $detail->resepOriginal 
                            ? $detail->resepOriginal->nama_resep 
                            : $detail->resepMakanan->nama_resep;
                    @endphp
                    <div class="{{ $cardBackground }} p-2 rounded border-l-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold {{ $isAlergi || $isSubstituted ? 'line-through text-red-600' : '' }}" style="font-size:11px;">{{ $namaResepDisplay }}</p>
                                @if($isSubstituted && $detail->resepOriginal)
                                    <p style="font-size:9px;" class="text-green-700 font-semibold mt-0.5">Substitusi (dari alergi)</p>
                                @endif
                            </div>
                            <span style="font-size:9px;" class="px-1.5 py-0.5 rounded border {{ $kategoriColor }}">{{ $kategoriLabel }}</span>
                        </div>
                        <p style="font-size:10px;" class="mt-1">
                            Status: <span class="font-bold {{ ($isAlergi || $isSubstituted) ? 'text-red-600' : 'text-green-600' }}">{{ ($isAlergi || $isSubstituted) ? 'Terindikasi Alergi' : 'Direkomendasikan' }}</span>
                        </p>
                        @php
                            $subIds = json_decode($detail->substitusi_data ?? '[]', true);
                            $subNames = !empty($subIds) ? \App\Models\BahanMakanan::whereIn('id', $subIds)->pluck('nama_bahan')->toArray() : [];
                        @endphp
                        @if(!empty($subNames))
                            <p style="font-size:10px;" class="mt-1">
                                Substitusi: <span class="font-bold text-green-700">{{ implode(', ', $subNames) }}</span>
                            </p>
                        @endif

                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic" style="font-size:10px;">Tidak ada menu</p>
        @endif
    </div>

</div>

@endsection
