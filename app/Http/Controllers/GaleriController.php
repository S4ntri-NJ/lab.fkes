<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    // 🔹 Tampilkan semua data
    public function index()
    {
        $galeri = Galeri::latest()->get();
        return view('galeri.index', compact('galeri'));
    }

    // 🔹 Form tambah
    public function create(Request $request)
    {
        $tipe = $request->get('tipe', 'foto'); // default foto
        return view('galeri.create', compact('tipe'));
    }

    // 🔹 Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tipe' => 'required|in:foto,video',
        ]);

        $data = [
            'judul' => $request->judul,
            'tipe' => $request->tipe,
        ];

        if ($request->tipe == 'foto') {
            if ($request->hasFile('file')) {
                $file = $request->file('file')->store('galeri', 'public');
                $data['foto'] = $file;
            }
            $data['link_video'] = null;
        }

        if ($request->tipe == 'video') {
            $data['link_video'] = $request->link_video;
            $data['foto'] = null;

            $videoId = extractYoutubeId($request->link_video);

            $data['link_video'] = $videoId;
        }

        Galeri::create($data);

        return redirect()->route('galeri.index')->with('success', 'Berhasil ditambahkan');
    }

    // 🔹 Form edit
    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('galeri.edit', compact('galeri'));
    }

    // 🔹 Update data
    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'foto' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Cek jika upload foto baru
        if ($request->hasFile('foto')) {
            $file = $request->file('foto')->store('galeri', 'public');
            $galeri->foto = $file;
        }

        $galeri->judul = $request->judul;
        $galeri->save();

        return redirect()->route('galeri.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // 🔹 Hapus data
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        // (optional) hapus file juga
        // Storage::disk('public')->delete($galeri->foto);

        $galeri->delete();

        return redirect()->route('galeri.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
