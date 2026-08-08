<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KepuasanPengguna extends Model
{
    protected $table = 'kepuasan_penggunas';

    protected $fillable = [
        'nama',
        'email',
        'jenis_layanan',
        'tingkat_kepuasan',
        'saran'
    ];
}

