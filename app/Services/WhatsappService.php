<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function send(string $phone, string $message): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN'),
            ])->post('https://api.fonnte.com/send', [
                'target'  => $phone,
                'message' => $message,
            ]);

            Log::info('WA sent to ' . $phone . ' | Response: ' . $response->body());
            return $response->successful();

        } catch (\Exception $e) {
            Log::error('WA Error: ' . $e->getMessage());
            return false;
        }
    }
}