<!-- 
INTEGRASI SUBSTITUSI BAHAN - Tambahkan ke rekomendasi-detail.blade.php
Tempatkan di dalam loop menu untuk setiap waktu makan

OUTPUT FORMAT: "Menu (bahan substitusi: bahan1, bahan2)"
Contoh: "Telur Fuyung Hai (bahan substitusi: Ikan)"
-->

<!-- JIKA STATUS ALERGI & BELUM DISUBSTITUSI -->
@if($statusDb === 'terindikasi_alergi' && !$isSubstituted)
    <div class="mt-3 flex gap-2">
        <a href="{{ route('substitusi.index') }}?pasien_id={{ $pasien->id }}&rekomendasi_detail_id={{ $detail->id ?? '' }}"
           class="text-xs bg-orange-500 text-white px-3 py-1 rounded hover:bg-orange-600 inline-flex items-center gap-1">
            🔄 Ganti Bahan
        </a>
        <button type="button" 
                class="text-xs bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                onclick="if(confirm('Yakin ingin menolak menu ini?')) { location.href='/rekomendasi-menu-issues/{{ $detail->id ?? '' }}/reject'; }">
            ❌ Tolak
        </button>
    </div>
@endif

<!-- JIKA SUDAH DISUBSTITUSI -->
@if($isSubstituted && $detail && $detail->substitusi_data)
    @php
        $bahanIds = json_decode($detail->substitusi_data, true);
        $bahanNames = \App\Models\BahanMakanan::whereIn('id', $bahanIds)->pluck('nama_bahan')->toArray();
        $bahanText = implode(', ', $bahanNames);
    @endphp
    
    <!-- UPDATE DISPLAY MENU -->
    <div class="text-sm text-green-700 font-semibold mt-2">
        {{ $item['resep'] }} <span class="text-green-600">(bahan substitusi: {{ $bahanText }})</span>
    </div>
@endif
