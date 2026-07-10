@extends('layouts.app')

@section('content')

<h1 class="page-title mb-4" style="font-size:18px;">Rekomendasi Menu Pasien</h1>

<!-- Tombol Analisis Semua Pasien & Daftar Masalah Menu -->
<div class="mb-3 flex items-center justify-between">
    <div class="flex gap-3">
        <button id="analyzeAllBtn" class="btn-primary">
            Analisis Semua Pasien
        </button>
        <a href="/rekomendasi-menu-issues" 
           class="btn-secondary inline-flex items-center">
            Daftar Alergi
        </a>
        <button id="openTabelRingkasan" class="btn-secondary">
            Tabel Ringkasan
        </button>
    </div>
</div>

<div id="analyzeStatus" class="mb-6 hidden"></div>

<!-- ==================== -->
<!-- MODAL TABEL RINGKASAN -->
<!-- ==================== -->
<div id="modalTabelRingkasan" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.55);padding:20px;box-sizing:border-box;">
    <div style="background:#fff;margin:0 auto;border-radius:12px;max-width:98vw;width:1100px;max-height:calc(100vh - 40px);box-shadow:0 20px 60px rgba(0,0,0,0.25);display:flex;flex-direction:column;">
        <!-- Header Modal -->
        <div style="background:linear-gradient(135deg,#4f46e5,#7c3aed);padding:18px 24px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
            <div>
                <h2 style="color:#fff;font-size:17px;font-weight:700;margin:0;">Tabel Ringkasan Rekomendasi Menu Pasien</h2>
                <p style="color:rgba(255,255,255,0.75);font-size:12px;margin:4px 0 0;">Semua pasien – menu pagi, siang &amp; sore hari ini</p>
            </div>
            <button id="closeTabelRingkasan" style="background:rgba(255,255,255,0.2);border:none;color:#fff;border-radius:8px;padding:6px 14px;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
        </div>

        <!-- Stats bar -->
        @php
            $totalPasien = $pasiens->count();
            $pasienDenganAlergi = 0;
            $dietCount = [];
            foreach($pasiens as $p) {
                $rek = $p->rekomendasiMenu->first();
                if ($rek) {
                    $catatan = json_decode($rek->catatan, true);
                    $menu = $catatan['menu'] ?? [];
                    $hasAlergi = false;
                    foreach(['pagi','siang','sore'] as $w) {
                        foreach(($menu[$w] ?? []) as $m) {
                            if(($m['status'] ?? '') === 'terindikasi_alergi') { $hasAlergi = true; break 2; }
                        }
                    }
                    if($hasAlergi) $pasienDenganAlergi++;
                }
                $dietNama = $p->dietPasien->first()?->jenisDiet?->nama_diet ?? 'Normal';
                $dietCount[$dietNama] = ($dietCount[$dietNama] ?? 0) + 1;
            }
        @endphp
        <div style="background:#f8f7ff;padding:14px 24px;display:flex;gap:28px;border-bottom:1px solid #e5e7eb;flex-shrink:0;">
            <div style="text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#4f46e5;">{{ $totalPasien }}</div>
                <div style="font-size:11px;color:#6b7280;">pasien ditampilkan</div>
            </div>
            @foreach($dietCount as $dietNama => $cnt)
            <div style="text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#059669;">{{ $cnt }}</div>
                <div style="font-size:11px;color:#6b7280;">{{ $dietNama }}</div>
            </div>
            @endforeach
            <div style="text-align:center;">
                <div style="font-size:22px;font-weight:800;color:#dc2626;">{{ $pasienDenganAlergi }}</div>
                <div style="font-size:11px;color:#dc2626;">indikasi alergi</div>
            </div>
        </div>

        <!-- Tabel -->
        <div style="overflow:auto;flex:1;padding:0;">
            <table style="width:100%;border-collapse:separate;border-spacing:0;font-size:13px;">
                <thead style="position:sticky;top:0;z-index:10;">
                    <tr style="background:#f9fafb;">
                        <th style="padding:12px 16px;text-align:left;color:#6b7280;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">#</th>
                        <th style="padding:12px 16px;text-align:left;color:#6b7280;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">Pasien</th>
                        <th style="padding:12px 16px;text-align:left;color:#6b7280;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">Diet</th>
                        <th style="padding:12px 16px;text-align:left;color:#111827;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">Pagi</th>
                        <th style="padding:12px 16px;text-align:left;color:#111827;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">Siang</th>
                        <th style="padding:12px 16px;text-align:left;color:#111827;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">Sore</th>
                        <th style="padding:12px 16px;text-align:left;color:#6b7280;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">Hasil</th>
                        <th style="padding:12px 16px;text-align:left;color:#6b7280;font-weight:600;white-space:nowrap;border-bottom:2px solid #e5e7eb;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pasiens as $idx => $p)
                        @php
                            $rek = $p->rekomendasiMenu->first();
                            $catatan = $rek ? json_decode($rek->catatan, true) : null;
                            $menu = $catatan['menu'] ?? [];
                            $skor = $rek ? round($rek->skor) : null;
                            $dietNama = $p->dietPasien->first()?->jenisDiet?->nama_diet ?? null;

                            // Cek alergi dari JSON catatan
                            $hasAlergi = false;
                            foreach(['pagi','siang','sore'] as $w) {
                                foreach(($menu[$w] ?? []) as $m) {
                                    if(($m['status'] ?? '') === 'terindikasi_alergi') { $hasAlergi = true; break 2; }
                                }
                            }

                            // Kumpulkan pasangan substitusi dari rekomendasiMenuDetails
                            // Format: [ ['menu' => 'Telur Fuyung Hai', 'ke' => 'Ikan', 'sudah' => true], ... ]
                            $hasilSubstitusi = [];
                            if ($rek) {
                                foreach ($rek->rekomendasiMenuDetails as $det) {
                                    if ($det->status === 'terindikasi_alergi' || $det->is_substituted) {
                                        $namaMenu = $det->resepMakanan->nama_resep ?? '-';
                                        if ($det->is_substituted) {
                                            // Ambil nama bahan substitusi dari kolom catatan
                                            // Format catatan: "Substitusi ke bahan dasar: Ikan, Tempe"
                                            $catatanDetail = $det->catatan ?? '';
                                            $namaSubstitusi = null;
                                            if (str_contains(strtolower($catatanDetail), 'substitusi')) {
                                                // Ambil bagian setelah titik dua
                                                $parts = explode(':', $catatanDetail, 2);
                                                $namaSubstitusi = trim($parts[1] ?? $catatanDetail);
                                            } else {
                                                $namaSubstitusi = $catatanDetail ?: null;
                                            }
                                            $hasilSubstitusi[] = [
                                                'menu'  => $namaMenu,
                                                'ke'    => $namaSubstitusi,
                                                'sudah' => true,
                                            ];
                                        } elseif ($det->status === 'terindikasi_alergi') {
                                            $hasilSubstitusi[] = [
                                                'menu'  => $namaMenu,
                                                'ke'    => null,
                                                'sudah' => false,
                                            ];
                                        }
                                    }
                                }
                            }

                            // Warna diet badge
                            $dietColor = match(strtolower($dietNama ?? '')) {
                                'rendah garam', 'rendah_garam' => '#4f46e5',
                                'rendah lemak', 'rendah_lemak' => '#0891b2',
                                'rendah gula', 'rendah_gula'  => '#7c3aed',
                                'tinggi protein', 'tinggi_protein' => '#059669',
                                default => '#059669',
                            };

                            // Buat lookup map: [waktu_makan][resep_id] => kategori_masak
                            // agar bisa tampilkan badge per menu item
                            $detailMap = [];
                            if ($rek) {
                                foreach ($rek->rekomendasiMenuDetails as $det) {
                                    $detailMap[$det->waktu_makan][$det->resep_makanan_id] = $det->kategori_masak;
                                }
                            }

                            // Helper: label & warna badge kategori_masak
                            $badgeConfig = [
                                'rendah_garam'  => ['label' => 'Rendah Garam',   'bg' => '#eff6ff', 'color' => '#2563eb', 'border' => '#bfdbfe'],
                                'rendah_lemak'  => ['label' => 'Rendah Lemak',   'bg' => '#f0f9ff', 'color' => '#0369a1', 'border' => '#bae6fd'],
                                'rendah_gula'   => ['label' => 'Rendah Gula',    'bg' => '#faf5ff', 'color' => '#7c3aed', 'border' => '#ddd6fe'],
                                'rendah_kalori' => ['label' => 'Rendah Kalori',  'bg' => '#fff7ed', 'color' => '#ea580c', 'border' => '#fed7aa'],
                                'tinggi_protein'=> ['label' => 'Tinggi Protein', 'bg' => '#f0fdf4', 'color' => '#16a34a', 'border' => '#bbf7d0'],
                                'exclude'       => ['label' => 'Exclude',        'bg' => '#fef2f2', 'color' => '#dc2626', 'border' => '#fecaca'],
                            ];
                        @endphp
                        <tr style="border-bottom:1px solid #f3f4f6;{{ $loop->even ? 'background:#fafafa;' : '' }}">
                            <td style="padding:12px 16px;color:#9ca3af;font-weight:600;">{{ $idx + 1 }}</td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:700;color:#111827;">{{ $p->nama }}</div>
                                <div style="font-size:11px;color:#9ca3af;">📋 RM: {{ $p->no_rm ?? '-' }}</div>
                            </td>
                            <td style="padding:12px 16px;">
                                @if($dietNama)
                                    <span style="background:{{ $dietColor }}15;color:{{ $dietColor }};border:1px solid {{ $dietColor }}30;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;white-space:nowrap;">
                                        {{ $dietNama }}
                                    </span>
                                @else
                                    <span style="color:#9ca3af;font-size:12px;">Normal</span>
                                @endif
                            </td>

                            {{-- PAGI --}}
                            <td style="padding:12px 16px;max-width:220px;">
                                @if(!empty($menu['pagi']))
                                    <div style="display:flex;flex-direction:column;gap:5px;">
                                        @foreach($menu['pagi'] as $m)
                                            @php
                                                $isAlergi   = ($m['status'] ?? '') === 'terindikasi_alergi';
                                                $resepId    = $m['resep_id'] ?? null;
                                                $kategori   = $resepId ? ($detailMap['pagi'][$resepId] ?? null) : null;
                                                $badge      = ($kategori && $kategori !== 'normal') ? ($badgeConfig[$kategori] ?? null) : null;
                                            @endphp
                                            <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
                                                <span style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid;white-space:nowrap;
                                                    {{ $isAlergi
                                                        ? 'color:#dc2626;border-color:#fca5a5;text-decoration:line-through;background:#fff5f5;'
                                                        : 'color:#374151;background:#fff;border-color:#e5e7eb;' }}">
                                                    {{ $m['resep'] }}
                                                </span>
                                                @if($badge)
                                                    <span style="font-size:9.5px;padding:2px 6px;border-radius:999px;font-weight:600;white-space:nowrap;
                                                        background:{{ $badge['bg'] }};color:{{ $badge['color'] }};border:1px solid {{ $badge['border'] }};">
                                                        {{ $badge['label'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color:#d1d5db;font-size:12px;">-</span>
                                @endif
                            </td>

                            {{-- SIANG --}}
                            <td style="padding:12px 16px;max-width:220px;">
                                @if(!empty($menu['siang']))
                                    <div style="display:flex;flex-direction:column;gap:5px;">
                                        @foreach($menu['siang'] as $m)
                                            @php
                                                $isAlergi   = ($m['status'] ?? '') === 'terindikasi_alergi';
                                                $resepId    = $m['resep_id'] ?? null;
                                                $kategori   = $resepId ? ($detailMap['siang'][$resepId] ?? null) : null;
                                                $badge      = ($kategori && $kategori !== 'normal') ? ($badgeConfig[$kategori] ?? null) : null;
                                            @endphp
                                            <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
                                                <span style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid;white-space:nowrap;
                                                    {{ $isAlergi
                                                        ? 'color:#dc2626;border-color:#fca5a5;text-decoration:line-through;background:#fff5f5;'
                                                        : 'color:#374151;background:#fff;border-color:#e5e7eb;' }}">
                                                    {{ $m['resep'] }}
                                                </span>
                                                @if($badge)
                                                    <span style="font-size:9.5px;padding:2px 6px;border-radius:999px;font-weight:600;white-space:nowrap;
                                                        background:{{ $badge['bg'] }};color:{{ $badge['color'] }};border:1px solid {{ $badge['border'] }};">
                                                        {{ $badge['label'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color:#d1d5db;font-size:12px;">-</span>
                                @endif
                            </td>

                            {{-- SORE --}}
                            <td style="padding:12px 16px;max-width:220px;">
                                @if(!empty($menu['sore']))
                                    <div style="display:flex;flex-direction:column;gap:5px;">
                                        @foreach($menu['sore'] as $m)
                                            @php
                                                $isAlergi   = ($m['status'] ?? '') === 'terindikasi_alergi';
                                                $resepId    = $m['resep_id'] ?? null;
                                                $kategori   = $resepId ? ($detailMap['sore'][$resepId] ?? null) : null;
                                                $badge      = ($kategori && $kategori !== 'normal') ? ($badgeConfig[$kategori] ?? null) : null;
                                            @endphp
                                            <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
                                                <span style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid;white-space:nowrap;
                                                    {{ $isAlergi
                                                        ? 'color:#dc2626;border-color:#fca5a5;text-decoration:line-through;background:#fff5f5;'
                                                        : 'color:#374151;background:#fff;border-color:#e5e7eb;' }}">
                                                    {{ $m['resep'] }}
                                                </span>
                                                @if($badge)
                                                    <span style="font-size:9.5px;padding:2px 6px;border-radius:999px;font-weight:600;white-space:nowrap;
                                                        background:{{ $badge['bg'] }};color:{{ $badge['color'] }};border:1px solid {{ $badge['border'] }};">
                                                        {{ $badge['label'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color:#d1d5db;font-size:12px;">-</span>
                                @endif
                            </td>

                            {{-- HASIL --}}
                            <td style="padding:12px 16px;min-width:160px;">
                                @if(!$rek)
                                    <span style="color:#d1d5db;font-size:12px;">-</span>
                                @elseif($hasAlergi && count($hasilSubstitusi) > 0)
                                    {{-- Ada substitusi: tampilkan pasangan menu alergen → bahan pengganti --}}
                                    <div style="display:flex;flex-direction:column;gap:6px;">
                                        @foreach($hasilSubstitusi as $hs)
                                            <div style="display:flex;align-items:flex-start;gap:5px;flex-wrap:wrap;">
                                                <span style="font-size:11px;font-weight:600;
                                                    {{ $hs['sudah'] ? 'color:#6b7280;text-decoration:line-through;' : 'color:#dc2626;' }}">
                                                    {{ $hs['menu'] }}
                                                </span>
                                                <span style="color:#9ca3af;font-size:13px;font-weight:700;flex-shrink:0;">→</span>
                                                @if($hs['sudah'] && $hs['ke'])
                                                    <span style="font-size:11px;color:#059669;font-weight:700;">
                                                        {{ $hs['ke'] }}
                                                    </span>
                                                @elseif($hs['sudah'])
                                                    <span style="font-size:11px;color:#059669;font-weight:600;font-style:italic;">Sudah diganti</span>
                                                @else
                                                    <span style="font-size:11px;color:#d97706;font-weight:600;font-style:italic;">Belum diganti</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif($hasAlergi)
                                    {{-- Alergi ada tapi detail belum tersedia --}}
                                    <span style="font-size:11px;color:#d97706;font-weight:600;">⚠ Perlu substitusi</span>
                                @else
                                    {{-- Tidak ada alergi: kosongkan --}}
                                    <span style="color:#d1d5db;font-size:12px;">-</span>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td style="padding:12px 16px;">
                                @if(!$rek)
                                    <span style="color:#9ca3af;font-size:12px;">Belum dianalisis</span>
                                @elseif($hasAlergi)
                                    <span style="display:inline-flex;align-items:center;gap:5px;color:#dc2626;font-size:12px;font-weight:600;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                                        Ada alergi
                                    </span>
                                @else
                                    <span style="display:inline-flex;align-items:center;gap:5px;color:#059669;font-size:12px;font-weight:600;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div style="padding:14px 24px;text-align:right;border-top:1px solid #e5e7eb;">
            <button id="closeTabelRingkasanFooter" style="background:#6b7280;color:#fff;border:none;padding:8px 20px;border-radius:8px;cursor:pointer;font-size:13px;">Tutup</button>
        </div>
    </div>
</div>

<script>
    // Modal Tabel Ringkasan
    document.getElementById('openTabelRingkasan').addEventListener('click', function() {
        document.getElementById('modalTabelRingkasan').style.display = 'block';
        document.body.style.overflow = 'hidden';
    });
    function closeTabelModal() {
        document.getElementById('modalTabelRingkasan').style.display = 'none';
        document.body.style.overflow = '';
    }
    document.getElementById('closeTabelRingkasan').addEventListener('click', closeTabelModal);
    document.getElementById('closeTabelRingkasanFooter').addEventListener('click', closeTabelModal);
    document.getElementById('modalTabelRingkasan').addEventListener('click', function(e) {
        if (e.target === this) closeTabelModal();
    });
</script>

<div class="card p-4">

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
                    $rek = $pasien->rekomendasiMenu
                        ->sortByDesc('tanggal_generate')
                        ->first();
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
                            <span class="badge badge-success">
                                Sudah Dianalisis
                            </span>
                        @else
                            <span class="badge badge-muted">
                                Belum Dianalisis
                            </span>
                        @endif
                    </td>

                    <!-- TANGGAL -->
                    <td class="p-3" style="font-size:13px;color:#6b7280;">
                        @if($rek && $rek->tanggal_generate)
                            {{ \Carbon\Carbon::parse($rek->tanggal_generate)->format('d M Y') }}
                        @else
                            -
                        @endif
                    </td>

                    <!-- AKSI -->
                    <td class="p-3 flex gap-2 items-center">
                        <a href="/rekomendasi/{{ $pasien->id }}"
                           class="btn-primary"
                           style="font-size:12px;padding:4px 12px;">
                            Analisis
                        </a>
                        
                        @if($rek)
                            <a href="/rekomendasi/{{ $pasien->id }}/menu"
                               class="btn-secondary"
                               style="font-size:12px;padding:4px 12px;">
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
        btn.innerHTML = 'Sedang menganalisis...';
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
                        <strong>Analisis Berhasil!</strong><br>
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
            btn.innerHTML = 'Analisis Semua Pasien';
        }
    });
</script>

@endsection