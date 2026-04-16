@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Pasien</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl">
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

                <div class="flex gap-4">
                    <a href="/pasien" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold transition">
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
@endsection
