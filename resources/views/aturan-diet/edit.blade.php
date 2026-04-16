@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Aturan Diet</h1>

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
            <form method="POST" action="/aturan-diet/{{ $aturanDiet->id }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="diet_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Diet <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="diet_id" 
                        id="diet_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                        <option value="">-- Pilih Jenis Diet --</option>
                        @foreach($jenisDiets as $diet)
                            <option value="{{ $diet->id }}" {{ old('diet_id', $aturanDiet->diet_id) == $diet->id ? 'selected' : '' }}>
                                {{ $diet->nama_diet }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label for="nutrisi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nutrisi <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="nutrisi" 
                        id="nutrisi"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    >
                        <option value="">-- Pilih Nutrisi --</option>
                        <option value="kalori" {{ old('nutrisi', $aturanDiet->nutrisi) == 'kalori' ? 'selected' : '' }}>Kalori</option>
                        <option value="protein" {{ old('nutrisi', $aturanDiet->nutrisi) == 'protein' ? 'selected' : '' }}>Protein</option>
                        <option value="lemak" {{ old('nutrisi', $aturanDiet->nutrisi) == 'lemak' ? 'selected' : '' }}>Lemak</option>
                        <option value="karbohidrat" {{ old('nutrisi', $aturanDiet->nutrisi) == 'karbohidrat' ? 'selected' : '' }}>Karbohidrat</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="tipe" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tipe <span class="text-red-600">*</span>
                        </label>
                        <select 
                            name="tipe" 
                            id="tipe"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                            <option value="">-- Pilih Tipe --</option>
                            <option value="min" {{ old('tipe', $aturanDiet->tipe) == 'min' ? 'selected' : '' }}>Minimum</option>
                            <option value="max" {{ old('tipe', $aturanDiet->tipe) == 'max' ? 'selected' : '' }}>Maximum</option>
                        </select>
                    </div>

                    <div>
                        <label for="nilai" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nilai <span class="text-red-600">*</span>
                        </label>
                        <input 
                            type="number" 
                            step="0.01"
                            name="nilai" 
                            id="nilai"
                            value="{{ old('nilai', $aturanDiet->nilai) }}"
                            placeholder="0"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        >
                    </div>
                </div>

                <div class="flex gap-4">
                    <a href="/aturan-diet" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold transition">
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
