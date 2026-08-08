<?php

namespace App\Http\Controllers;


use App\Models\KepuasanPengguna;
use App\Models\PengaduanLayanan;
use Illuminate\Http\Request;

class KepuasanController extends Controller
{
    public function store(Request $request)
    {
        KepuasanPengguna::create($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih 🙏 Survei berhasil dikirim'
            ]);
        }

        return redirect()->back()->with('success', 'Survei berhasil dikirim');
    }

    public function index()
    {
        $kepuasan = KepuasanPengguna::latest()->get();
        $pengaduan = PengaduanLayanan::latest()->get();

        return view('laporan.index', compact('kepuasan', 'pengaduan'));
    }

    public function destroy($id)
    {
        KepuasanPengguna::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data kepuasan berhasil dihapus.');
    }
}
