<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteHelper
{
    public static function sendWhatsApp($target, $message)
    {
        $token = env('FONNTE_TOKEN');
        
        if (!$token || empty($target)) {
            Log::warning('Fonnte token missing or target number empty.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // Default kode negara Indonesia
            ]);

            if ($response->successful()) {
                return true;
            } else {
                Log::error('Fonnte Error: ' . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Fonnte Exception: ' . $e->getMessage());
            return false;
        }
    }
}
