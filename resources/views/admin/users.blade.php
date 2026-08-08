@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6 border-b pb-2">
    <h1 class="text-3xl font-bold text-gray-800">
        👥 Daftar Admin / Petugas
    </h1>
    <a href="{{ route('admin.users.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow font-semibold transition flex items-center">
        ➕ Tambah Admin
    </a>
</div>

<div class="overflow-x-auto">
    <table class="min-w-full border border-gray-200 bg-white rounded-lg shadow-sm">
        <thead class="bg-indigo-50 text-indigo-800">
            <tr>
                <th class="px-3 py-2 text-left">#</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">NIM</th>
                <th class="px-3 py-2 text-left">No WhatsApp</th>
                <th class="px-3 py-2 text-left">Email</th>
                <th class="px-3 py-2 text-left">Role</th>
                <th class="px-3 py-2 text-left">Tanggal Daftar</th>
                <th class="px-3 py-2 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-3 py-2">{{ $loop->iteration }}</td>
                    <td class="px-3 py-2">{{ $user->name }}</td>
                    <td class="px-3 py-2">{{ $user->nim ?? '-' }}</td>
                    <td class="px-3 py-2">{{ $user->no_wa ?? '-' }}</td>
                    <td class="px-3 py-2">{{ $user->email }}</td>
                    <td class="px-3 py-2 capitalize">{{ $user->role }}</td>
                    <td class="px-3 py-2">{{ $user->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-3 py-2 space-x-1">
                        {{-- Edit --}}
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600 transition">
                            Edit
                        </a>

                        {{-- Hapus --}}
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
