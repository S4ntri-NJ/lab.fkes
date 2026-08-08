<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaduanLayanan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan_layanans';

    protected $fillable = [
        'nama',
        'email',
        'layanan',
        'isi_pengaduan',
    ];
}
