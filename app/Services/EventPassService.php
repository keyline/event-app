<?php

namespace App\Services;

use App\Models\EventRegistration;
use Illuminate\Support\Facades\Storage;

class EventPassService
{
    public function generate(EventRegistration $registration, string $qrPath): string
    {
        $registration->loadMissing('event.company', 'event.passTemplate');
        $template = $registration->event->passTemplate;
        $config = $template?->config ?: $this->defaultConfig();
        $canvas = $this->canvas($template?->background_image);
        $width = imagesx($canvas);
        $height = imagesy($canvas);

        if ($registration->user_photo) {
            $this->placeImage($canvas, Storage::disk('public')->path($registration->user_photo), $config['photo'] ?? [], $width, $height);
        }

        $this->placeImage($canvas, Storage::disk('public')->path($qrPath), $config['qr'] ?? [], $width, $height);
        $this->placeText($canvas, $registration, $config['texts'] ?? []);

        $relativePath = 'passes/pass-'.$registration->registration_no.'.png';
        Storage::disk('public')->makeDirectory('passes');
        imagepng($canvas, Storage::disk('public')->path($relativePath));
        imagedestroy($canvas);

        return $relativePath;
    }

    public function defaultConfig(): array
    {
        return [
            'photo' => ['x' => 60, 'y' => 150, 'width' => 170, 'height' => 170],
            'qr' => ['x' => 560, 'y' => 140, 'width' => 170, 'height' => 170],
            'texts' => [
                ['text' => '{event_title}', 'x' => 60, 'y' => 70, 'size' => 26],
                ['text' => 'Name: {name}', 'x' => 260, 'y' => 175, 'size' => 18],
                ['text' => 'Reg No: {registration_no}', 'x' => 260, 'y' => 215, 'size' => 16],
                ['text' => 'Venue: {venue}', 'x' => 260, 'y' => 255, 'size' => 16],
                ['text' => '{company_name}', 'x' => 60, 'y' => 380, 'size' => 16],
            ],
        ];
    }

    private function canvas(?string $backgroundPath)
    {
        if ($backgroundPath && Storage::disk('public')->exists($backgroundPath)) {
            return $this->imageFromPath(Storage::disk('public')->path($backgroundPath));
        }

        $canvas = imagecreatetruecolor(800, 450);
        imagefilledrectangle($canvas, 0, 0, 800, 450, imagecolorallocate($canvas, 246, 248, 252));
        imagefilledrectangle($canvas, 0, 0, 800, 110, imagecolorallocate($canvas, 15, 23, 42));

        return $canvas;
    }

    private function placeImage($canvas, string $path, array $box, int $canvasWidth, int $canvasHeight): void
    {
        if (!is_file($path)) {
            return;
        }

        $src = $this->imageFromPath($path);
        $w = (int) ($box['width'] ?? 160);
        $h = (int) ($box['height'] ?? 160);
        $x = max(0, min((int) ($box['x'] ?? 0), $canvasWidth - $w));
        $y = max(0, min((int) ($box['y'] ?? 0), $canvasHeight - $h));
        imagecopyresampled($canvas, $src, $x, $y, 0, 0, $w, $h, imagesx($src), imagesy($src));
        imagedestroy($src);
    }

    private function placeText($canvas, EventRegistration $registration, array $texts): void
    {
        foreach ($texts as $line) {
            $text = $this->replaceTokens((string) ($line['text'] ?? ''), $registration);
            $color = ((int) ($line['y'] ?? 0)) < 115
                ? imagecolorallocate($canvas, 255, 255, 255)
                : imagecolorallocate($canvas, 20, 25, 35);
            imagestring($canvas, 5, (int) ($line['x'] ?? 20), (int) ($line['y'] ?? 20), $text, $color);
        }
    }

    private function replaceTokens(string $text, EventRegistration $registration): string
    {
        $data = $registration->submitted_data ?? [];
        $tokens = [
            'registration_no' => $registration->registration_no,
            'event_title' => $registration->event->title,
            'venue' => $registration->event->venue,
            'company_name' => $registration->company->name,
        ];

        foreach (array_merge($data, $tokens) as $key => $value) {
            $text = str_replace('{'.$key.'}', is_array($value) ? implode(', ', $value) : (string) $value, $text);
        }

        return $text;
    }

    private function imageFromPath(string $path)
    {
        return match (exif_imagetype($path)) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
            IMAGETYPE_WEBP => imagecreatefromwebp($path),
            default => imagecreatefromstring(file_get_contents($path)),
        };
    }
}
