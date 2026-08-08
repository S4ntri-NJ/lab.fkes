@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6">

        <h1 class="text-2xl font-bold mb-4">
            📊 Laporan Kepuasan Pengguna
        </h1>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">No</th>
                        <th class="border px-4 py-2">Nama</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Layanan</th>
                        <th class="border px-4 py-2">Kepuasan</th>
                        <th class="border px-4 py-2">Saran</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kepuasan as $index => $d)
                        <tr>
                            <td class="border px-4 py-2">{{ $index + 1 }}</td>
                            <td class="border px-4 py-2">{{ $d->nama }}</td>
                            <td class="border px-4 py-2">{{ $d->email ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ $d->jenis_layanan }}</td>
                            <td class="border px-4 py-2">
                                @if ($d->tingkat_kepuasan == 'Sangat Puas')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                        {{ $d->tingkat_kepuasan }}
                                    </span>
                                @elseif($d->tingkat_kepuasan == 'Puas')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                        {{ $d->tingkat_kepuasan }}
                                    </span>
                                @elseif($d->tingkat_kepuasan == 'Cukup')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">
                                        {{ $d->tingkat_kepuasan }}
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">
                                        {{ $d->tingkat_kepuasan }}
                                    </span>
                                @endif
                            </td>
                            <td class="border px-4 py-2">{{ $d->saran ?: '-' }}</td>
                            <td class="border px-4 py-2">
                                {{ $d->created_at->format('d-m-Y H:i') }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                <form action="{{ route('kepuasan.destroy', $d->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500">
                                Belum ada data kepuasan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===================== --}}
        {{-- LAPORAN PENGADUAN --}}
        {{-- ===================== --}}

        <hr class="my-10">

        <h1 class="text-2xl font-bold mb-4">
            📢 Laporan Pengaduan Layanan
        </h1>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">No</th>
                        <th class="border px-4 py-2">Nama</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Layanan</th>
                        <th class="border px-4 py-2">Isi Pengaduan</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduan as $index => $p)
                        <tr>
                            <td class="border px-4 py-2">{{ $index + 1 }}</td>
                            <td class="border px-4 py-2">{{ $p->nama }}</td>
                            <td class="border px-4 py-2">{{ $p->email ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ $p->layanan }}</td>
                            <td class="border px-4 py-2">{{ $p->isi_pengaduan }}</td>
                            <td class="border px-4 py-2">
                                {{ $p->created_at->format('d-m-Y H:i') }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                <form action="{{ route('pengaduan.destroy', $p->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">
                                Belum ada data pengaduan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
