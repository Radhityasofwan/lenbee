<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Storage;

class PwaController extends Controller
{
    public function manifest()
    {
        $shared = app('view')->getShared();
        $meta   = $shared['appMeta'] ?? [];

        $manifest = [
            'name'             => $meta['name']        ?? 'LMS Lenbee',
            'short_name'       => $meta['short_name']  ?? 'Lenbee',
            'description'      => $meta['description'] ?? 'Platform Belajar Digital',
            'start_url'        => '/',
            'scope'            => '/',
            'display'          => 'standalone',
            'orientation'      => 'portrait-primary',
            'theme_color'      => $meta['theme_color'] ?? '#D4A870',
            'background_color' => $meta['bg_color']    ?? '#F7F2EC',
            'categories'       => ['education'],
            'lang'             => 'id',
            'icons' => [
                ['src' => url('/icons/icon-192.png'), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
                ['src' => url('/icons/icon-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
            ],
        ];

        $icon192 = AppSetting::get('app_icon_192_path');
        $icon512 = AppSetting::get('app_icon_512_path');
        if ($icon192) $manifest['icons'][0]['src'] = asset('storage/' . $icon192);
        if ($icon512) $manifest['icons'][1]['src'] = asset('storage/' . $icon512);

        return response()->json($manifest, 200, [
            'Content-Type'  => 'application/manifest+json',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function icon(int $size)
    {
        $size = in_array($size, [192, 512]) ? $size : 192;

        $customPath = AppSetting::get("app_icon_{$size}_path");
        if ($customPath && Storage::disk('public')->exists($customPath)) {
            $fullPath = Storage::disk('public')->path($customPath);
            return response()->file($fullPath, [
                'Content-Type'  => 'image/png',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        // Generate icon with GD
        $hex = ltrim(AppSetting::get('app_theme_color', '#D4A870'), '#');
        $r   = hexdec(substr($hex, 0, 2));
        $g   = hexdec(substr($hex, 2, 2));
        $b   = hexdec(substr($hex, 4, 2));

        $img   = imagecreatetruecolor($size, $size);
        $bg    = imagecolorallocate($img, $r, $g, $b);
        $white = imagecolorallocate($img, 255, 255, 255);

        imagefill($img, 0, 0, $bg);

        // Draw rounded rectangle mask
        $corner = (int)($size * 0.22);
        imagefilledarc($img, $corner, $corner, $corner*2, $corner*2, 180, 270, $bg, IMG_ARC_PIE);

        // Draw "L" shape
        $pad = (int)($size * 0.20);
        $th  = max(4, (int)($size * 0.12));
        imagefilledrectangle($img, $pad, $pad, $pad + $th, $size - $pad, $white);
        imagefilledrectangle($img, $pad, $size - $pad - $th, $size - $pad, $size - $pad, $white);

        ob_start();
        imagepng($img);
        $png = ob_get_clean();
        imagedestroy($img);

        return response($png, 200, [
            'Content-Type'  => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function offlinePage()
    {
        return view('pwa.offline');
    }
}
