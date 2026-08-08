@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">Tambah Berita</h2>

            <a href="{{ route('berita.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">
                Kembali
            </a>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">

            <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Judul -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Judul</label>
                    <input type="text" name="judul"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                <!-- Kategori -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Kategori</label>
                    <select name="kategori" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="news">Berita</option>
                        <option value="announcement">Pengumuman</option>
                        <option value="agenda">Agenda</option>
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        required></textarea>
                </div>

                <!-- Gambar -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Gambar</label>
                    <input type="file" name="gambar" class="w-full border rounded-lg px-3 py-2">
                </div>

                <!-- Tanggal -->
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Tanggal</label>
                    <input type="date" name="tanggal"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200" required>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                        Simpan
                    </button>
                </div>

            </form>

        </div>

    </div>
@endsection
