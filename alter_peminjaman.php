<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

if (!Schema::hasColumn('peminjamans', 'tenggat_waktu')) {
    Schema::table('peminjamans', function(Blueprint $table) {
        $table->date('tenggat_waktu')->nullable();
        $table->integer('terlambat_hari')->nullable()->default(0);
    });
}
echo "Peminjamans table altered successfully.\n";
