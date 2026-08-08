<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$users = Illuminate\Support\Facades\DB::select('SELECT id, name, no_wa FROM users');
foreach($users as $user) {
    echo "ID: {$user->id}, Name: {$user->name}, WA: " . ($user->no_wa ?? 'NULL') . "\n";
}
