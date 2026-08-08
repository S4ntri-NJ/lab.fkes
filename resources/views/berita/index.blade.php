@extends('layouts.app')

@section('content')
    <!-- BERITA & INFORMASI -->
    <section id="berita" class="section-padding">
        <div class="container">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Berita & Informasi</h2>

                <a href="{{ route('berita.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow text-sm font-semibold">
                    + Tambah Berita
                </a>
            </div>

            <!-- TAB MENU -->
            <ul class="nav nav-tabs mb-4" style="display:flex; gap:10px;">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-berita">
                        Berita
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pengumuman">
                        Pengumuman
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-agenda">
                        Agenda
                    </button>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="tab-berita">
                    @forelse ($berita as $item)
                        <div class="card p-3 mb-3">
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid mb-2 rounded"
                                    width="200">
                            @endif

                            <h4>{{ $item->judul }}</h4>
                            <p>{{ $item->deskripsi }}</p>

                            <!-- TOMBOL -->
                            <div class="mt-3 d-flex gap-2">
                                <a href="{{ route('berita.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('berita.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p>Tidak ada data</p>
                    @endforelse
                </div>

                <div class="tab-pane fade" id="tab-pengumuman">
                    @forelse ($pengumuman as $item)
                        <div class="card p-3 mb-3">
                            <h4>{{ $item->judul }}</h4>
                            <p>{{ $item->deskripsi }}</p>

                            <!-- TOMBOL -->
                            <div class="mt-3 d-flex gap-2">
                                <a href="{{ route('berita.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('berita.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p>Tidak ada pengumuman</p>
                    @endforelse
                </div>

                <div class="tab-pane fade" id="tab-agenda">
                    @forelse ($agenda as $item)
                        <div class="card p-3 mb-3">
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid mb-2 rounded"
                                    width="200">
                            @endif
                            <h4>{{ $item->judul }}</h4>
                            <p>{{ $item->deskripsi }}</p>

                            <!-- TOMBOL -->
                            <div class="mt-3 d-flex gap-2">
                                <a href="{{ route('berita.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('berita.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p>Tidak ada agenda</p>
                    @endforelse
                </div>

            </div>

        </div>
    </section>
@endsection
