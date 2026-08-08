@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Galeri</h2>

        <ul class="nav nav-tabs mb-4" style="display:flex; gap:10px;">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-foto">
                    Foto
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-video">
                    Video
                </button>
            </li>
        </ul>

        <div class="d-flex gap-2 mb-3">
            <a href="{{ route('galeri.create', ['tipe' => 'foto']) }}" class="btn btn-primary">
                Tambah Foto
            </a>

            <a href="{{ route('galeri.create', ['tipe' => 'video']) }}" class="btn btn-success">
                Tambah Video
            </a>
        </div>

        <div class="tab-content">

            <!-- TAB FOTO -->
            <div class="tab-pane fade show active" id="tab-foto">
                <div class="row">
                    @foreach ($galeri->where('tipe', 'foto') as $g)
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <img src="{{ asset('storage/' . $g->foto) }}" class="card-img-top">

                                <div class="card-body">
                                    <h5>{{ $g->judul }}</h5>

                                    <a href="{{ route('galeri.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('galeri.destroy', $g->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- TAB VIDEO -->
            <div class="tab-pane fade" id="tab-video">
                <div class="row">
                    @foreach ($galeri->where('tipe', 'video') as $g)
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube.com/embed/{{ $g->link_video }}" frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                                <div class="card-body">
                                    <h5>{{ $g->judul }}</h5>

                                    <a href="{{ route('galeri.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('galeri.destroy', $g->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
@endsection
