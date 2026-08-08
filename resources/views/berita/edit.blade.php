@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">Edit Berita</h2>

            <a href="{{ route('berita.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">
                Kembali
            </a>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">

            <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Judul -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Judul</label>
                    <input type="text" name="judul" value="{{ $berita->judul }}"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                <!-- Kategori -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Kategori</label>
                    <select name="kategori"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>

                        <option value="">-- Pilih Kategori --</option>

                        <option value="news" {{ $berita->kategori == 'news' ? 'selected' : '' }}>Berita</option>
                        <option value="announcement" {{ $berita->kategori == 'announcement' ? 'selected' : '' }}>
                            Pengumuman</option>
                        <option value="agenda" {{ $berita->kategori == 'agenda' ? 'selected' : '' }}>Agenda</option>

                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        required>{{ $berita->deskripsi }}</textarea>
                </div>

                <!-- Gambar -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Gambar</label>
                    <input type="file" name="gambar" class="w-full border rounded-lg px-3 py-2">

                    @if ($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" width="120" class="mt-2 rounded">
                    @endif
                </div>

                <!-- Tanggal -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $berita->tanggal }}"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                        Update
                    </button>
                </div>

            </form>

        </div>

    </div>
@endsection