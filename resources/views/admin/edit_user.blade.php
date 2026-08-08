@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">
    ✏️ Edit Admin / Petugas
</h1>

<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5 max-w-md">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
            class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">NIP / NIDN (Opsional)</label>
        <input type="text" name="nim" value="{{ old('nim', $user->nim) }}"
            class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700">No WhatsApp (Opsional)</label>
        <input type="text" name="no_wa" value="{{ old('no_wa', $user->no_wa) }}"
            class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
            class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700">Role</label>
        <select name="role" required class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin / Petugas</option>
            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User (Mahasiswa)</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700">Password (kosongkan jika tidak ingin diubah)</label>
        <input type="password" name="password"
            class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700">Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
            class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <button type="submit"
        class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition">
        Simpan Perubahan
    </button>
</form>
@endsection
