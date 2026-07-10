@extends('layouts.app')

@section('content')

<div class="mb-6">
    <a href="/rekomendasi-menu-issues" class="text-blue-500 hover:text-blue-700">← Kembali ke Daftar Masalah</a>
</div>

<h1 class="text-3xl font-bold mb-2">🔄 Tentukan Substitusi Bahan Dasar</h1>

<!-- Info Pasien -->
<div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-6">
    <p class="text-blue-900"><strong>Pasien:</strong> {{ $issue->pasien->nama_pasien }}</p>
    <p class="text-blue-900"><strong>Waktu Makan:</strong> {{ ucfirst($issue->rekomendasiMenuDetail->waktu_makan) }}</p>
</div>

<!-- Info Masalah Menu -->
<div class="grid md:grid-cols-2 gap-6 mb-6">
    <!-- Menu Bermasalah -->
    <div class="bg-red-50 p-4 rounded-lg border border-red-200">
        <h3 class="text-lg font-bold text-red-900 mb-4">❌ Menu Bermasalah</h3>
        <p class="font-semibold text-lg mb-2">{{ $resepAsli->nama_resep }}</p>
        <div class="text-sm text-red-800 space-y-1">
            <p><strong>Jenis:</strong> {{ ucfirst($issue->jenis_masalah) }}</p>
            <p><strong>Deskripsi:</strong> {{ $issue->deskripsi }}</p>
        </div>
    </div>

    <!-- Info Jenis Resep -->
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
        <h3 class="text-lg font-bold text-blue-900 mb-4">ℹ️ Informasi</h3>
        <div class="text-sm text-blue-800 space-y-1">
            <p><strong>Jenis Menu:</strong> 
                @switch($resepAsli->jenis)
                    @case('lauk')
                        <span class="bg-orange-100 px-2 py-1 rounded">🍗 Lauk</span>
                        @break
                    @case('karbo')
                        <span class="bg-yellow-100 px-2 py-1 rounded">🍚 Karbo</span>
                        @break
                    @case('sayur')
                        <span class="bg-green-100 px-2 py-1 rounded">🥬 Sayur</span>
                        @break
                    @case('buah')
                        <span class="bg-pink-100 px-2 py-1 rounded">🍎 Buah</span>
                        @break
                @endswitch
            </p>
            <p><strong>Kategori Masak Saat Ini:</strong> {{ ucfirst($issue->rekomendasiMenuDetail->kategori_masak) }}</p>
        </div>
    </div>
</div>

<!-- Form Substitusi -->
<div class="bg-white p-6 rounded-lg shadow border border-gray-200">
    <h2 class="text-2xl font-bold mb-6">✅ Pilih Bahan Dasar Pengganti</h2>
    
    @if(empty($bahanPengganti))
        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
            <p class="text-yellow-800 font-semibold">Tidak ada opsi bahan pengganti yang tersedia untuk {{ $bahanAlergi->nama_bahan ?? 'bahan ini' }}</p>
        </div>
    @else
        <form action="/rekomendasi-menu-issues/{{ $issue->id }}/store-substitution" method="POST">
            @csrf

            <!-- Info Bahan Alergi -->
            @if($bahanAlergi)
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-900"><strong>🚫 Bahan yang menyebabkan masalah:</strong> {{ $bahanAlergi->nama_bahan }}</p>
                </div>
            @endif

            <!-- Pilih Bahan Pengganti -->
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">Pilih Bahan Pengganti (Pilih 1 Opsi)</label>
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @foreach($bahanPengganti as $bahan)
                        <label class="flex items-start p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50">
                            <input type="radio" name="bahan_makanan_id" value="{{ $bahan['id'] }}" class="mt-1" required>
                            <div class="ml-3">
                                <p class="font-semibold">{{ $bahan['nama'] }}</p>
                                @if($bahan['kelompok_protein'])
                                    <p class="text-sm text-gray-600">{{ $bahan['kelompok_protein'] }}</p>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Pilih Kategori Masak -->
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">Kategori Masak</label>
                <div class="bg-blue-50 p-3 rounded-lg mb-3 border border-blue-200">
                    <p class="text-sm text-blue-800">
                        <strong>💡 Disarankan:</strong> 
                        @switch($suggestedKategori)
                            @case('rendah_gula')
                                <span class="bg-orange-100 px-2 py-1 rounded text-orange-900 font-semibold">🍎 Rendah Gula</span>
                                @break
                            @case('rendah_garam')
                                <span class="bg-blue-100 px-2 py-1 rounded text-blue-900 font-semibold">🧂 Rendah Garam</span>
                                @break
                            @case('rendah_lemak')
                                <span class="bg-green-100 px-2 py-1 rounded text-green-900 font-semibold">🥤 Rendah Lemak</span>
                                @break
                            @default
                                <span class="bg-gray-100 px-2 py-1 rounded text-gray-900 font-semibold">🍽️ Normal</span>
                        @endswitch
                        (Berdasarkan aturan diet pasien)
                    </p>
                </div>
                <select name="kategori_masak" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="normal" {{ $suggestedKategori === 'normal' ? 'selected' : '' }}>🍽️ Normal</option>
                    <option value="rendah_gula" {{ $suggestedKategori === 'rendah_gula' ? 'selected' : '' }}>🍎 Rendah Gula</option>
                    <option value="rendah_garam" {{ $suggestedKategori === 'rendah_garam' ? 'selected' : '' }}>🧂 Rendah Garam</option>
                    <option value="rendah_lemak" {{ $suggestedKategori === 'rendah_lemak' ? 'selected' : '' }}>🥤 Rendah Lemak</option>
                </select>
            </div>

            <!-- Catatan Ahli Gizi -->
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">Catatan Ahli Gizi</label>
                <textarea name="catatan_ahli_gizi" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Tuliskan alasan atau catatan untuk substitusi ini..."></textarea>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex gap-4">
                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 font-semibold">
                    ✅ Simpan Substitusi
                </button>
                <a href="/rekomendasi-menu-issues" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 font-semibold">
                    Batal
                </a>
            </div>
        </form>

        <!-- Tombol Reject -->
        <div class="mt-8 pt-6 border-t border-gray-200">
            <h3 class="text-lg font-bold mb-4">⚠️ Atau Tolak Substitusi</h3>
            <form action="/rekomendasi-menu-issues/{{ $issue->id }}/reject" method="POST" onsubmit="return confirm('Yakin ingin menolak substitusi? Menu awal akan tetap digunakan.');">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2">Alasan Penolakan</label>
                    <textarea name="alasan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Jelaskan mengapa substitusi ditolak..." required></textarea>
                </div>
                <button type="submit" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 font-semibold">
                    ❌ Tolak Substitusi
                </button>
            </form>
        </div>
    @endif
</div>

@endsection
