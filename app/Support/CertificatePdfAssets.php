<?php

namespace App\Support;

use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;

class CertificatePdfAssets
{
    public static function backgroundDataUri(?Certificate $certificate): string
    {
        $settings = $certificate?->tenant?->settings ?? [];
        $path = null;

        $candidates = [
            'certificate_background',
            'certificate_bg',
            'certificate_bg_path',
            'certificate_background_path',
            'certificate.template.background',
            'certificate.template.background_path',
            'branding.certificate_background',
            'branding.certificate_bg',
            'branding.certificate_bg_path',
            'branding.certificate_background_path',
        ];

        foreach ($candidates as $key) {
            $value = data_get($settings, $key);
            if (is_string($value) && trim($value) !== '') {
                $path = trim($value);
                break;
            }
        }

        $data = self::imageDataUriFromPath($path);
        if ($data) {
            return $data;
        }

        foreach (self::fallbackPaths() as $fallback) {
            $data = self::imageDataUriFromPath($fallback);
            if ($data) {
                return $data;
            }
        }

        return self::defaultBackgroundDataUri();
    }

    public static function qrDataUri(?string $payload): ?string
    {
        if (!$payload || !config('lms.features.enable_certificate_qr', true)) {
            return null;
        }

        if (!class_exists(\BaconQrCode\Writer::class)) {
            return null;
        }

        try {
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(140),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
            );
            $writer = new \BaconQrCode\Writer($renderer);
            $svg = $writer->writeString($payload);
            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        } catch (\Throwable) {
            return null;
        }
    }

    private static function imageDataUriFromPath(?string $path): ?string
    {
        if (!is_string($path) || trim($path) === '') {
            return null;
        }

        $path = trim($path);

        if (str_starts_with($path, 'data:')) {
            return $path;
        }

        if (preg_match('/^https?:\\/\\//i', $path)) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        try {
            $disk = Storage::disk('public');
            if ($disk->exists($normalized)) {
                $contents = $disk->get($normalized);
                $mime = $disk->mimeType($normalized) ?: 'image/png';
                return 'data:' . $mime . ';base64,' . base64_encode($contents);
            }
        } catch (\Throwable) {
            // ignore storage errors and continue to filesystem check
        }

        $publicCandidate = public_path($path);
        if (is_file($publicCandidate)) {
            $mime = mime_content_type($publicCandidate) ?: 'image/png';
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($publicCandidate));
        }

        $publicStorageCandidate = public_path('storage/' . $normalized);
        if (is_file($publicStorageCandidate)) {
            $mime = mime_content_type($publicStorageCandidate) ?: 'image/png';
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($publicStorageCandidate));
        }

        return null;
    }

    private static function fallbackPaths(): array
    {
        return [
            'certificates/background.png',
            'certificates/background.jpg',
            'certificates/background.jpeg',
            'certificates/certificate-bg.png',
            'certificates/certificate-bg.jpg',
            'certificates/certificate-bg.jpeg',
            'certificates/template.png',
            'certificates/template.jpg',
            'certificates/template.jpeg',
            'images/certificate-bg.png',
            'images/certificate-bg.jpg',
            'images/certificate-bg.jpeg',
        ];
    }

    private static function defaultBackgroundDataUri(): string
    {
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="3508" height="2480" viewBox="0 0 3508 2480">
  <defs>
    <linearGradient id="g" x1="0" x2="1" y1="0" y2="1">
      <stop offset="0%" stop-color="#e0f2fe"/>
      <stop offset="100%" stop-color="#fef9c3"/>
    </linearGradient>
  </defs>
  <rect width="100%" height="100%" fill="url(#g)"/>
  <rect x="120" y="120" width="3268" height="2240" rx="24" ry="24" fill="none" stroke="#cbd5e1" stroke-width="8"/>
  <rect x="180" y="180" width="3148" height="2120" rx="20" ry="20" fill="none" stroke="#e2e8f0" stroke-width="4"/>
  <circle cx="320" cy="320" r="140" fill="#e2e8f0" opacity="0.45"/>
  <circle cx="3188" cy="2160" r="180" fill="#dbeafe" opacity="0.45"/>
  <path d="M280 460 H3228" stroke="#e2e8f0" stroke-width="4" stroke-dasharray="12 12"/>
  <path d="M280 2020 H3228" stroke="#e2e8f0" stroke-width="4" stroke-dasharray="12 12"/>
</svg>
SVG;

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
