@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6 border-b pb-2">
    <h1 class="text-3xl font-bold text-gray-800">
        ➕ Tambah Admin / Petugas
    </h1>
    <a href="{{ route('admin.users') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow font-semibold transition">
        ⬅ Kembali
    </a>
</div>

<div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 max-w-2xl">
    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 placeholder-gray-400" placeholder="Masukkan nama lengkap">
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 placeholder-gray-400" placeholder="contoh@email.com">
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700">NIP / NIDN (Opsional)</label>
                <input type="text" name="nim" value="{{ old('nim') }}"
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 placeholder-gray-400" placeholder="Biarkan kosong jika tidak ada">
                @error('nim') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">No WhatsApp (Opsional)</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}"
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 placeholder-gray-400" placeholder="08xxxxxxxx">
                @error('no_wa') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>


            <div>
                <label class="block text-sm font-semibold text-gray-700">Password</label>
                <input type="password" name="password" required
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 placeholder-gray-400" placeholder="Minimal 6 karakter">
                @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 placeholder-gray-400" placeholder="Ulangi password">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Role Pengguna</label>
            <div class="flex items-center space-x-6">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="role" value="admin" class="w-4 h-4 text-green-600 focus:ring-green-500" checked>
                    <span class="text-gray-700">Admin / Petugas</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100">
            <button type="submit"
                class="w-full bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700 transition font-bold shadow-md">
                💾 Simpan Admin Baru
            </button>
        </div>
    </form>
</div>
@endsection
