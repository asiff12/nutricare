@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="page-title mb-6">Edit Pasien</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card p-8 max-w-2xl">
            <form method="POST" action="/pasien/{{ $pasien->id }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="no_rm" class="block text-sm font-semibold text-gray-700 mb-2">
                        No RM <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="no_rm" 
                        id="no_rm"
                        value="{{ old('no_rm', $pasien->no_rm) }}"
                        placeholder="Nomor Rekam Medis"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                </div>

                <div class="mb-6">
                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="nama" 
                        id="nama"
                        value="{{ old('nama', $pasien->nama) }}"
                        placeholder="Nama Pasien"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="umur" class="block text-sm font-semibold text-gray-700 mb-2">
                            Umur <span class="text-red-600">*</span>
                        </label>
                        <input 
                            type="number" 
                            name="umur" 
                            id="umur"
                            value="{{ old('umur', $pasien->umur) }}"
                            placeholder="Umur"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Lahir <span class="text-red-600">*</span>
                        </label>
                        <input 
                            type="date" 
                            name="tanggal_lahir" 
                            id="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $pasien->tanggal_lahir->format('Y-m-d')) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                    </div>
                </div>

                <div class="mb-6">
                    <label for="jenis_kelamin" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Kelamin <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="jenis_kelamin" 
                        id="jenis_kelamin"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="nama_penyakit" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Penyakit
                    </label>
                    <input 
                        type="text" 
                        name="nama_penyakit" 
                        id="nama_penyakit"
                        value="{{ old('nama_penyakit', $pasien->nama_penyakit) }}"
                        placeholder="Nama Penyakit (Opsional)"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Jenis Diet
                        <span class="ml-1 text-xs font-normal text-gray-400">(boleh pilih lebih dari satu)</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($jenisDiets as $diet)
                            <label for="diet_{{ $diet->id }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-lg border cursor-pointer transition-all
                                    {{ in_array($diet->id, old('jenis_diet_ids', $selectedDiets)) 
                                        ? 'border-blue-500 bg-blue-50' 
                                        : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50' }}"
                                style="font-size:11px;"
                                onclick="this.classList.toggle('border-blue-500'); this.classList.toggle('bg-blue-50'); this.classList.toggle('border-gray-200'); this.classList.toggle('hover:border-blue-300');">
                                <input
                                    type="checkbox"
                                    id="diet_{{ $diet->id }}"
                                    name="jenis_diet_ids[]"
                                    value="{{ $diet->id }}"
                                    class="accent-blue-600 w-4 h-4 flex-shrink-0"
                                    {{ in_array($diet->id, old('jenis_diet_ids', $selectedDiets)) ? 'checked' : '' }}
                                >
                                <span class="font-medium text-gray-700">{{ $diet->nama_diet }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if($jenisDiets->isEmpty())
                        <p class="text-xs text-gray-400 mt-2">Belum ada data jenis diet.</p>
                    @endif
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Alergi Bahan Makanan
                        <span class="ml-1 text-xs font-normal text-gray-400">(boleh pilih lebih dari satu)</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($bahanMakanans as $bahan)
                            @php
                                $isSelected = in_array($bahan->id, old('alergi_ids', $selectedAlergi));
                            @endphp
                            <label for="alergi_{{ $bahan->id }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-lg border cursor-pointer transition-all {{ $isSelected ? 'border-red-400 bg-red-50' : 'border-gray-200 hover:border-red-200 hover:bg-red-50/30' }}"
                                style="font-size:11px;">
                                <input
                                    type="checkbox"
                                    id="alergi_{{ $bahan->id }}"
                                    name="alergi_ids[]"
                                    value="{{ $bahan->id }}"
                                    class="accent-red-600 w-4 h-4 flex-shrink-0"
                                    {{ $isSelected ? 'checked' : '' }}
                                    onchange="toggleAlergiCard(this)"
                                >
                                <span class="font-medium text-gray-700">{{ $bahan->nama_bahan }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if($bahanMakanans->isEmpty())
                        <p class="text-xs text-gray-400 mt-2">Belum ada data bahan makanan.</p>
                    @endif
                </div>

                {{-- Kebutuhan Gizi --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Kebutuhan Gizi Harian
                        <span class="text-red-600">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="kalori" class="block text-xs font-medium text-gray-600 mb-1">
                                Kalori <span class="text-gray-400">(kkal)</span> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                name="kalori"
                                id="kalori"
                                step="0.01"
                                min="0"
                                value="{{ old('kalori', optional($pasien->kebutuhanGizi)->kalori) }}"
                                placeholder="contoh: 2000"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label for="protein" class="block text-xs font-medium text-gray-600 mb-1">
                                Protein <span class="text-gray-400">(gram)</span> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                name="protein"
                                id="protein"
                                step="0.01"
                                min="0"
                                value="{{ old('protein', optional($pasien->kebutuhanGizi)->protein) }}"
                                placeholder="contoh: 60"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label for="lemak" class="block text-xs font-medium text-gray-600 mb-1">
                                Lemak <span class="text-gray-400">(gram)</span> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                name="lemak"
                                id="lemak"
                                step="0.01"
                                min="0"
                                value="{{ old('lemak', optional($pasien->kebutuhanGizi)->lemak) }}"
                                placeholder="contoh: 67"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label for="karbohidrat" class="block text-xs font-medium text-gray-600 mb-1">
                                Karbohidrat <span class="text-gray-400">(gram)</span> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                name="karbohidrat"
                                id="karbohidrat"
                                step="0.01"
                                min="0"
                                value="{{ old('karbohidrat', optional($pasien->kebutuhanGizi)->karbohidrat) }}"
                                placeholder="contoh: 300"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label for="gula" class="block text-xs font-medium text-gray-600 mb-1">
                                Gula <span class="text-gray-400">(gram)</span> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                name="gula"
                                id="gula"
                                step="0.01"
                                min="0"
                                value="{{ old('gula', optional($pasien->kebutuhanGizi)->gula) }}"
                                placeholder="contoh: 50"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label for="natrium" class="block text-xs font-medium text-gray-600 mb-1">
                                Natrium <span class="text-gray-400">(mg)</span> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                name="natrium"
                                id="natrium"
                                step="0.01"
                                min="0"
                                value="{{ old('natrium', optional($pasien->kebutuhanGizi)->natrium) }}"
                                placeholder="contoh: 2300"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label for="serat" class="block text-xs font-medium text-gray-600 mb-1">
                                Serat <span class="text-gray-400">(gram)</span> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                name="serat"
                                id="serat"
                                step="0.01"
                                min="0"
                                value="{{ old('serat', optional($pasien->kebutuhanGizi)->serat) }}"
                                placeholder="contoh: 30"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                            >
                        </div>
                    </div>
                </div>

                <div class="flex gap-4">
                    <a href="/pasien" class="btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAlergiCard(checkbox) {
            const label = checkbox.closest('label');
            if (checkbox.checked) {
                label.classList.remove('border-gray-200', 'hover:border-red-200', 'hover:bg-red-50/30');
                label.classList.add('border-red-400', 'bg-red-50');
            } else {
                label.classList.remove('border-red-400', 'bg-red-50');
                label.classList.add('border-gray-200', 'hover:border-red-200', 'hover:bg-red-50/30');
            }
        }
    </script>
@endsection
