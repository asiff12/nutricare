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
                        <select
                            name="kategori_makanan"
                            id="kategori_makanan"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                            <option value="">-- Pilih Kategori --</option>
                            <option value="karbohidrat" {{ old('kategori_makanan', $resep->kategori_makanan) == 'karbohidrat' ? 'selected' : '' }}>Karbohidrat</option>
                            <option value="lauk hewani"  {{ old('kategori_makanan', $resep->kategori_makanan) == 'lauk hewani'  ? 'selected' : '' }}>Lauk Hewani</option>
                            <option value="lauk nabati"  {{ old('kategori_makanan', $resep->kategori_makanan) == 'lauk nabati'  ? 'selected' : '' }}>Lauk Nabati</option>
                            <option value="sayur"        {{ old('kategori_makanan', $resep->kategori_makanan) == 'sayur'        ? 'selected' : '' }}>Sayuran</option>
                            <option value="snack"        {{ old('kategori_makanan', $resep->kategori_makanan) == 'snack'        ? 'selected' : '' }}>Snack / Pelengkap</option>
                        </select>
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

                {{-- Jadwal Penggunaan Menu --}}
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Jadwal Penggunaan Menu</h2>
                    <div id="jadwal-container">
                        @forelse($resep->resepJadwals as $jadwal)
                            <div class="jadwal-row grid grid-cols-3 gap-6 mb-4 items-end">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nomor Menu Siklus <span class="text-red-600">*</span>
                                    </label>
                                    <select name="nomor_menu[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Pilih Nomor Menu --</option>
                                        @for ($i = 1; $i <= 11; $i++)
                                            @php
                                                $tgl = $i <= 10 ? "Tgl {$i}, ".($i+10).", ".($i+20) : "Tgl 31";
                                            @endphp
                                            <option value="{{ $i }}" {{ $jadwal->nomor_menu == $i ? 'selected' : '' }}>
                                                Menu {{ $i }} &mdash; {{ $tgl }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Waktu Makan <span class="text-red-600">*</span>
                                    </label>
                                    <select name="waktu_makan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Waktu Makan --</option>
                                        <option value="pagi" {{ $jadwal->waktu_makan == 'pagi' ? 'selected' : '' }}>Pagi</option>
                                        <option value="siang" {{ $jadwal->waktu_makan == 'siang' ? 'selected' : '' }}>Siang</option>
                                        <option value="sore" {{ $jadwal->waktu_makan == 'sore' ? 'selected' : '' }}>Sore</option>
                                    </select>
                                </div>

                                <div>
                                    <button type="button" class="remove-jadwal w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="jadwal-row grid grid-cols-3 gap-6 mb-4 items-end">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nomor Menu Siklus <span class="text-red-600">*</span>
                                    </label>
                                    <select name="nomor_menu[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Pilih Nomor Menu --</option>
                                        @for ($i = 1; $i <= 11; $i++)
                                            @php
                                                $tgl = $i <= 10 ? "Tgl {$i}, ".($i+10).", ".($i+20) : "Tgl 31";
                                            @endphp
                                            <option value="{{ $i }}">Menu {{ $i }} &mdash; {{ $tgl }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Waktu Makan <span class="text-red-600">*</span>
                                    </label>
                                    <select name="waktu_makan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Waktu Makan --</option>
                                        <option value="pagi">Pagi</option>
                                        <option value="siang">Siang</option>
                                        <option value="sore">Sore</option>
                                    </select>
                                </div>

                                <div>
                                    <button type="button" class="remove-jadwal w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" id="add-jadwal" class="mt-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                        + Tambah Jadwal Menu
                    </button>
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

                {{-- Jadwal Penggunaan Menu --}}
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Jadwal Penggunaan Menu</h2>
                    <div id="jadwal-container">
                        @forelse($resep->resepJadwals as $jadwal)
                            <div class="jadwal-row grid grid-cols-3 gap-6 mb-4 items-end">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nomor Menu Siklus <span class="text-red-600">*</span>
                                    </label>
                                    <select name="nomor_menu[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Pilih Nomor Menu --</option>
                                        @for ($i = 1; $i <= 11; $i++)
                                            @php
                                                $tgl = $i <= 10 ? "Tgl {$i}, ".($i+10).", ".($i+20) : "Tgl 31";
                                            @endphp
                                            <option value="{{ $i }}" {{ $jadwal->nomor_menu == $i ? 'selected' : '' }}>
                                                Menu {{ $i }} &mdash; {{ $tgl }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Waktu Makan <span class="text-red-600">*</span>
                                    </label>
                                    <select name="waktu_makan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Waktu Makan --</option>
                                        <option value="pagi" {{ $jadwal->waktu_makan == 'pagi' ? 'selected' : '' }}>Pagi</option>
                                        <option value="siang" {{ $jadwal->waktu_makan == 'siang' ? 'selected' : '' }}>Siang</option>
                                        <option value="sore" {{ $jadwal->waktu_makan == 'sore' ? 'selected' : '' }}>Sore</option>
                                    </select>
                                </div>

                                <div>
                                    <button type="button" class="remove-jadwal w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="jadwal-row grid grid-cols-3 gap-6 mb-4 items-end">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nomor Menu Siklus <span class="text-red-600">*</span>
                                    </label>
                                    <select name="nomor_menu[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Pilih Nomor Menu --</option>
                                        @for ($i = 1; $i <= 11; $i++)
                                            @php
                                                $tgl = $i <= 10 ? "Tgl {$i}, ".($i+10).", ".($i+20) : "Tgl 31";
                                            @endphp
                                            <option value="{{ $i }}">Menu {{ $i }} &mdash; {{ $tgl }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Waktu Makan <span class="text-red-600">*</span>
                                    </label>
                                    <select name="waktu_makan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                        <option value="">-- Waktu Makan --</option>
                                        <option value="pagi">Pagi</option>
                                        <option value="siang">Siang</option>
                                        <option value="sore">Sore</option>
                                    </select>
                                </div>

                                <div>
                                    <button type="button" class="remove-jadwal w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" id="add-jadwal" class="mt-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                        + Tambah Jadwal Menu
                    </button>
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
    // Logic untuk form komposisi bahan
    document.getElementById('add-komposisi').addEventListener('click', function() {
        const container = document.getElementById('komposisi-container');
        const newRow = document.querySelector('.komposisi-row').cloneNode(true);
        newRow.querySelectorAll('input, select').forEach(el => {
            if (el.type !== 'button') el.value = '';
        });
        container.appendChild(newRow);
        attachRemoveListeners();
    });

    // Logic untuk form jadwal menu
    document.getElementById('add-jadwal').addEventListener('click', function() {
        const container = document.getElementById('jadwal-container');
        const newRow = document.querySelector('.jadwal-row').cloneNode(true);
        newRow.querySelectorAll('select').forEach(el => {
            el.value = '';
        });
        container.appendChild(newRow);
        attachRemoveListeners();
    });

    function attachRemoveListeners() {
        document.querySelectorAll('.remove-komposisi').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.komposisi-row').remove();
            });
        });

        document.querySelectorAll('.remove-jadwal').forEach(btn => {
            btn.addEventListener('click', function() {
                if (document.querySelectorAll('.jadwal-row').length > 1) {
                    this.closest('.jadwal-row').remove();
                } else {
                    alert('Minimal harus ada 1 jadwal penggunaan menu.');
                }
            });
        });
    }

    attachRemoveListeners();
</script>
@endsection
