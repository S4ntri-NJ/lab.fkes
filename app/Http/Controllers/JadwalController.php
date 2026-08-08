<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::first(); // Hanya ambil 1 baris (jika ada)

        return view('jadwal.index', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string|max:255',
            'file_pdf' => 'nullable|mimes:pdf|max:10240', // Maks 10MB
        ]);

        $jadwal = Jadwal::first();
        if (!$jadwal) {
            $jadwal = new Jadwal();
        }

        $jadwal->deskripsi = $request->deskripsi;

        if ($request->hasFile('file_pdf')) {
            // Hapus file lama jika ada
            if ($jadwal->file_pdf) {
                Storage::disk('public')->delete($jadwal->file_pdf);
            }
            // Simpan file baru
            $path = $request->file('file_pdf')->store('jadwal', 'public');
            $jadwal->file_pdf = $path;
        }

        $jadwal->save();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui');
    }
}
