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
        $canvas = $this->canvas($template?->background_image, $config);
        $width = imagesx($canvas);
        $height = imagesy($canvas);

        $this->drawOverlay($canvas, $config['overlay'] ?? []);

        if ($registration->user_photo) {
            $this->placeImage($canvas, Storage::disk('public')->path($registration->user_photo), $config['photo'] ?? [], $width, $height);
        }

        $this->placeText($canvas, $registration, $config['texts'] ?? [], $config['qr'] ?? []);
        $this->placeImage($canvas, Storage::disk('public')->path($qrPath), $config['qr'] ?? [], $width, $height);

        $relativePath = 'passes/pass-'.$registration->registration_no.'.png';
        Storage::disk('public')->makeDirectory('passes');
        imagepng($canvas, Storage::disk('public')->path($relativePath));
        imagedestroy($canvas);

        return $relativePath;
    }

    public function defaultConfig(): array
    {
        return [
            'canvas' => ['width' => 900, 'height' => 1400],
            'overlay' => ['color' => '#000000', 'alpha' => 45],
            'photo' => ['x' => 325, 'y' => 610, 'width' => 250, 'height' => 250, 'border' => '#ffffff'],
            'qr' => ['x' => 90, 'y' => 960, 'width' => 230, 'height' => 230, 'border' => '#ffffff'],
            'texts' => [
                ['text' => '{event_title}', 'x' => 90, 'y' => 260, 'size' => 56, 'color' => '#ffffff', 'align' => 'center', 'max_width' => 720],
                ['text' => '{event_date}', 'x' => 90, 'y' => 330, 'size' => 28, 'color' => '#ffffff', 'align' => 'center', 'max_width' => 720],
                ['text' => '{name}', 'x' => 380, 'y' => 1010, 'size' => 34, 'color' => '#ffffff'],
                ['text' => '{company_name}', 'x' => 380, 'y' => 1080, 'size' => 30, 'color' => '#ffffff'],
                ['text' => 'ID - {registration_no}', 'x' => 380, 'y' => 1150, 'size' => 28, 'color' => '#ffffff'],
                ['text' => 'SCAN FOR CHECK-IN', 'x' => 90, 'y' => 1235, 'size' => 24, 'color' => '#ffffff'],
                ['text' => '{host_company}', 'x' => 90, 'y' => 1320, 'size' => 26, 'color' => '#ffffff', 'align' => 'center', 'max_width' => 720],
            ],
        ];
    }

    private function canvas(?string $backgroundPath, array $config)
    {
        $canvasWidth = (int) ($config['canvas']['width'] ?? 900);
        $canvasHeight = (int) ($config['canvas']['height'] ?? 1400);
        $canvas = imagecreatetruecolor($canvasWidth, $canvasHeight);
        imagealphablending($canvas, true);
        imagesavealpha($canvas, true);

        if ($backgroundPath && Storage::disk('public')->exists($backgroundPath)) {
            $src = $this->imageFromPath(Storage::disk('public')->path($backgroundPath));
            $this->coverImage($canvas, $src, $canvasWidth, $canvasHeight);
            imagedestroy($src);

            return $canvas;
        }

        for ($y = 0; $y < $canvasHeight; $y++) {
            $ratio = $y / $canvasHeight;
            $color = imagecolorallocate($canvas, (int) (28 + 30 * $ratio), (int) (22 + 20 * $ratio), (int) (34 + 28 * $ratio));
            imageline($canvas, 0, $y, $canvasWidth, $y, $color);
        }

        for ($i = 0; $i < 36; $i++) {
            $color = imagecolorallocatealpha($canvas, random_int(90, 150), random_int(45, 95), random_int(80, 140), 88);
            imagefilledellipse($canvas, random_int(-100, $canvasWidth + 100), random_int(-100, $canvasHeight + 100), random_int(160, 360), random_int(160, 360), $color);
        }

        return $canvas;
    }

    private function drawOverlay($canvas, array $overlay): void
    {
        $alpha = max(0, min(127, (int) ($overlay['alpha'] ?? 45)));
        [$r, $g, $b] = $this->hexToRgb($overlay['color'] ?? '#000000');
        imagefilledrectangle($canvas, 0, 0, imagesx($canvas), imagesy($canvas), imagecolorallocatealpha($canvas, $r, $g, $b, $alpha));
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

        if (!empty($box['border'])) {
            [$r, $g, $b] = $this->hexToRgb($box['border']);
            imagefilledrectangle($canvas, $x - 10, $y - 10, $x + $w + 10, $y + $h + 10, imagecolorallocate($canvas, $r, $g, $b));
        }

        imagecopyresampled($canvas, $src, $x, $y, 0, 0, $w, $h, imagesx($src), imagesy($src));
        imagedestroy($src);
    }

    private function placeText($canvas, EventRegistration $registration, array $texts, array $qrBox = []): void
    {
        foreach ($texts as $line) {
            $text = $this->replaceTokens((string) ($line['text'] ?? ''), $registration);
            if (trim($text) === '') {
                continue;
            }

            [$r, $g, $b] = $this->hexToRgb($line['color'] ?? '#ffffff');
            $color = imagecolorallocate($canvas, $r, $g, $b);
            $shadow = imagecolorallocatealpha($canvas, 0, 0, 0, 45);
            $font = $this->font(!empty($line['bold']));
            $size = (int) ($line['size'] ?? 24);
            $x = (int) ($line['x'] ?? 20);
            $y = (int) ($line['y'] ?? 20);
            $maxWidth = $this->textMaxWidth($line, $qrBox, $x, $y, $size);
            $text = $this->fitText($text, $font, $size, $maxWidth);

            if (($line['align'] ?? '') === 'center') {
                $maxWidth = $maxWidth ?: imagesx($canvas);
                $box = imagettfbbox($size, 0, $font, $text);
                $textWidth = abs($box[2] - $box[0]);
                $x += (int) (($maxWidth - $textWidth) / 2);
            }

            imagettftext($canvas, $size, 0, $x + 3, $y + 3, $shadow, $font, $text);
            imagettftext($canvas, $size, 0, $x, $y, $color, $font, $text);
        }
    }

    private function textMaxWidth(array $line, array $qrBox, int $x, int $y, int $size): ?int
    {
        $maxWidth = isset($line['max_width']) ? (int) $line['max_width'] : null;

        if ($qrBox) {
            $qrX = (int) ($qrBox['x'] ?? 0);
            $qrY = (int) ($qrBox['y'] ?? 0);
            $qrHeight = (int) ($qrBox['height'] ?? 0);
            $lineTop = $y - $size;
            $lineBottom = $y + 6;
            $crossesQrHeight = $lineBottom >= $qrY && $lineTop <= ($qrY + $qrHeight);

            if ($crossesQrHeight && $x < $qrX) {
                $safeWidth = max(40, $qrX - $x - 24);
                $maxWidth = $maxWidth ? min($maxWidth, $safeWidth) : $safeWidth;
            }
        }

        return $maxWidth;
    }

    private function fitText(string $text, string $font, int $size, ?int $maxWidth): string
    {
        if (!$maxWidth || $this->textWidth($text, $font, $size) <= $maxWidth) {
            return $text;
        }

        $suffix = '...';
        while ($text !== '' && $this->textWidth($text.$suffix, $font, $size) > $maxWidth) {
            $text = function_exists('mb_substr') ? mb_substr($text, 0, -1) : substr($text, 0, -1);
        }

        return trim($text).$suffix;
    }

    private function textWidth(string $text, string $font, int $size): int
    {
        $box = imagettfbbox($size, 0, $font, $text);

        return abs($box[2] - $box[0]);
    }

    private function replaceTokens(string $text, EventRegistration $registration): string
    {
        $data = $registration->submitted_data ?? [];
        $tokens = [
            'registration_no' => $registration->registration_no,
            'event_title' => $registration->event->title,
            'event_date' => $registration->event->event_date?->format('d M Y'),
            'venue' => $registration->event->venue,
            'host_company' => $registration->company->name,
            'company_name' => $registration->company->name,
        ];

        foreach (array_merge($tokens, $data) as $key => $value) {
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

    private function coverImage($canvas, $src, int $width, int $height): void
    {
        $srcWidth = imagesx($src);
        $srcHeight = imagesy($src);
        $scale = max($width / $srcWidth, $height / $srcHeight);
        $newWidth = (int) ceil($srcWidth * $scale);
        $newHeight = (int) ceil($srcHeight * $scale);
        $dstX = (int) (($width - $newWidth) / 2);
        $dstY = (int) (($height - $newHeight) / 2);

        imagecopyresampled($canvas, $src, $dstX, $dstY, 0, 0, $newWidth, $newHeight, $srcWidth, $srcHeight);
    }

    private function font(bool $bold = false): string
    {
        $path = $bold ? 'C:\Windows\Fonts\arialbd.ttf' : 'C:\Windows\Fonts\arial.ttf';

        return is_file($path) ? $path : __DIR__.'/../../vendor/endroid/qr-code/assets/open_sans.ttf';
    }

    private function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [
            hexdec(substr($hex, 0, 2) ?: 'ff'),
            hexdec(substr($hex, 2, 2) ?: 'ff'),
            hexdec(substr($hex, 4, 2) ?: 'ff'),
        ];
    }
}
