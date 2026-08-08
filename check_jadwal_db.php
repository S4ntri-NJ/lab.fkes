<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$j = \App\Models\Jadwal::first();
echo "Jadwal exists: " . ($j ? 'Yes' : 'No') . "\n";
if ($j) {
    echo "PDF: " . ($j->file_pdf ?? 'NULL') . "\n";
    echo "Deskripsi: " . ($j->deskripsi ?? 'NULL') . "\n";
}
