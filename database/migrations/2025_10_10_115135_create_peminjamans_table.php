<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('barang_id');
            $table->string('nama_barang');
            $table->integer('jumlah');
            
            // Data peminjam
            $table->string('peminjam_nama');
            $table->string('peminjam_nim');
            $table->string('peminjam_prodi');
            $table->string('peminjam_semester');
            $table->string('mata_kuliah')->nullable();
            $table->string('hari')->nullable();
            $table->string('dosen');

            $table->date('tanggal');
            $table->time('jam')->nullable();

            $table->date('return_tanggal')->nullable();
            $table->time('return_jam')->nullable();

            // ✅ Tambahkan status baru agar tidak error
            $table->enum('status', [
                'pending',                 // Menunggu persetujuan peminjaman
                'approved',                // Disetujui oleh admin
                'rejected',                // Ditolak oleh admin
                'waiting_return_approval', // Menunggu persetujuan pengembalian
                'returned'                 // Pengembalian disetujui
            ])->default('pending');

            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('barang_id')->references('id')->on('barangs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
