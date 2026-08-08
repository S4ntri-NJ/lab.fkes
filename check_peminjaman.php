<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$peminjamans = Illuminate\Support\Facades\DB::select('SELECT p.id, p.status, p.user_id, u.name, u.no_wa FROM peminjamans p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC LIMIT 5');
foreach($peminjamans as $p) {
    echo "Peminjaman ID: {$p->id}, Status: {$p->status}, User: {$p->name}, WA: " . ($p->no_wa ?? 'NULL') . "\n";
}
