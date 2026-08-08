<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            // Tambahkan nilai baru pada ENUM status jika belum ada
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'waiting_return_approval',
                'returned'
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            // Kembalikan ke enum semula (tanpa waiting_return_approval)
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'returned'
            ])->default('pending')->change();
        });
    }
};
