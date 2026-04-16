@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Rekomendasi Menu Pasien</h1>

<!-- Tombol Analisis Semua Pasien -->
<div class="mb-6">
    <button id="analyzeAllBtn" class="bg-blue-500 text-white px-6 py-3 rounded hover:bg-blue-600 font-semibold transition">
        🔄 Analisis Semua Pasien
    </button>
    <div id="analyzeStatus" class="mt-2 hidden"></div>
</div>

<div class="bg-white p-6 rounded shadow">

    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left p-3">Nama</th>
                <th class="text-left p-3">Umur</th>
                <th class="text-left p-3">Status</th>
                <th class="text-left p-3">Tanggal Analisis</th>
                <th class="text-left p-3">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pasiens as $pasien)

                @php
                    $rek = $pasien->rekomendasiMenu->first();
                @endphp

                <tr class="border-b hover:bg-gray-50">

                    <!-- NAMA -->
                    <td class="p-3 font-medium">
                        {{ $pasien->nama }}
                    </td>

                    <!-- UMUR -->
                    <td class="p-3">
                        {{ $pasien->umur }} tahun
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">
                        @if($rek)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded text-sm font-semibold">
                                ✔ Sudah Dianalisis
                            </span>
                        @else
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded text-sm">
                                Belum Dianalisis
                            </span>
                        @endif
                    </td>

                    <!-- TANGGAL -->
                    <td class="p-3 text-sm text-gray-600">
                        @if($rek && $rek->tanggal_generate)
                            {{ \Carbon\Carbon::parse($rek->tanggal_generate)->format('d M Y') }}
                        @else
                            -
                        @endif
                    </td>

                    <!-- AKSI -->
                    <td class="p-3 flex gap-2">
                        <a href="/rekomendasi/{{ $pasien->id }}"
                           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 text-sm">
                            Analisis
                        </a>
                        
                        @if($rek)
                            <a href="/rekomendasi/{{ $pasien->id }}/menu"
                               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-sm">
                                Lihat Menu
                            </a>
                        @endif
                    </td>

                </tr>

            @endforeach
        </tbody>
    </table>

</div>

<script>
    document.getElementById('analyzeAllBtn').addEventListener('click', async function() {
        const btn = this;
        const statusDiv = document.getElementById('analyzeStatus');
        
        // Disable button dan tampilkan loading
        btn.disabled = true;
        btn.innerHTML = '⏳ Sedang menganalisis...';
        statusDiv.classList.remove('hidden');
        statusDiv.innerHTML = '<div class="bg-blue-100 text-blue-700 px-4 py-3 rounded">Memproses analisis untuk semua pasien...</div>';
        
        try {
            // Ambil CSRF token dengan safety check
            const csrfTokenElement = document.querySelector('meta[name="csrf-token"]');
            if (!csrfTokenElement) {
                throw new Error('CSRF token tidak ditemukan di halaman');
            }
            
            const csrfToken = csrfTokenElement.content;
            
            const response = await fetch('/rekomendasi/analyze-all-patients', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                statusDiv.innerHTML = `
                    <div class="bg-green-100 text-green-700 px-4 py-3 rounded">
                        <strong>✔ Analisis Berhasil!</strong><br>
                        Total Pasien: ${data.summary.total_pasien}<br>
                        Berhasil: ${data.summary.berhasil}<br>
                        Gagal: ${data.summary.gagal}
                        ${data.errors && data.errors.length > 0 ? '<br><strong>Errors:</strong><br>' + data.errors.map(e => `- ${e.nama_pasien}: ${e.error}`).join('<br>') : ''}
                    </div>
                `;
                // Reload halaman setelah 2 detik
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                statusDiv.innerHTML = `<div class="bg-red-100 text-red-700 px-4 py-3 rounded"><strong>✗ Gagal!</strong> ${data.message}</div>`;
            }
        } catch (error) {
            console.error('Error:', error);
            statusDiv.innerHTML = `<div class="bg-red-100 text-red-700 px-4 py-3 rounded"><strong>✗ Error!</strong> ${error.message}</div>`;
        } finally {
            btn.disabled = false;
            btn.innerHTML = '🔄 Analisis Semua Pasien';
        }
    });
</script>

@endsection