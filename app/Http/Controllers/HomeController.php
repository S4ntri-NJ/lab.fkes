<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        $beritas = Berita::latest()->get();
        $galeri = Galeri::latest()->get();
        $jadwal = Jadwal::all();

        return view('lab.home', compact('barangs', 'beritas', 'galeri', 'jadwal'));
    }
}
