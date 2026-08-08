@extends('layouts.app')

@section('content')
<div class="bg-gray-100 min-h-screen p-6">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            👥 <span>Daftar Pengguna</span>
        </h1>

        {{-- Tombol Tambah --}}
        <a href="{{ route('register') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-md transition">
            ➕ Tambah Pengguna
        </a>
    </div>

    {{-- Card tabel --}}
    <div class="bg-white shadow rounded-xl overflow-hidden border">
        <div class="p-4 bg-gradient-to-r from-blue-700 to-blue-500 text-white font-semibold text-lg">
            📋 Data Pengguna
        </div>

        {{-- Kolom Pencarian --}}
        <div class="p-4 flex justify-between items-center flex-wrap gap-3">
            <div class="relative w-full md:w-1/3">
                <input type="text" id="searchUser" 
                    placeholder="Cari nama pengguna..." 
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <span class="absolute right-3 top-2.5 text-gray-400">🔍</span>
            </div>
            <p class="text-gray-500 text-sm">Total Pengguna: <b>{{ $users->count() }}</b></p>
        </div>

        {{-- Tabel Data --}}
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm text-gray-800" id="userTable">
                <thead class="bg-gray-100 text-center">
                    <tr>
                        <th class="p-3 border-b">No</th>
                        <th class="p-3 border-b text-left">Nama</th>
                        <th class="p-3 border-b text-left">Email</th>
                        <th class="p-3 border-b">Peran</th>
                        <th class="p-3 border-b">Tanggal Daftar</th>
                        <th class="p-3 border-b">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition text-center">
                        <td class="p-3 border-b">{{ $loop->iteration }}</td>
                        <td class="p-3 border-b text-left font-medium">{{ $user->name }}</td>
                        <td class="p-3 border-b text-left">{{ $user->email }}</td>
                        <td class="p-3 border-b">
                            <span class="px-2 py-1 rounded-md text-xs font-semibold
                                @if($user->role === 'admin') bg-green-100 text-green-700 
                                @else bg-blue-100 text-blue-700 @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="p-3 border-b">{{ $user->created_at->format('d M Y H:i') }}</td>
                        <td class="p-3 border-b">
                            <div class="flex justify-center gap-2">
                                <a href="#" 
                                   class="bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1 rounded-md text-xs">Detail</a>
                                <a href="#" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-xs">Edit</a>
                                <form action="#" method="POST" onsubmit="return confirm('Yakin ingin hapus pengguna ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach

                    @if($users->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-6">
                            Tidak ada data pengguna.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Script pencarian --}}
<script>
document.getElementById('searchUser').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    document.querySelectorAll('#userTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>
@endsection
