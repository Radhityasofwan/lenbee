<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppIdentityController extends Controller
{
    public function index()
    {
        $settings = AppSetting::all()->pluck('value', 'key')->toArray();
        return view('admin.app-identity.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name'        => ['required', 'string', 'max:100'],
            'app_short_name'  => ['required', 'string', 'max:30'],
            'app_description' => ['nullable', 'string', 'max:255'],
            'app_theme_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'app_bg_color'    => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'app_logo'        => ['nullable', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'app_favicon'     => ['nullable', 'file', 'mimes:ico,png,jpg,jpeg', 'max:512'],
            'app_icon_192'    => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:1024'],
            'app_icon_512'    => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:4096'],
        ]);

        // Text settings
        AppSetting::set('app_name',        $request->app_name);
        AppSetting::set('app_short_name',  $request->app_short_name);
        AppSetting::set('app_description', $request->app_description ?? '');
        AppSetting::set('app_theme_color', strtoupper($request->app_theme_color));
        AppSetting::set('app_bg_color',    strtoupper($request->app_bg_color));

        // File uploads
        $uploads = [
            'app_logo'    => ['key' => 'app_logo_path',     'dir' => 'app-identity/logo'],
            'app_favicon' => ['key' => 'app_favicon_path',  'dir' => 'app-identity/favicon'],
            'app_icon_192'=> ['key' => 'app_icon_192_path', 'dir' => 'app-identity/icons'],
            'app_icon_512'=> ['key' => 'app_icon_512_path', 'dir' => 'app-identity/icons'],
        ];

        foreach ($uploads as $field => $cfg) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                // Delete old
                $oldPath = AppSetting::get($cfg['key']);
                if ($oldPath) Storage::disk('public')->delete($oldPath);

                $path = $request->file($field)->store($cfg['dir'], 'public');
                AppSetting::set($cfg['key'], $path);
            }
        }

        AppSetting::clearAllCache();

        return back()->with('success', 'Identitas aplikasi berhasil disimpan.');
    }

    public function deleteLogo(Request $request, string $type)
    {
        $map = [
            'logo'    => 'app_logo_path',
            'favicon' => 'app_favicon_path',
            'icon192' => 'app_icon_192_path',
            'icon512' => 'app_icon_512_path',
        ];
        if (!isset($map[$type])) abort(404);

        $key  = $map[$type];
        $path = AppSetting::get($key);
        if ($path) Storage::disk('public')->delete($path);
        AppSetting::set($key, null);
        AppSetting::clearAllCache();

        return back()->with('success', 'File dihapus.');
    }
}
