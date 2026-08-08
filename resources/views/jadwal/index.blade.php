@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">
    📅 Kelola Jadwal Praktikum
</h1>

<div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 max-w-2xl">
    <p class="text-gray-600 mb-6">Di sini Anda dapat mengunggah file PDF jadwal dan memberikan deskripsi singkat yang akan tampil di halaman utama mahasiswa.</p>

    <form action="{{ route('jadwal.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Jadwal / Pesan Singkat</label>
            <input type="text" name="deskripsi" value="{{ old('deskripsi', $jadwal->deskripsi ?? '') }}" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                placeholder="Contoh: Jadwal Praktikum Semester Ganjil 2026/2027">
            @error('deskripsi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">File PDF Jadwal</label>
            @if(isset($jadwal) && $jadwal->file_pdf)
                <div class="mb-3 p-3 bg-blue-50 border border-blue-200 rounded-lg flex items-center justify-between">
                    <span class="text-blue-800 font-medium">📄 File saat ini: {{ basename($jadwal->file_pdf) }}</span>
                    <a href="{{ asset('storage/' . $jadwal->file_pdf) }}" target="_blank" class="text-blue-600 hover:underline text-sm">Lihat PDF</a>
                </div>
            @endif
            <input type="file" name="file_pdf" accept="application/pdf"
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
            <p class="text-xs text-gray-500 mt-1">Hanya file .pdf. Biarkan kosong jika tidak ingin mengubah file PDF sebelumnya.</p>
            @error('file_pdf') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="pt-4 border-t border-gray-100">
            <button type="submit"
                class="w-full bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700 transition font-bold shadow-md">
                💾 Simpan / Perbarui Jadwal
            </button>
        </div>
    </form>
</div>
@endsection