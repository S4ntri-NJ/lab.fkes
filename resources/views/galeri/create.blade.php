@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Tambah {{ $tipe == 'foto' ? 'Foto' : 'Video' }}</h2>

        <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="tipe" value="{{ $tipe }}">

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control">
            </div>

            @if ($tipe == 'foto')
                <div class="mb-3">
                    <label>Upload Foto</label>
                    <input type="file" name="file" class="form-control">
                </div>
            @endif

            @if ($tipe == 'video')
                <div class="mb-3">
                    <label>Link Video (YouTube)</label>
                    <input type="text" name="link_video" class="form-control">
                </div>
            @endif

            <button class="btn btn-success">Simpan</button>
        </form>
    </div>
@endsection
