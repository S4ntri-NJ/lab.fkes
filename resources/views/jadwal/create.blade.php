@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Jadwal</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('jadwal.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Hari</label>
                        <select name="hari" class="form-control">
                            <option value="">-- Pilih Hari --</option>
                            @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                                <option value="{{ $hari }}">{{ $hari }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Jam</label>
                        <input type="text" name="jam" class="form-control" placeholder="08:00 - 10:00">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Kode MK</label>
                        <input type="text" name="kode_mk" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Semester</label>
                        <select name="semester" class="form-control">
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Mata Kuliah</label>
                        <input type="text" name="mata_kuliah" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nama Dosen</label>
                        <input type="text" name="nama_dosen" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>SKS</label>
                        <input type="number" name="sks" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Prodi</label>
                        <input type="text" name="prodi" class="form-control">
                    </div>
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection