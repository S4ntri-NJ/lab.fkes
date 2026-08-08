<?php

namespace App\Http\Controllers;

use App\Models\PengaduanLayanan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduan = PengaduanLayanan::latest()->get();
        return view('pengaduan.index', compact('pengaduan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'nullable|email',
            'layanan' => 'required',
            'isi_pengaduan' => 'required',
        ]);

        PengaduanLayanan::create($request->all());

        return redirect()->back()
            ->with('success', 'Pengaduan berhasil dikirim');
    }

    public function destroy($id)
    {
        PengaduanLayanan::findOrFail($id)->delete();

        return redirect()->back()
            ->with('success', 'Pengaduan berhasil dihapus');
    }
}
