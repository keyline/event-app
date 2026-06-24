<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class WhatsAppService
{
    public function sendEventPass(string $phone, string $imagePath, string $message): void
    {
        $payload = [
            'to' => $phone,
            'image_path' => Storage::disk('public')->url($imagePath),
            'message' => $message,
        ];

        if (!config('services.whatsapp.api_url') || !config('services.whatsapp.api_token')) {
            Log::info('WhatsApp credentials missing; event pass payload logged.', $payload);
            return;
        }

        // Add WhatsApp Cloud API or third-party provider-specific media upload/message calls here.
        Http::withToken(config('services.whatsapp.api_token'))
            ->post(config('services.whatsapp.api_url'), $payload)
            ->throw();
    }
}
