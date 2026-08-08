<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Jika kolom 'status' bertipe enum, ubah jadi string agar fleksibel
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->string('status', 50)->change();
        });

        // (Opsional) ubah nilai enum lama ke string normal kalau perlu
        DB::statement("UPDATE peminjamans SET status = 'pending' WHERE status IS NULL");
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected', 'returned'])->change();
        });
    }
};
