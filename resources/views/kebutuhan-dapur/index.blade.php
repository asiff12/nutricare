@extends('layouts.app')

@section('content')

<h1 class="page-title mb-1" style="font-size:18px;">Dapur & Produksi</h1>
<p class="page-subtitle mb-3">
    Tanggal: <span class="font-semibold text-blue-600">{{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</span>
    | Total Rekomendasi: <span class="font-bold">{{ $jumlahRecipe ?? 0 }}</span>
</p>

<!-- Filter Waktu Makan -->
<div class="card p-3 mb-4 no-print">
    <form method="GET" id="filterForm" class="flex gap-3 items-end">
        <div>
            <label class="block font-bold mb-1" style="font-size:11px;">Pilih Waktu Makan</label>
            <select name="waktu_makan" class="border border-gray-300 rounded" onchange="document.getElementById('filterForm').submit()">
                <option value="semua" {{ $waktuMakanFilter === 'semua' ? 'selected' : '' }}>Semua</option>
                <option value="pagi" {{ $waktuMakanFilter === 'pagi' ? 'selected' : '' }}>Pagi</option>
                <option value="siang" {{ $waktuMakanFilter === 'siang' ? 'selected' : '' }}>Siang</option>
                <option value="sore" {{ $waktuMakanFilter === 'sore' ? 'selected' : '' }}>Sore</option>
            </select>
        </div>
    </form>
</div>

<!-- Tabs Navigation -->
<div class="mb-4 border-b border-gray-200 no-print">
    <div class="flex gap-4">
        <button class="tab-button active" data-tab="bahan" onclick="switchTab('bahan')">
            Kebutuhan Bahan
        </button>
        <button class="tab-button" data-tab="menu" onclick="switchTab('menu')">
            Produksi Menu
        </button>
    </div>
</div>

<!-- TAB 1: KEBUTUHAN BAHAN -->
<div id="tab-bahan" class="tab-content">
    @if(empty($kebutuhanBahan))
        <div class="bg-yellow-50 p-3 rounded-lg border border-yellow-200">
            <p class="text-yellow-800 font-semibold" style="font-size:11px;">Tidak ada kebutuhan bahan</p>
        </div>
    @else
        <!-- Summary Card - Total per Satuan -->
        <div class="grid md:grid-cols-4 gap-2 mb-3 no-print">
            @if($totalPerSatuan['gram'] > 0)
                <div class="card p-2.5">
                    <p class="text-gray-500" style="font-size:10px;">Total Gram</p>
                    <p class="font-bold text-blue-600" style="font-size:18px; line-height:1.2;">{{ number_format($totalPerSatuan['gram'], 0, ',', '.') }}</p>
                    <p class="text-gray-400" style="font-size:9px;">gram</p>
                </div>
            @endif
            
            @if($totalPerSatuan['ml'] > 0)
                <div class="card p-2.5">
                    <p class="text-gray-500" style="font-size:10px;">Total ML</p>
                    <p class="font-bold text-green-600" style="font-size:18px; line-height:1.2;">{{ number_format($totalPerSatuan['ml'], 0, ',', '.') }}</p>
                    <p class="text-gray-400" style="font-size:9px;">ml</p>
                </div>
            @endif
            
            @if($totalPerSatuan['pcs'] > 0)
                <div class="card p-2.5">
                    <p class="text-gray-500" style="font-size:10px;">Total PCS</p>
                    <p class="font-bold text-purple-600" style="font-size:18px; line-height:1.2;">{{ number_format($totalPerSatuan['pcs'], 0, ',', '.') }}</p>
                    <p class="text-gray-400" style="font-size:9px;">pcs</p>
                </div>
            @endif
            
            @if($totalPerSatuan['porsi'] > 0)
                <div class="card p-2.5">
                    <p class="text-gray-500" style="font-size:10px;">Total Porsi</p>
                    <p class="font-bold text-orange-600" style="font-size:18px; line-height:1.2;">{{ number_format($totalPerSatuan['porsi'], 0, ',', '.') }}</p>
                    <p class="text-gray-400" style="font-size:9px;">porsi</p>
                </div>
            @endif
            
            <div class="card p-2.5">
                <p class="text-gray-500" style="font-size:10px;">Total Jenis Bahan</p>
                <p class="font-bold text-indigo-600" style="font-size:18px; line-height:1.2;">{{ $jumlahBahan }}</p>
            </div>
        </div>

        <!-- Tabel Kebutuhan Bahan -->
        <div id="printable-content-bahan" class="card overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="text-left p-2">No</th>
                        <th class="text-left p-2">Nama Bahan</th>
                        <th class="text-right p-2">Jumlah</th>
                        <th class="text-left p-2">Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kebutuhanBahan as $index => $bahan)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2 font-semibold text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-2 font-semibold">{{ $bahan['nama'] }}</td>
                            <td class="p-2 text-right font-bold text-blue-600" style="font-size:11px;">
                                {{ number_format($bahan['jumlah'], 2, ',', '.') }}
                            </td>
                            <td class="p-2 text-gray-600">{{ $bahan['satuan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Print Button -->
        <div class="mt-3 no-print">
            <button onclick="printContent('bahan')" class="btn-primary">
                Cetak Kebutuhan Bahan
            </button>
        </div>
    @endif
</div>

<!-- TAB 2: PRODUKSI MENU -->
<div id="tab-menu" class="tab-content hidden">
    @if(empty($produksiMenu))
        <div class="bg-yellow-50 p-3 rounded-lg border border-yellow-200">
            <p class="text-yellow-800 font-semibold" style="font-size:11px;">Tidak ada produksi menu</p>
        </div>
    @else
        <!-- Summary Card -->
        <div class="card p-2.5 mb-3 no-print">
            <p class="text-gray-500" style="font-size:10px;">Total Menu Diproduksi</p>
            <p class="font-bold text-blue-600" style="font-size:18px; line-height:1.2;">{{ $jumlahMenu }}</p>
        </div>

        <!-- Waktu Makan Info -->
        <div class="bg-blue-50 p-2.5 rounded-lg shadow mb-3 border border-blue-200">
            <p class="text-blue-900 font-semibold" style="font-size:11px;">
                Waktu Makan: 
                <span class="font-bold text-blue-600">
                    @if($waktuMakanFilter === 'pagi')
                        Pagi
                    @elseif($waktuMakanFilter === 'siang')
                        Siang
                    @elseif($waktuMakanFilter === 'sore')
                        Sore
                    @else
                        Semua
                    @endif
                </span>
            </p>
        </div>

        <!-- Tabel Produksi Menu -->
        <div id="printable-content-menu" class="card overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="text-left p-2">No</th>
                        <th class="text-left p-2">Nama Menu</th>
                        <th class="text-left p-2">Keterangan Substitusi</th>
                        <th class="text-left p-2">Kategori Masak</th>
                        <th class="text-right p-2">Jumlah Porsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produksiMenu as $index => $menu)
                        @php
                            $kategoriLabel = match($menu['kategori_masak']) {
                                'rendah_gula' => 'Rendah Gula',
                                'rendah_garam' => 'Rendah Garam',
                                'rendah_lemak' => 'Rendah Lemak',
                                default => 'Normal',
                            };
                            $kategoriColor = match($menu['kategori_masak']) {
                                'rendah_gula' => 'bg-orange-100 text-orange-900',
                                'rendah_garam' => 'bg-blue-100 text-blue-900',
                                'rendah_lemak' => 'bg-green-100 text-green-900',
                                default => 'bg-gray-100 text-gray-900',
                            };
                            
                            $waktuLabel = match($menu['waktu_makan']) {
                                'pagi' => 'Pagi',
                                'siang' => 'Siang',
                                'sore' => 'Sore',
                                default => $menu['waktu_makan'],
                            };
                        @endphp
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2 font-semibold text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-2 font-semibold">
                                {{ $menu['nama_resep'] }}
                                @if(!empty($menu['keterangan_substitusi']))
                                    <div class="text-gray-500" style="font-size:10px;">{{ $menu['keterangan_substitusi'] }}</div>
                                @endif
                            </td>
                            <td class="p-2">
                                @if(!empty($menu['keterangan_substitusi']))
                                    <span class="px-2 py-0.5 rounded-full font-semibold bg-yellow-50 text-yellow-900" style="font-size:10px;">Substitusi</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full font-semibold bg-gray-100 text-gray-700" style="font-size:10px;">-</span>
                                @endif
                            </td>
                            <td class="p-2">
                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $kategoriColor }}" style="font-size:10px;">
                                    {{ $kategoriLabel }}
                                </span>
                            </td>
                            <td class="p-2 text-right font-bold text-blue-600" style="font-size:11px;">
                                {{ $menu['jumlah_porsi'] }} porsi
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Print Button -->
        <div class="mt-3 no-print">
            <button onclick="printContent('menu')" class="btn-primary">
                Cetak Produksi Menu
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
            btn.classList.remove('active');
        });
    
    // Show selected tab
    document.getElementById('tab-' + tabName).classList.remove('hidden');
    
    // Add active state to clicked button
        event.target.classList.add('active');
}

function printContent(type) {
    const printWindow = window.open('', '', 'width=210mm,height=297mm');
    const tanggal = '{{ \Carbon\Carbon::parse($tanggal)->format("d M Y") }}';
    const waktuMakan = '{{ $waktuMakanFilter }}';
    
    // Konversi waktu makan ke label
    let waktuLabel = 'Semua';
    if (waktuMakan === 'pagi') waktuLabel = 'Pagi';
    else if (waktuMakan === 'siang') waktuLabel = 'Siang';
    else if (waktuMakan === 'sore') waktuLabel = 'Sore';
    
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
