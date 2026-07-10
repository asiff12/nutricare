<!-- 
CONTOH IMPLEMENTASI LENGKAP - Substitusi Bahan Dasar di Rekomendasi Detail

Tempatkan code ini dalam loop menu di rekomendasi-detail.blade.php

Format Output: "Menu (bahan substitusi: bahan1, bahan2)"
Contoh: "Telur Fuyung Hai (bahan substitusi: Ikan)"
-->

@php
    // Setup variables untuk setiap item menu
    $detail = $detailPagi->get($index) ?? null;  // Get detail dari RekomendasiMenuDetail
    $statusDb = $detail ? $detail->status : $item['status'];
    $isSubstituted = $detail && $detail->is_substituted;
    $resepId = $item['resep_id'] ?? null;
@endphp

<!-- TAMPILKAN MENU NAME -->
<td class="font-semibold">
    <div class="flex items-center gap-2">
        <!-- STATUS ICON -->
        @if($isSubstituted)
            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">✓</span>
        @endif
        
        <!-- MENU NAME -->
        <span>
            @if($isSubstituted && $detail && $detail->substitusi_data)
                {{-- JIKA SUDAH DISUBSTITUSI: Tampilkan "Menu (bahan substitusi: bahan1, bahan2)" --}}
                @php
                    $bahanIds = json_decode($detail->substitusi_data, true);
                    $bahanNames = \App\Models\BahanMakanan::whereIn('id', $bahanIds)
                        ->pluck('nama_bahan')
                        ->toArray();
                    $bahanText = implode(', ', $bahanNames);
                @endphp
                
                <span class="text-gray-800">{{ $item['resep'] }}</span>
                <span class="text-green-600 font-semibold">(bahan substitusi: {{ $bahanText }})</span>
            @else
                {{-- JIKA BELUM DISUBSTITUSI: Tampilkan MENU NAME SAJA --}}
                <span class="text-gray-800">{{ $item['resep'] }}</span>
            @endif
        </span>
    </div>
</td>

<!-- STATUS COLUMN -->
<td>
    @if($statusDb === 'terindikasi_alergi' && !$isSubstituted)
        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-500 text-white">
            ⚠️ Terindikasi Alergi
        </span>
    @elseif($isSubstituted)
        <span class="text-green-600 font-semibold">✓ Sudah Disubstitusi</span>
    @else
        <span class="text-green-600 font-semibold">✓ OK</span>
    @endif
</td>

<!-- CATATAN COLUMN -->
<td class="text-sm text-gray-600">
    @if($isSubstituted && $detail && $detail->catatan)
        {{ $detail->catatan }}
    @elseif($statusDb === 'terindikasi_alergi')
        Mengandung alergi
    @else
        {{ $item['catatan'] ?? '-' }}
    @endif
</td>

<!-- ACTION BUTTONS -->
<td class="text-sm">
    @if($statusDb === 'terindikasi_alergi' && !$isSubstituted)
        <div class="flex gap-2">
            <a href="{{ route('substitusi.index') }}?pasien_id={{ $pasien->id }}&rekomendasi_detail_id={{ $detail->id ?? '' }}"
               class="text-orange-500 hover:text-orange-700 font-semibold">
                🔄 Ganti Bahan
            </a>
        </div>
    @endif
</td>

<!-- ============================================================ -->
<!-- CONTOH FULL MENU TABLE ROW -->
<!-- ============================================================ -->

<!--
<table class="w-full">
    <thead>
        <tr class="border-b">
            <th class="text-left p-2">Menu</th>
            <th class="text-left p-2">Status</th>
            <th class="text-left p-2">Catatan</th>
            <th class="text-left p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach (($data['pagi'] ?? []) as $index => $item)
            @php
                $detail = $detailPagi->get($index) ?? null;
                $statusDb = $detail ? $detail->status : $item['status'];
                $isSubstituted = $detail && $detail->is_substituted;
            @endphp
            
            <tr class="border-b {{ $statusDb === 'terindikasi_alergi' ? 'bg-red-100' : 'hover:bg-gray-50' }}">
                <!-- MENU NAME -->
                <td class="p-2 font-semibold">
                    <div class="flex items-center gap-2">
                        @if($isSubstituted)
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">✓</span>
                        @endif
                        
                        @if($isSubstituted && $detail && $detail->substitusi_data)
                            @php
                                $bahanIds = json_decode($detail->substitusi_data, true);
                                $bahanNames = \App\Models\BahanMakanan::whereIn('id', $bahanIds)
                                    ->pluck('nama_bahan')
                                    ->toArray();
                            @endphp
                            {{ $item['resep'] }} <span class="text-green-600">(bahan substitusi: {{ implode(', ', $bahanNames) }})</span>
                        @else
                            {{ $item['resep'] }}
                        @endif
                    </div>
                </td>
                
                <!-- STATUS -->
                <td class="p-2">
                    @if($statusDb === 'terindikasi_alergi' && !$isSubstituted)
                        <span class="bg-red-500 text-white px-3 py-1 rounded text-sm font-semibold">
                            ⚠️ Alergi
                        </span>
                    @elseif($isSubstituted)
                        <span class="text-green-600 font-semibold">✓ Disubstitusi</span>
                    @else
                        <span class="text-green-600 font-semibold">✓ OK</span>
                    @endif
                </td>
                
                <!-- CATATAN -->
                <td class="p-2 text-sm">
                    @if($isSubstituted && $detail && $detail->catatan)
                        {{ $detail->catatan }}
                    @elseif($statusDb === 'terindikasi_alergi')
                        Mengandung alergi
                    @else
                        -
                    @endif
                </td>
                
                <!-- AKSI -->
                <td class="p-2 text-sm">
                    @if($statusDb === 'terindikasi_alergi' && !$isSubstituted)
                        <a href="{{ route('substitusi.index') }}?pasien_id={{ $pasien->id }}&rekomendasi_detail_id={{ $detail->id ?? '' }}"
                           class="text-orange-500 hover:text-orange-700 font-semibold">
                            🔄 Ganti Bahan
                        </a>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
-->

<!-- ============================================================ -->
<!-- STYLING CLASSES (Optional) -->
<!-- ============================================================ -->

<style>
    /* Highlight menu dengan substitusi */
    .menu-substituted {
        background-color: #f0fdf4;
        border-left: 3px solid #22c55e;
    }
    
    /* Highlight menu dengan alergi */
    .menu-allergen {
        background-color: #fef2f2;
        border-left: 3px solid #ef4444;
    }
    
    /* Badge untuk bahan substitusi */
    .badge-substitusi {
        display: inline-block;
        background-color: #dcfce7;
        color: #166534;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }
</style>

<!-- ============================================================ -->
<!-- NOTES -->
<!-- ============================================================ -->

<!--
CATATAN PENTING:

1. Format Output
   - Single bahan: "Telur Fuyung Hai (bahan substitusi: Ikan)"
   - Multiple bahan: "Telur Fuyung Hai (bahan substitusi: Ayam, Ikan, Tahu)"

2. Warna Status
   - ⚠️ Alergi: Red (#ef4444)
   - ✓ Disubstitusi: Green (#22c55e)
   - ✓ OK: Green (#22c55e)

3. Aksi Button
   - Muncul hanya saat status "terindikasi_alergi" dan belum disubstitusi
   - Klik akan membuka form: /substitusi?pasien_id=X&rekomendasi_detail_id=Y

4. Database Fields
   - is_substituted: true/false
   - substitusi_data: JSON array ID bahan [11, 3, 4]
   - catatan: "Substitusi ke bahan dasar: Ikan, Ayam, Tahu"

5. Relationship
   - detail (RekomendasiMenuDetail)
   - detail->substitusi_data = JSON array
   - detail->catatan = Human-readable text
-->
