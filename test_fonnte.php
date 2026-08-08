<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$token = env('FONNTE_TOKEN');
echo "Token: $token\n";

$response = Illuminate\Support\Facades\Http::withHeaders([
    'Authorization' => $token
])->post('https://api.fonnte.com/send', [
    'target' => '083840084999',
    'message' => 'Test pesan dari sistem.',
    'countryCode' => '62',
]);

echo "Status: " . $response->status() . "\n";
echo "Body: " . $response->body() . "\n";
