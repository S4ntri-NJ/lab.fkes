<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    // ==============================
    // TAMPILKAN DAFTAR BARANG
    // ==============================
    public function index(Request $request)
    {
        $query = Barang::query();

        $query = Barang::query();

        $barangs = $query->get()->map(function ($b) {
            if ($b->stok_kelayakan <= 0) {
                $b->status_stok = 'Stok Habis';
            } elseif ($b->stok_kelayakan <= 5) {
                $b->status_stok = 'Hampir Habis';
            } else {
                $b->status_stok = 'Tersedia';
            }
            return $b;
        });

        return view('barang.index', compact('barangs'));
    }
    // ==============================
    // FORM TAMBAH BARANG
    // ==============================
    public function create()
    {
        return view('barang.create');
    }

    // ==============================
    // SIMPAN BARANG BARU
    // ==============================
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:1',
            'stok_kelayakan'   => 'required|integer|min:0',
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'stok_kelayakan'  => $request->stok_kelayakan,
            'kelayakan' => 'layak', // Default karena kolom kelayakan sudah obsolet
            'stasion' => 0, // Dummy integer value agar tidak error "doesn't have a default value"
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    // ==============================
    // FORM EDIT BARANG
    // ==============================
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    // ==============================
    // UPDATE BARANG
    // ==============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'stok_kelayakan' => 'required|integer|min:0',
        ]);

        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'stok_kelayakan'  => $request->stok_kelayakan,
            'stasion' => 0, // Dummy integer value agar tidak error
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    // ==============================
    // HAPUS BARANG
    // ==============================
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // Cek apakah sedang dipinjam
        $dipinjam = Peminjaman::where('barang_id', $barang->id)
            ->whereIn('status', ['pending', 'approved', 'pending_return'])
            ->exists();

        if ($dipinjam) {
            return back()->with('error', 'Barang ini sedang dipinjam, tidak dapat dihapus.');
        }
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
