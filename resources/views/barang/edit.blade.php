@extends('layouts.app')

@section('content')
    <h1 class="text-2xl mb-4">Edit Barang</h1>
    <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
        @csrf
        @method('PUT')
        <div class="mb-2">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" class="border p-2 w-full" required>
        </div>


        <div class="mb-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Total Stok Fisik</label>
            <input type="number" name="stok" value="{{ $barang->stok }}" class="border border-gray-300 p-2 w-full rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none" required
                min="0">
        </div>
        <div class="mb-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jumlah Stok Layak
            </label>
            <input type="number" name="stok_kelayakan" value="{{ old('stok_kelayakan', $barang->stok_kelayakan) }}"
                class="border border-gray-300 p-2 w-full rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                required min="0">
        </div>

        <!-- Kelayakan dihapus karena tidak relevan dengan sistem perhitungan baru -->
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection
