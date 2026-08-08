<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\User;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\FonnteHelper;

class PeminjamanController extends Controller
{
    /* ============================================================
       DASHBOARD UTAMA (Admin & User)
    ============================================================ */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // === Data untuk Admin ===
            $totalBarang = Barang::count();
            $totalPeminjaman = Peminjaman::count();
            $totalUser = User::where('role', 'user')->count();
            $peminjamanTerbaru = Peminjaman::latest()->take(5)->get();

            return view('dashboard', compact(
                'totalBarang',
                'totalPeminjaman',
                'totalUser',
                'peminjamanTerbaru'
            ));
        } else {
            // === Data untuk User ===
            $peminjamanSaya = Peminjaman::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $totalPinjam = Peminjaman::where('user_id', $user->id)->count();
            $totalDisetujui = Peminjaman::where('user_id', $user->id)->where('status', 'approved')->count();
            $totalDikembalikan = Peminjaman::where('user_id', $user->id)->where('status', 'returned')->count();

            return view('dashboard', compact(
                'peminjamanSaya',
                'totalPinjam',
                'totalDisetujui',
                'totalDikembalikan'
            ));
        }
    }

    /* ============================================================
       DAFTAR PEMINJAMAN
    ============================================================ */
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $peminjamans = Peminjaman::with('user', 'barang')
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy(function($item) {
                    return $item->user_id . '_' . \Carbon\Carbon::parse($item->created_at)->format('Y-m-d_H:i:s');
                });
        } else {
            // Untuk user di halaman index, kita tidak perlu $peminjamans lagi karena dipindah ke riwayat
            $peminjamans = collect();
        }

        $barangs = \App\Models\Barang::all();

        return view('peminjaman.index', compact('peminjamans', 'barangs'));
    }

    public function riwayat()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('peminjaman.index');
        }

        $peminjamans = collect(); // History berdasarkan login sudah tidak digunakan, bisa diarahkan ke cek status publik

        return view('peminjaman.riwayat', compact('peminjamans'));
    }

    /* ============================================================
       FORM & SIMPAN PEMINJAMAN BARU
    ============================================================ */
    public function create()
    {
        $barangs = Barang::where('stok_kelayakan', '>', 0)->get();
        $ruangans = \App\Models\Ruangan::all();
        return view('peminjaman.create', compact('barangs', 'ruangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barangs,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'nama' => 'required|string|max:255',
            'nim' => 'nullable|string|max:50',
            'no_wa' => 'required|string|max:20',
            'prodi' => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:50',
            'mata_kuliah' => 'nullable|string|max:255',
            'dosen' => 'required|string|max:255',
            'ruangan_id' => 'required|exists:ruangans,id',
            'tenggat_waktu' => 'required|date|after_or_equal:tanggal',
        ]);

        // Cek validasi stok untuk SEMUA barang yang dipilih sebelum menyimpan satupun
        $barangsToBorrow = [];
        foreach ($request->barang_id as $index => $b_id) {
            $barang = Barang::findOrFail($b_id);
            $qty = $request->jumlah[$index] ?? 1;

            if ($qty > $barang->stok_kelayakan) {
                return back()->with('error', 'Jumlah peminjaman untuk barang "' . $barang->nama_barang . '" melebihi stok layak yang tersedia.');
            }
            
            $barangsToBorrow[] = [
                'barang' => $barang,
                'jumlah' => $qty
            ];
        }

        // Jika semua stok aman, simpan ke database
        foreach ($barangsToBorrow as $item) {
            Peminjaman::create([
                'barang_id' => $item['barang']->id,
                'nama_barang' => $item['barang']->nama_barang,
                'jumlah' => $item['jumlah'],
                'tanggal' => $request->tanggal,
                'peminjam_nama' => $request->nama,
                'peminjam_nim' => $request->nim,
                'no_wa' => $request->no_wa,
                'peminjam_prodi' => $request->prodi,
                'peminjam_semester' => $request->semester,
                'mata_kuliah' => $request->mata_kuliah,
                'dosen' => $request->dosen,
                'ruangan_id' => $request->ruangan_id,
                'tenggat_waktu' => $request->tenggat_waktu,
                'status' => 'pending',
            ]);
        }

        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan oleh Admin.');
        }

        return back()->with('success', 'Permintaan peminjaman berhasil diajukan. Silakan tunggu notifikasi WhatsApp dari Admin.');
    }

    /* ============================================================
       EDIT PEMINJAMAN
    ============================================================ */
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $barangs = Barang::all();

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk mengedit data ini.');
        }

        // Cegah edit jika status bukan pending (untuk menghindari ketidaksesuaian stok)
        if ($peminjaman->status !== 'pending' && Auth::user()->role !== 'admin') {
            return redirect()->route('peminjaman.index')->with('error', 'Peminjaman yang sudah diproses tidak dapat diedit.');
        }

        return view('peminjaman.edit', compact('peminjaman', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk mengedit data ini.');
        }

        // Cegah update jika status bukan pending
        if ($peminjaman->status !== 'pending' && Auth::user()->role !== 'admin') {
            return redirect()->route('peminjaman.index')->with('error', 'Peminjaman yang sudah diproses tidak dapat diubah.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'peminjam_nama' => 'nullable|string|max:255',
            'peminjam_nim' => 'nullable|string|max:50',
            'no_wa' => 'nullable|string|max:20',
            'peminjam_prodi' => 'nullable|string|max:100',
            'peminjam_semester' => 'nullable|string|max:50',
            'mata_kuliah' => 'nullable|string|max:255',
            'dosen' => 'nullable|string|max:255',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Jika peminjaman yang diedit masih pending, validasi stok biasa
        if ($request->jumlah > $barang->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $peminjaman->update([
            'barang_id' => $request->barang_id,
            'nama_barang' => $barang->nama_barang,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'peminjam_nama' => $request->peminjam_nama,
            'peminjam_nim' => $request->peminjam_nim,
            'no_wa' => $request->no_wa,
            'peminjam_prodi' => $request->peminjam_prodi,
            'peminjam_semester' => $request->peminjam_semester,
            'mata_kuliah' => $request->mata_kuliah,
            'dosen' => $request->dosen,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    /* ============================================================
       APPROVE / REJECT PEMINJAMAN
    ============================================================ */
    public function confirmBulk(Request $request)
    {
        $keputusan = $request->input('keputusan', []);
        $successApprove = 0;
        $successReject = 0;
        
        foreach ($keputusan as $id => $keputusanItem) {
            $peminjaman = Peminjaman::find($id);
            if ($peminjaman && $peminjaman->status === 'pending') {
                if ($keputusanItem === 'approve') {
                    $barang = $peminjaman->barang;
                    if ($barang && $peminjaman->jumlah <= $barang->stok_kelayakan) {
                        $peminjaman->status = 'approved';
                        // $peminjaman->tenggat_waktu sudah tersimpan dari form awal
                        $peminjaman->save();

                        $barang->stok -= $peminjaman->jumlah;
                        $barang->stok_kelayakan = max(0, $barang->stok_kelayakan - $peminjaman->jumlah); 
                        $barang->save();

                        if ($peminjaman->no_wa) {
                            $tglTenggat = \Carbon\Carbon::parse($peminjaman->tenggat_waktu)->translatedFormat('d F Y');
                            $pesan = "Halo {$peminjaman->nama}!\n\n"
                                   . "Permintaan peminjaman barang Anda telah *DISETUJUI*.\n"
                                   . "Barang: {$peminjaman->nama_barang}\n"
                                   . "Jumlah: {$peminjaman->jumlah}\n"
                                   . "Batas Waktu Pengembalian: *{$tglTenggat}*\n\n"
                                   . "Silakan ambil barang di laboratorium sesuai jadwal.\n"
                                   . "Terima kasih.";
                            FonnteHelper::sendWhatsApp($peminjaman->no_wa, $pesan);
                        }
                        $successApprove++;
                    }
                } elseif ($keputusanItem === 'reject') {
                    $peminjaman->status = 'rejected';
                    $peminjaman->save();

                    if ($peminjaman->no_wa) {
                        $pesan = "Halo {$peminjaman->nama},\n\n"
                               . "Mohon maaf, permintaan peminjaman barang Anda *DITOLAK*.\n"
                               . "Barang: {$peminjaman->nama_barang}\n"
                               . "Jumlah: {$peminjaman->jumlah}\n\n"
                               . "Silakan hubungi admin laboratorium untuk informasi lebih lanjut.";
                        FonnteHelper::sendWhatsApp($peminjaman->no_wa, $pesan);
                    }
                    $successReject++;
                }
            }
        }
        
        return back()->with('success', "Berhasil dikonfirmasi: $successApprove disetujui, $successReject ditolak.");
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status !== 'pending') return back()->with('error', 'Peminjaman bukan pending.');

        $barang = $peminjaman->barang;
        if (!$barang) return back()->with('error', 'Barang tidak ditemukan.');
        if ($peminjaman->jumlah > $barang->stok_kelayakan) return back()->with('error', 'Stok layak tidak cukup.');

        $peminjaman->status = 'approved';
        // $peminjaman->tenggat_waktu sudah tersimpan dari form awal
        $peminjaman->save();

        $barang->stok -= $peminjaman->jumlah;
        $barang->stok_kelayakan = max(0, $barang->stok_kelayakan - $peminjaman->jumlah); 
        $barang->save();

        // Kirim Notifikasi WA jika user punya nomor WA
        if ($peminjaman->no_wa) {
            $tglTenggat = \Carbon\Carbon::parse($peminjaman->tenggat_waktu)->translatedFormat('d F Y');
            $pesan = "Halo {$peminjaman->nama}!\n\n"
                   . "Permintaan peminjaman barang Anda telah *DISETUJUI*.\n"
                   . "Barang: {$peminjaman->nama_barang}\n"
                   . "Jumlah: {$peminjaman->jumlah}\n"
                   . "Batas Waktu Pengembalian: *{$tglTenggat}*\n\n"
                   . "Silakan ambil barang di laboratorium sesuai jadwal.\n"
                   . "Terima kasih.";
            FonnteHelper::sendWhatsApp($peminjaman->no_wa, $pesan);
        }

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status !== 'pending') return back()->with('error', 'Status tidak valid.');

        $peminjaman->status = 'rejected';
        $peminjaman->save();

        // Kirim Notifikasi WA jika user punya nomor WA
        if ($peminjaman->no_wa) {
            $pesan = "Halo {$peminjaman->peminjam_nama},\n\n"
                   . "Mohon maaf, permintaan peminjaman barang Anda *DITOLAK*.\n"
                   . "Barang: {$peminjaman->nama_barang}\n"
                   . "Jumlah: {$peminjaman->jumlah}\n\n"
                   . "Silakan hubungi admin laboratorium untuk informasi lebih lanjut.";
            FonnteHelper::sendWhatsApp($peminjaman->no_wa, $pesan);
        }

        return back()->with('success', 'Peminjaman ditolak.');
    }

    /* ============================================================
       TERIMA PENGEMBALIAN (1-KLIK ADMIN)
    ============================================================ */
    public function returnItem(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Cek status
        if ($peminjaman->status !== 'approved') {
            return back()->with('error', 'Peminjaman ini belum disetujui atau sudah dikembalikan.');
        }

        // Cek keterlambatan otomatis
        $is_terlambat = \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($peminjaman->tenggat_waktu)->startOfDay());

        $keterangan = $request->input('keterangan_kembali');
        $qtyBaik = (int) $request->input('jumlah_baik', 0);
        $qtyRusak = (int) $request->input('jumlah_rusak', 0);
        $qtyHilang = (int) $request->input('jumlah_hilang', 0);

        if (($qtyBaik + $qtyRusak + $qtyHilang) !== $peminjaman->jumlah) {
            return back()->with('error', 'Total barang yang dikembalikan tidak sesuai dengan jumlah pinjaman.');
        }

        $barang = Barang::find($peminjaman->barang_id);

        $conditions = [
            'baik' => $qtyBaik,
            'rusak' => $qtyRusak,
            'hilang' => $qtyHilang
        ];

        $isFirst = true;
        foreach ($conditions as $kondisi => $qty) {
            if ($qty > 0) {
                if ($isFirst) {
                    $peminjaman->jumlah = $qty;
                    $peminjaman->kondisi_kembali = $kondisi;
                    $peminjaman->keterangan_kembali = $keterangan;
                    $peminjaman->is_terlambat = $is_terlambat;
                    $peminjaman->status = 'returned';
                    $peminjaman->save();
                    $isFirst = false;
                } else {
                    $newPem = $peminjaman->replicate();
                    $newPem->jumlah = $qty;
                    $newPem->kondisi_kembali = $kondisi;
                    $newPem->save();
                }

                if ($barang) {
                    if ($kondisi === 'baik') {
                        $barang->stok += $qty;
                        $barang->stok_kelayakan += $qty;
                    } elseif ($kondisi === 'rusak') {
                        $barang->stok += $qty;
                    }
                }
            }
        }
        
        if ($barang) {
            $barang->save();
        }

        return back()->with('success', 'Barang berhasil dikembalikan. Status kondisi dan stok telah diperbarui.');
    }

    public function returnBulk(Request $request)
    {
        $request->validate([
            'peminjaman_ids' => 'required|array',
            'peminjaman_ids.*' => 'exists:peminjamans,id'
        ]);

        foreach ($request->peminjaman_ids as $id) {
            $peminjaman = Peminjaman::findOrFail($id);

            // Hanya proses yang statusnya approved
            if ($peminjaman->status === 'approved') {
                $is_terlambat = \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($peminjaman->tenggat_waktu)->startOfDay());
                
                $peminjaman->kondisi_kembali = 'baik'; // Default untuk bulk return
                $peminjaman->is_terlambat = $is_terlambat;
                $peminjaman->status = 'returned';
                $peminjaman->save();

                // Kembalikan stok (karena kondisi default baik)
                $barang = Barang::find($peminjaman->barang_id);
                if ($barang) {
                    $barang->stok += $peminjaman->jumlah;
                    $barang->stok_kelayakan += $peminjaman->jumlah;
                    $barang->save();
                }
            }
        }

        return back()->with('success', 'Semua barang yang disetujui telah berhasil dikembalikan (Kondisi: Baik) dan stok diperbarui.');
    }

    /* ============================================================
       CETAK PDF
    ============================================================ */
    public function cetakPdf()
    {
        $peminjamans = Peminjaman::with('user', 'barang')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function($item) {
                return $item->user_id . '_' . \Carbon\Carbon::parse($item->created_at)->format('Y-m-d_H:i:s');
            });
            
        $pdf = Pdf::loadView('peminjaman.laporan', compact('peminjamans'))->setPaper('A4', 'landscape');
        return $pdf->download('laporan_peminjaman.pdf');
    }

    /* ============================================================
       HAPUS PEMINJAMAN (ADMIN)
    ============================================================ */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($peminjaman->status === 'approved') {
            $barang = Barang::find($peminjaman->barang_id);
            if ($barang) {
                $barang->stok += $peminjaman->jumlah;
                // Sinkronisasi stok kelayakan bertambah kembali saat data peminjaman dihapus
                $barang->stok_kelayakan += $peminjaman->jumlah;
                $barang->save();
            }
        }

        $peminjaman->delete();

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
    /* ============================================================
   LAPORAN PEMINJAMAN (PDF)
============================================================ */
    public function laporan()
    {
        $peminjamans = Peminjaman::with('barang')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function($item) {
                return $item->nama . '_' . \Carbon\Carbon::parse($item->created_at)->format('Y-m-d_H:i:s');
            });

        $pdf = Pdf::loadView('peminjaman.laporan', compact('peminjamans'))
            ->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-peminjaman-barang.pdf');
    }

    /* ============================================================
       CEK STATUS PEMINJAMAN (PUBLIK)
    ============================================================ */
    public function cekStatus(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|min:3',
        ]);

        $keyword = $request->keyword;

        // Cari peminjaman berdasarkan NIM atau No WA
        $peminjamans = Peminjaman::where('peminjam_nim', $keyword)
            ->orWhere('no_wa', $keyword)
            ->orderBy('created_at', 'desc')
            ->get();

        return back()->with([
            'cek_status_result' => true,
            'cek_status_data' => $peminjamans,
            'cek_status_keyword' => $keyword
        ]);
    }
}
