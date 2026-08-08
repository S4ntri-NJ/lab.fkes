@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Galeri</h2>

    <form action="{{ route('galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" value="{{ $galeri->judul }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
            <img src="{{ asset('storage/'.$galeri->foto) }}" width="100" class="mt-2">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection