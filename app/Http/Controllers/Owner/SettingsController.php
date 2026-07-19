<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        // Relasi tenant via user yang login
        $tenant = request()->user()->tenant;

        return view('owner.settings.index', compact('tenant'));
    }

    public function update(Request $request)
    {
        $tenant = $request->user()->tenant;

        // Validasi input
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'domain'      => ['nullable', 'string', 'max:255'],
            'is_active'   => ['required', 'boolean'],

            // settings bisa datang sebagai array (settings[theme_color]) dari form
            'settings'    => ['nullable'], // akan dinormalisasi di bawah
            'theme_color' => ['nullable', 'string', 'max:20'],

            // Logo opsional
            'logo'        => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        // Update field utama
        $tenant->name      = $validated['name'];
        $tenant->domain    = $validated['domain'] ?? $tenant->domain; // ikut simpan domain dari form
        $tenant->is_active = (bool) $validated['is_active'];

        /**
         * Normalisasi settings:
         * - $tenant->settings (dari DB) bisa array/string JSON
         * - $request('settings') bisa array/null/string
         */
        $currentSettings = $tenant->settings;
        if (is_string($currentSettings)) {
            $decoded = json_decode($currentSettings, true);
            $currentSettings = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($currentSettings)) {
            $currentSettings = [];
        }

        $incomingSettings = $request->input('settings', []);
        if (is_string($incomingSettings) || !is_array($incomingSettings)) {
            // Abaikan bila bukan array (mencegah overwrite tak sengaja)
            $incomingSettings = [];
        }

        // Ambil theme_color dari dua kemungkinan sumber
        $themeColor = $incomingSettings['theme_color'] ?? $request->input('theme_color');
        if (!empty($themeColor)) {
            $currentSettings['theme_color'] = $themeColor;
        }

        // Upload Logo (opsional)
        if ($request->hasFile('logo')) {
            // Hapus file lama jika ada
            if (!empty($currentSettings['logo_path'])) {
                Storage::disk('public')->delete($currentSettings['logo_path']);
            }

            // Simpan ke storage public/tenant_logos
            $path = $request->file('logo')->store('tenant_logos', 'public');

            // Simpan path relatif ke settings['logo_path]
            $currentSettings['logo_path'] = $path;
        }

        // Simpan settings kembali (Model Tenant sudah cast 'settings' => 'array')
        $tenant->settings = $currentSettings;
        $tenant->save();

        // Catatan: view navigasi mengambil logo via accessor $tenant->logo_url
        // (getLogoUrlAttribute) sehingga sidebar/header semua role otomatis ikut.

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
