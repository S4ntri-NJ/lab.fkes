<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Pastikan ini sesuai dengan migration
    protected $table = 'peminjamans';

    protected $fillable = [
        'peminjam_nama', 'peminjam_nim', 'peminjam_prodi', 'peminjam_semester', 
        'tanggal', 'tenggat_waktu', 'dosen', 'mata_kuliah', 'ruangan_id', 'barang_id', 
        'nama_barang', 'jumlah', 'status', 'no_wa', 'kondisi_kembali', 'keterangan_kembali'
    ];


    public function user() {
        return $this->belongsTo(User::class);
    }

    public function barang() {
        return $this->belongsTo(Barang::class);
    }

    public function ruangan() {
        return $this->belongsTo(Ruangan::class);
    }

    protected static function booted()
    {
        static::created(function ($peminjaman) {

            Notifikasi::create([
                'pesan' => 'Peminjaman baru oleh ' . $peminjaman->peminjam_nama .
                           ' untuk barang ' . $peminjaman->nama_barang,
                'status' => 'baru'
            ]);

        });
    }

}
