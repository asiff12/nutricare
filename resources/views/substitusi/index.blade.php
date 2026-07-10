@extends('layouts.app')

@section('content')

<div class="container mx-auto p-4">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🔄 Pilih Bahan Pengganti</h1>
        <p class="text-gray-600 text-sm mt-1">Menu mengandung bahan alergi. Pilih bahan dasar pengganti dari opsi berikut.</p>
    </div>

    <!-- Informasi Pasien & Menu -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Pasien -->
        <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-500">
            <h3 class="font-semibold text-gray-700 mb-3">👤 Pasien</h3>
            <p class="text-gray-800 font-bold">{{ $pasien->nama_pasien }}</p>
            <p class="text-sm text-gray-600 mt-1">ID: {{ $pasien->id }}</p>
        </div>

        <!-- Menu Bermasalah -->
        <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
            <h3 class="font-semibold text-gray-700 mb-3">❌ Menu Bermasalah</h3>
            <p class="text-gray-800 font-bold">{{ $resep->nama_resep }}</p>
            <p class="text-sm text-gray-600 mt-1">Waktu Makan: <span class="font-semibold">{{ ucfirst($rekomendasiDetail->waktu_makan) }}</span></p>
        </div>
    </div>

    <!-- Alert -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Substitusi Bahan Form -->
    @if(count($substitusi) > 0)
        <form action="{{ route('substitusi.store') }}" method="POST" class="space-y-6">
            @csrf

            <input type="hidden" name="rekomendasi_detail_id" value="{{ $rekomendasiDetail->id }}">

            @foreach($substitusi as $index => $sub)
                <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
                    <!-- Bahan Alergi -->
                    <div class="mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">
                            🚫 Bahan Alergi: <span class="text-red-600">{{ $sub['bahan_asal_nama'] }}</span>
                        </h3>
                        <p class="text-sm text-gray-600">
                            Bahan ini terkandung dalam menu <strong>{{ $resep->nama_resep }}</strong>
                        </p>
                    </div>

                    <!-- Pilihan Bahan Pengganti -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm font-semibold text-gray-700 mb-4">
                            ✅ Pilih bahan pengganti (minimal satu):
                        </p>

                        @if(count($sub['options']) > 0)
                            <div class="space-y-3">
                                @foreach($sub['options'] as $option)
                                    <label class="flex items-center p-4 bg-white rounded-lg border-2 border-gray-200 hover:border-blue-500 hover:bg-blue-50 cursor-pointer transition">
                                        <input type="checkbox" 
                                               name="bahan_pilih[]" 
                                               value="{{ $option['id'] }}"
                                               class="w-5 h-5 text-blue-600 rounded">
                                        <div class="ml-4 flex-1">
                                            <strong class="text-lg text-gray-800">{{ $option['nama'] }}</strong>
                                            <p class="text-xs text-gray-500 mt-1">{{ $option['kelompok_protein'] ?? 'Umum' }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded">
                                ⚠️ Tidak ada bahan pengganti yang tersedia untuk <strong>{{ $sub['bahan_asal_nama'] }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Tombol Aksi -->
            <div class="flex gap-3 mt-8">
                <a href="{{ route('rekomendasi.show', $pasien->id) }}" 
                   class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold">
                    ← Kembali
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold">
                    ✅ Simpan Pilihan Bahan
                </button>
            </div>
        </form>
    @else
        <div class="bg-blue-50 border border-blue-200 text-blue-800 p-6 rounded-lg text-center">
            <p class="text-lg font-semibold">✓ Tidak ada bahan alergi dalam menu ini</p>
            <p class="text-sm mt-2">Menu ini aman dikonsumsi oleh pasien.</p>
            <a href="{{ route('rekomendasi.show', $pasien->id) }}" 
               class="inline-block mt-4 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                ← Kembali
            </a>
        </div>
    @endif
</div>

@endsection
