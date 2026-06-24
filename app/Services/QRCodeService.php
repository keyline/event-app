<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Illuminate\Support\Facades\Storage;

class QRCodeService
{
    public function generate(string $token, string $registrationNo): string
    {
        $relativePath = 'passes/qr-'.$registrationNo.'.png';
        Storage::disk('public')->makeDirectory('passes');

        $result = (new Builder())->build(data: $token, size: 360, margin: 18);
        $result->saveToFile(Storage::disk('public')->path($relativePath));

        return $relativePath;
    }
}
