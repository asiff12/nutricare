@extends('layouts.app')

@section('content')

<div class="mb-6">
    <a href="/rekomendasi" class="text-blue-500 hover:text-blue-700">← Kembali</a>
</div>

<h1 class="text-3xl font-bold mb-2">📦 Dapur & Produksi</h1>
<p class="text-gray-600 mb-6">
    Tanggal: <span class="font-bold text-blue-600">{{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</span>
    | Total Rekomendasi: <span class="font-bold">{{ $jumlahRecipe ?? 0 }}</span>
</p>

<!-- Filter Waktu Makan -->
<div class="bg-white p-4 rounded-lg shadow mb-6 no-print">
    <form method="GET" id="filterForm" class="flex gap-3 items-end">
        <div>
            <label class="block text-sm font-bold mb-2">Pilih Waktu Makan</label>
            <select name="waktu_makan" class="px-3 py-2 border border-gray-300 rounded-lg" onchange="document.getElementById('filterForm').submit()">
                <option value="semua" {{ $waktuMakanFilter === 'semua' ? 'selected' : '' }}>Semua</option>
                <option value="pagi" {{ $waktuMakanFilter === 'pagi' ? 'selected' : '' }}>🌅 Pagi</option>
                <option value="siang" {{ $waktuMakanFilter === 'siang' ? 'selected' : '' }}>☀️ Siang</option>
                <option value="malam" {{ $waktuMakanFilter === 'malam' ? 'selected' : '' }}>🌙 Malam</option>
            </select>
        </div>
    </form>
</div>

<!-- Tabs Navigation -->
<div class="mb-6 border-b border-gray-200 no-print">
    <div class="flex gap-8">
        <button class="tab-button active py-3 px-4 font-semibold text-blue-600 border-b-2 border-blue-600" data-tab="bahan" onclick="switchTab('bahan')">
            🛒 Kebutuhan Bahan
        </button>
        <button class="tab-button py-3 px-4 font-semibold text-gray-600 hover:text-gray-900" data-tab="menu" onclick="switchTab('menu')">
            👨‍🍳 Produksi Menu
        </button>
    </div>
</div>

<!-- TAB 1: KEBUTUHAN BAHAN -->
<div id="tab-bahan" class="tab-content">
    @if(empty($kebutuhanBahan))
        <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200">
            <p class="text-yellow-800 font-semibold">ℹ️ Tidak ada kebutuhan bahan</p>
        </div>
    @else
        <!-- Summary Card - Total per Satuan -->
        <div class="grid md:grid-cols-4 gap-4 mb-6 no-print">
            @if($totalPerSatuan['gram'] > 0)
                <div class="bg-white p-4 rounded-lg shadow">
                    <p class="text-gray-600 text-sm">Total Gram</p>
                    <p class="text-3xl font-bold text-blue-600">{{ number_format($totalPerSatuan['gram'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">gram</p>
                </div>
            @endif
            
            @if($totalPerSatuan['ml'] > 0)
                <div class="bg-white p-4 rounded-lg shadow">
                    <p class="text-gray-600 text-sm">Total ML</p>
                    <p class="text-3xl font-bold text-green-600">{{ number_format($totalPerSatuan['ml'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">ml</p>
                </div>
            @endif
            
            @if($totalPerSatuan['pcs'] > 0)
                <div class="bg-white p-4 rounded-lg shadow">
                    <p class="text-gray-600 text-sm">Total PCS</p>
                    <p class="text-3xl font-bold text-purple-600">{{ number_format($totalPerSatuan['pcs'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">pcs</p>
                </div>
            @endif
            
            @if($totalPerSatuan['porsi'] > 0)
                <div class="bg-white p-4 rounded-lg shadow">
                    <p class="text-gray-600 text-sm">Total Porsi</p>
                    <p class="text-3xl font-bold text-orange-600">{{ number_format($totalPerSatuan['porsi'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">porsi</p>
                </div>
            @endif
            
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-gray-600 text-sm">Total Jenis Bahan</p>
                <p class="text-3xl font-bold text-indigo-600">{{ $jumlahBahan }}</p>
            </div>
        </div>

        <!-- Tabel Kebutuhan Bahan -->
        <div id="printable-content-bahan" class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="text-left p-4">No</th>
                        <th class="text-left p-4">Nama Bahan</th>
                        <th class="text-right p-4">Jumlah</th>
                        <th class="text-left p-4">Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kebutuhanBahan as $index => $bahan)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4 font-semibold text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-4 font-semibold">{{ $bahan['nama'] }}</td>
                            <td class="p-4 text-right font-bold text-lg text-blue-600">
                                {{ number_format($bahan['jumlah'], 2, ',', '.') }}
                            </td>
                            <td class="p-4 text-gray-600">{{ $bahan['satuan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Print Button -->
        <div class="mt-6 no-print">
            <button onclick="printContent('bahan')" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                🖨️ Cetak Kebutuhan Bahan
            </button>
        </div>
    @endif
</div>

<!-- TAB 2: PRODUKSI MENU -->
<div id="tab-menu" class="tab-content hidden">
    @if(empty($produksiMenu))
        <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200">
            <p class="text-yellow-800 font-semibold">ℹ️ Tidak ada produksi menu</p>
        </div>
    @else
        <!-- Summary Card -->
        <div class="bg-white p-4 rounded-lg shadow mb-6 no-print">
            <p class="text-gray-600 text-sm">Total Menu Diproduksi</p>
            <p class="text-3xl font-bold text-blue-600">{{ $jumlahMenu }}</p>
        </div>

        <!-- Tabel Produksi Menu -->
        <div id="printable-content-menu" class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="text-left p-4">No</th>
                        <th class="text-left p-4">Nama Menu</th>
                        <th class="text-left p-4">Kategori Masak</th>
                        <th class="text-left p-4">Waktu Makan</th>
                        <th class="text-right p-4">Jumlah Porsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produksiMenu as $index => $menu)
                        @php
                            $kategoriLabel = match($menu['kategori_masak']) {
                                'rendah_gula' => '🍎 Rendah Gula',
                                'rendah_garam' => '🧂 Rendah Garam',
                                'rendah_lemak' => '🥤 Rendah Lemak',
                                default => '🍽️ Normal',
                            };
                            $kategoriColor = match($menu['kategori_masak']) {
                                'rendah_gula' => 'bg-orange-100 text-orange-900',
                                'rendah_garam' => 'bg-blue-100 text-blue-900',
                                'rendah_lemak' => 'bg-green-100 text-green-900',
                                default => 'bg-gray-100 text-gray-900',
                            };
                            
                            $waktuLabel = match($menu['waktu_makan']) {
                                'pagi' => '🌅 Pagi',
                                'siang' => '☀️ Siang',
                                'malam' => '🌙 Malam',
                                default => $menu['waktu_makan'],
                            };
                        @endphp
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4 font-semibold text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-4 font-semibold">{{ $menu['nama_resep'] }}</td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $kategoriColor }}">
                                    {{ $kategoriLabel }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-600">{{ $waktuLabel }}</td>
                            <td class="p-4 text-right font-bold text-lg text-blue-600">
                                {{ $menu['jumlah_porsi'] }} porsi
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Print Button -->
        <div class="mt-6 no-print">
            <button onclick="printContent('menu')" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                🖨️ Cetak Produksi Menu
            </button>
        </div>
    @endif
</div>

<script>
function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active state from all buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('active', 'text-blue-600', 'border-b-2', 'border-blue-600');
        btn.classList.add('text-gray-600');
    });
    
    // Show selected tab
    document.getElementById('tab-' + tabName).classList.remove('hidden');
    
    // Add active state to clicked button
    event.target.classList.add('active', 'text-blue-600', 'border-b-2', 'border-blue-600');
    event.target.classList.remove('text-gray-600');
}

function printContent(type) {
    const printWindow = window.open('', '', 'width=210mm,height=297mm');
    const tanggal = '{{ \Carbon\Carbon::parse($tanggal)->format("d M Y") }}';
    const waktuMakan = '{{ $waktuMakanFilter }}';
    
    // Konversi waktu makan ke label
    let waktuLabel = 'Semua';
    if (waktuMakan === 'pagi') waktuLabel = '🌅 Pagi';
    else if (waktuMakan === 'siang') waktuLabel = '☀️ Siang';
    else if (waktuMakan === 'malam') waktuLabel = '🌙 Malam';
    
    const tableContent = type === 'bahan' 
        ? document.getElementById('printable-content-bahan').innerHTML
        : document.getElementById('printable-content-menu').innerHTML;
    
    const title = type === 'bahan' ? 'Kebutuhan Bahan Dapur' : 'Produksi Menu';
    
    const htmlContent = `
        <!DOCTYPE html>
        <html>
            <head>
                <meta charset="UTF-8">
                <title>${title}</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    h1 { text-align: center; margin-bottom: 10px; }
                    p { text-align: center; margin: 5px 0; color: #666; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th { background: #f0f0f0; padding: 10px; text-align: left; border: 1px solid #ddd; font-weight: bold; }
                    td { padding: 10px; border: 1px solid #ddd; }
                    tr:nth-child(even) { background: #f9f9f9; }
                </style>
            </head>
            <body>
                <h1>${title}</h1>
                <p><strong>Tanggal:</strong> ${tanggal}</p>
                <p><strong>Waktu Makan:</strong> ${waktuLabel}</p>
                ${tableContent}
            </body>
        </html>
    `;
    
    printWindow.document.write(htmlContent);
    printWindow.document.close();
    printWindow.print();
}
</script>

@endsection
