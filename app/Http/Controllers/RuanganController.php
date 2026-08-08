<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangans = Ruangan::orderBy('created_at', 'desc')->get();
        return view('admin.ruangan.index', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
        ]);

        $data = $request->only(['nama_ruangan', 'kategori']);

        Ruangan::create($data);

        return back()->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
        ]);

        $data = $request->only(['nama_ruangan', 'kategori']);

        $ruangan->update($data);

        return back()->with('success', 'Ruangan berhasil diubah.');
    }

    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        
        $ruangan->delete();

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }
}
