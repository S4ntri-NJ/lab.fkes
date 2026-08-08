@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 shadow-md rounded-lg mt-6">
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Edit Data Peminjaman</h2>

        <form method="POST" action="{{ route('peminjaman.update', $peminjaman->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium">Barang</label>
                <select name="barang_id" class="w-full border rounded p-2">
                    @foreach ($barangs as $barang)
                        <option value="{{ $barang->id }}" {{ $peminjaman->barang_id == $barang->id ? 'selected' : '' }}>
                            {{ $barang->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $peminjaman->tanggal }}"
                        class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Hari</label>
                    <input type="text" name="hari" value="{{ $peminjaman->hari }}" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Jam</label>
                    <input type="text" name="jam" value="{{ $peminjaman->jam }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Jumlah</label>
                    <input type="number" name="jumlah" value="{{ $peminjaman->jumlah }}"
                        class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Nama Peminjam</label>
                    <input type="text" name="peminjam_nama" value="{{ $peminjaman->peminjam_nama }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">NIM / NIDN</label>
                    <input type="text" name="peminjam_nim" value="{{ $peminjaman->peminjam_nim }}" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">No. WA</label>
                    <input type="text" name="no_wa" value="{{ $peminjaman->no_wa }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Prodi</label>
                    <input type="text" name="peminjam_prodi" value="{{ $peminjaman->peminjam_prodi }}" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Semester</label>
                    <input type="text" name="peminjam_semester" value="{{ $peminjaman->peminjam_semester }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Mata Kuliah</label>
                    <input type="text" name="mata_kuliah" value="{{ $peminjaman->mata_kuliah }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium">Dosen</label>
                    <input type="text" name="dosen" value="{{ $peminjaman->dosen }}" class="w-full border rounded p-2">
                </div>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
