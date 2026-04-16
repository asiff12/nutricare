@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Jenis Diet Pasien</h1>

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
            <form method="POST" action="/diet-pasien/{{ $dietPasien->id }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="pasien_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Pasien <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="pasien_id" 
                        id="pasien_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                        <option value="">-- Pilih Pasien --</option>
                        @foreach($pasiens as $pasien)
                            <option value="{{ $pasien->id }}" {{ old('pasien_id', $dietPasien->pasien_id) == $pasien->id ? 'selected' : '' }}>
                                {{ $pasien->no_rm }} - {{ $pasien->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label for="jenis_diet_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Diet <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="jenis_diet_id" 
                        id="jenis_diet_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                        <option value="">-- Pilih Jenis Diet --</option>
                        @foreach($jenisDiets as $diet)
                            <option value="{{ $diet->id }}" {{ old('jenis_diet_id', $dietPasien->jenis_diet_id) == $diet->id ? 'selected' : '' }}>
                                {{ $diet->nama_diet }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-4">
                    <a href="/diet-pasien" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold transition">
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
