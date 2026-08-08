<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Truncate table first to avoid any issues
DB::table('jadwals')->truncate();

// Drop old columns
$columns = ['hari', 'jam', 'kode_mk', 'semester', 'mata_kuliah', 'nama_dosen', 'sks', 'prodi'];
foreach ($columns as $col) {
    if (Schema::hasColumn('jadwals', $col)) {
        Schema::table('jadwals', function($table) use ($col) {
            $table->dropColumn($col);
        });
    }
}

// Add new columns
if (!Schema::hasColumn('jadwals', 'file_pdf')) {
    Schema::table('jadwals', function($table) {
        $table->string('file_pdf')->nullable();
        $table->string('deskripsi')->nullable();
    });
}

echo "Database updated successfully.\n";
