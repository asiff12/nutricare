@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Resep</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-8">
            <form method="POST" action="/resep/{{ $resep->id }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="nama_resep" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Resep <span class="text-red-600">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="nama_resep" 
                            id="nama_resep"
                            value="{{ old('nama_resep', $resep->nama_resep) }}"
                            placeholder="Nama Resep"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                    </div>

                    <div>
                        <label for="kategori_makanan" class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori <span class="text-red-600">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="kategori_makanan" 
                            id="kategori_makanan"
                            value="{{ old('kategori_makanan', $resep->kategori_makanan) }}"
                            placeholder="Kategori Makanan"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="cara_memasak" class="block text-sm font-semibold text-gray-700 mb-2">
                            Cara Memasak <span class="text-red-600">*</span>
                        </label>
                        <select 
                            name="cara_memasak" 
                            id="cara_memasak"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                            <option value="">-- Pilih Cara Memasak --</option>
                            <option value="boiling" {{ old('cara_memasak', $resep->cara_memasak) == 'boiling' ? 'selected' : '' }}>Boiling (Direbus)</option>
                            <option value="steaming" {{ old('cara_memasak', $resep->cara_memasak) == 'steaming' ? 'selected' : '' }}>Steaming (Dikukus)</option>
                            <option value="stewing" {{ old('cara_memasak', $resep->cara_memasak) == 'stewing' ? 'selected' : '' }}>Stewing (Ditumis)</option>
                            <option value="braising" {{ old('cara_memasak', $resep->cara_memasak) == 'braising' ? 'selected' : '' }}>Braising (Dipanggang)</option>
                            <option value="grilling" {{ old('cara_memasak', $resep->cara_memasak) == 'grilling' ? 'selected' : '' }}>Grilling (Dibakar)</option>
                            <option value="sauteing" {{ old('cara_memasak', $resep->cara_memasak) == 'sauteing' ? 'selected' : '' }}>Sauteing (Ditumis Cepat)</option>
                            <option value="frying" {{ old('cara_memasak', $resep->cara_memasak) == 'frying' ? 'selected' : '' }}>Frying (Digoreng)</option>
                        </select>
                    </div>

                    <div>
                        <label for="status_aktif" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status <span class="text-red-600">*</span>
                        </label>
                        <select 
                            name="status_aktif" 
                            id="status_aktif"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                            <option value="">-- Pilih Status --</option>
                            <option value="aktif" {{ old('status_aktif', $resep->status_aktif) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status_aktif', $resep->status_aktif) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Komposisi Resep</h2>
                    <div id="komposisi-container">
                        @forelse($resep->komposisiResep as $komposisi)
                            <div class="komposisi-row grid grid-cols-4 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bahan Makanan</label>
                                    <select name="bahan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($bahans as $bahan)
                                            <option value="{{ $bahan->id }}" {{ $komposisi->bahan_makanan_id == $bahan->id ? 'selected' : '' }}>
                                                {{ $bahan->nama_bahan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                                    <input type="number" step="0.01" name="jumlah[]" value="{{ $komposisi->jumlah }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Satuan</label>
                                    <select name="satuan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                                        <option value="gram" {{ $komposisi->satuan == 'gram' ? 'selected' : '' }}>Gram</option>
                                        <option value="ml" {{ $komposisi->satuan == 'ml' ? 'selected' : '' }}>ML</option>
                                        <option value="porsi" {{ $komposisi->satuan == 'porsi' ? 'selected' : '' }}>Porsi</option>
                                    </select>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" class="remove-komposisi w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="komposisi-row grid grid-cols-4 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bahan Makanan</label>
                                    <select name="bahan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($bahans as $bahan)
                                            <option value="{{ $bahan->id }}">{{ $bahan->nama_bahan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                                    <input type="number" step="0.01" name="jumlah[]" placeholder="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Satuan</label>
                                    <select name="satuan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                                        <option value="">-- Satuan --</option>
                                        <option value="gram">Gram</option>
                                        <option value="ml">ML</option>
                                        <option value="porsi">Porsi</option>
                                    </select>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" class="remove-komposisi w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" id="add-komposisi" class="mt-4 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                        + Tambah Bahan
                    </button>
                </div>

                <div class="flex gap-4">
                    <a href="/resep" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('add-komposisi').addEventListener('click', function() {
        const container = document.getElementById('komposisi-container');
        const template = `
            <div class="komposisi-row grid grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bahan Makanan</label>
                    <select name="bahan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                        <option value="">-- Pilih Bahan --</option>
                        @foreach($bahans as $bahan)
                            <option value="{{ $bahan->id }}">{{ $bahan->nama_bahan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                    <input type="number" step="0.01" name="jumlah[]" placeholder="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Satuan</label>
                    <select name="satuan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                        <option value="">-- Satuan --</option>
                        <option value="gram">Gram</option>
                        <option value="ml">ML</option>
                        <option value="porsi">Porsi</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="button" class="remove-komposisi w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                        Hapus
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
        attachRemoveListeners();
    });

    function attachRemoveListeners() {
        document.querySelectorAll('.remove-komposisi').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                this.closest('.komposisi-row').remove();
            });
        });
    }

    attachRemoveListeners();
</script>
@endsection
