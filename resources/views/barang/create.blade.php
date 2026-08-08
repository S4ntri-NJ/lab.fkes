@extends('layouts.app')

@section('content')
    <h1 class="text-2xl mb-4">Tambah Barang</h1>
    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
        @csrf
        <div class="mb-2">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="border p-2 w-full" required>
        </div>


        <div class="mb-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Total Stok Fisik</label>
            <input type="number" name="stok" class="border border-gray-300 p-2 w-full rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none" required min="1" placeholder="Misal: 10">
        </div>
        <div class="mb-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">
            Jumlah Stok Layak
            </label>
            <input
                type="number"
                name="stok_kelayakan"
                class="border border-gray-300 p-2 w-full rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                placeholder="Misal: 8 (Sisa 2 akan dihitung rusak)"
                required
                min="1"
            >
        </div>

        <!-- Kelayakan dihapus karena tidak relevan dengan sistem perhitungan baru -->
        <div class="flex gap-2">
            <a href="{{ route('barang.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md font-semibold">
                ⬅ Kembali
            </a>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md font-semibold">
                💾 Simpan
            </button>
        </div>
    </form>
@endsection
