@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Import Data Pasien</h1>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 p-3 rounded mb-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-4 flex gap-3">
        <a href="/pasien/import/template" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 inline-block">
            Download Template Excel
        </a>
    </div>

    <form action="/pasien/import/preview" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
        @csrf
        <div class="mb-3">
            <label class="block text-sm font-semibold mb-2">Upload file .xlsx</label>
            <input type="file" name="file" accept=".xlsx" class="block w-full">
        </div>

        @error('file')
            <div class="text-red-600 text-sm mb-3">{{ $message }}</div>
        @enderror

        <button type="submit" class="mt-2 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">
            Upload & Preview
        </button>
    </form>

    <p class="text-xs text-gray-500 mt-3">
        Kolom template: no_rm, nama, umur, tanggal_lahir, jenis_kelamin (L/P), alergi (comma-separated), diet.
        Pastikan nilai alergi ada di master bahan makanan dan diet ada di master jenis diet.
    </p>
</div>
@endsection

