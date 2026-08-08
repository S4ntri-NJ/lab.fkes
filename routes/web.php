<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KepuasanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PengaduanController;
use App\Models\Barang;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Jadwal;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🔹 Halaman utama redirect ke daftar peminjaman
Route::get('/', function () {
    return redirect()->route('laboratorium');
});


Route::get('/laboratorium', function () {
    $barangs = Barang::all();
    $beritas = Berita::latest()->get();
    $galeri = Galeri::latest()->get();
    $jadwal = Jadwal::all(); // 🔥 TAMBAHKAN INI
    $ruangans = \App\Models\Ruangan::all();

    return view('lab.home', compact('barangs', 'beritas', 'galeri', 'jadwal', 'ruangans'));
})->name('laboratorium');

Route::post('/cek-status', [PeminjamanController::class, 'cekStatus'])->name('peminjaman.cek_status');

// ===============================
// 🔹 ROUTE FRONT-END (PUBLIK)
// ===============================

Route::post('/kepuasan', [KepuasanController::class, 'store'])
    ->name('kepuasan.store');

Route::get('/laporan', [KepuasanController::class, 'index'])
    ->name('laporan.index');

Route::delete('/kepuasan/{id}', [KepuasanController::class, 'destroy'])
    ->name('kepuasan.destroy');

// tampil halaman pengaduan (form + tabel)
Route::get('/pengaduan', [PengaduanController::class, 'index'])
    ->name('pengaduan.index');

// simpan pengaduan
Route::post('/pengaduan', [PengaduanController::class, 'store'])
    ->name('pengaduan.store');

// hapus pengaduan
Route::delete('/pengaduan/{id}', [PengaduanController::class, 'destroy'])
    ->name('pengaduan.destroy');

// Form Peminjaman Publik
Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');



// 🔹 Auth bawaan Laravel Breeze
require __DIR__ . '/auth.php';

// 🔹 Semua route di bawah ini hanya untuk user yang sudah login
Route::middleware(['auth'])->group(function () {
    // ==========================================================
    Route::get('/dashboard', [App\Http\Controllers\PeminjamanController::class, 'dashboard'])
        ->middleware(['auth'])
        ->name('dashboard');

    // 🔹 Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================================
    // 🔹 PEMINJAMAN (bisa dilihat oleh Admin & User)
    // ==========================================================
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::get('/peminjaman/riwayat', [PeminjamanController::class, 'riwayat'])->name('peminjaman.riwayat');
    Route::get('/peminjaman/laporan', [PeminjamanController::class, 'laporan'])
        ->name('peminjaman.laporan');

    // 👉 Tambahan route edit & update agar form edit tidak error
    Route::get('/peminjaman/{id}/edit', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');
    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    Route::post('/peminjaman/{id}/return', [PeminjamanController::class, 'returnItem'])->name('peminjaman.return');
    Route::post('/peminjaman/return-bulk', [PeminjamanController::class, 'returnBulk'])->name('peminjaman.returnBulk');

    // 🔹 Cetak laporan PDF
    Route::get('/peminjaman/pdf', [PeminjamanController::class, 'cetakPdf'])->name('peminjaman.pdf');

    // 🔹 PENGEMBALIAN (USER) - DINONAKTIFKAN KARENA 1-KLIK ADMIN
    // Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
    // Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');

    // ==========================================================
    // 🔹 HANYA UNTUK ADMIN
    // ==========================================================
    Route::middleware(['admin'])->group(function () {

        Route::get('/peminjaman/approve/{id}', [PeminjamanController::class, 'approve'])
            ->name('peminjaman.approve');

        Route::get('/peminjaman/reject/{id}', [PeminjamanController::class, 'reject'])
            ->name('peminjaman.reject');

        Route::post('/peminjaman/confirm-bulk', [PeminjamanController::class, 'confirmBulk'])
            ->name('peminjaman.confirmBulk');
            
        Route::post('/peminjaman/return/{id}', [PeminjamanController::class, 'returnItem'])->name('peminjaman.return');

        // 🔴 TAMBAHKAN DI SINI (1 BARIS SAJA)
        Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])
            ->name('peminjaman.destroy');
        // ======================================================
        // CRUD Ruangan
        // ======================================================
        Route::get('/ruangan', [\App\Http\Controllers\RuanganController::class, 'index'])->name('ruangan.index');
        Route::post('/ruangan', [\App\Http\Controllers\RuanganController::class, 'store'])->name('ruangan.store');
        Route::put('/ruangan/{id}', [\App\Http\Controllers\RuanganController::class, 'update'])->name('ruangan.update');
        Route::delete('/ruangan/{id}', [\App\Http\Controllers\RuanganController::class, 'destroy'])->name('ruangan.destroy');

        // ======================================================
        // CRUD Barang
        // ======================================================
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

        // ======================================================
        // Manajemen User (khusus admin)
        // ======================================================
        Route::get('/admin/users', [AdminController::class, 'indexUser'])->name('admin.users');
        Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
        Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

        // ======================================================
        // CMS Website (khusus admin)
        // ======================================================
        Route::resource('jadwal', JadwalController::class);
        Route::resource('berita', BeritaController::class);
        Route::resource('galeri', GaleriController::class);
    });

    Route::get('/notifikasi', function () {

        $notifikasis = \App\Models\Notifikasi::latest()->get();

        return view('notifikasi.index', compact('notifikasis'));
    })->name('notifikasi.index');

});
