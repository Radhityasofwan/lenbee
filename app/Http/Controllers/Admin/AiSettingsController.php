<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class AiSettingsController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    /**
     * Ambil tenant untuk menyimpan setting AI.
     */
    protected function resolveTenant(): ?Tenant
    {
        $user   = request()->user();
        $tenant = $user->tenant;

        if ($tenant && $tenant->exists) {
            return $tenant;
        }

        return Tenant::first();
    }

    /**
     * Tampilkan form konfigurasi AI.
     */
    public function index()
    {
        $tenant = $this->resolveTenant();

        if (! $tenant) {
            return view('admin.ai-settings.index', [
                'tenant'          => null,
                'apiKeys'         => [],
                'hasKey'          => false,
                'defaultModel'    => config('gemini.default_model', 'teaching_assist'),
                'enabledFeatures' => [],
                'modelOptions'    => [],
                'fallbackChain'   => [],
                'noTenant'        => true,
            ]);
        }

        $settings = $tenant->settings ?? [];

        // Decrypt all API keys
        $apiKeys = [];
        $rawKeys = $settings['gemini_api_keys'] ?? [];

        // Migrasi format lama → baru
        if (empty($rawKeys) && ! empty($settings['gemini_api_key'] ?? null)) {
            $rawKeys = [['key' => $settings['gemini_api_key'], 'label' => 'Default']];
        }

        foreach ($rawKeys as $i => $entry) {
            $decrypted = '';
            try {
                $decrypted = Crypt::decryptString($entry['key']);
            } catch (\Throwable) {
                $decrypted = '';
            }
            $apiKeys[] = [
                'id'        => $i,
                'label'     => $entry['label'] ?? ('Key #' . ($i + 1)),
                'key'       => $decrypted,
                'masked'    => $decrypted ? '••••••••' . substr($decrypted, -4) : '',
            ];
        }

        $hasKey          = ! empty($apiKeys);
        $defaultModel    = $settings['gemini_default_model'] ?? config('gemini.default_model', 'teaching_assist');
        $enabledFeatures = $settings['ai_features_enabled'] ?? [];
        $fallbackChain   = config('gemini.fallback_chain', []);

        $modelOptions = [];
        foreach (config('gemini.models', []) as $key => $cfg) {
            $modelOptions[$key] = $cfg['desc'] . ' (' . $cfg['model'] . ')';
        }

        return view('admin.ai-settings.index', compact(
            'tenant', 'apiKeys', 'hasKey', 'defaultModel', 'enabledFeatures', 'modelOptions', 'fallbackChain'
        ));
    }

    /**
     * Simpan/update konfigurasi AI.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'gemini_api_keys'                 => ['nullable', 'array'],
            'gemini_api_keys.*.key'           => ['nullable', 'string', 'max:500'],
            'gemini_api_keys.*.label'         => ['nullable', 'string', 'max:100'],
            'gemini_default_model'            => ['required', 'string'],
            'ai_features_enabled'             => ['nullable', 'array'],
            'ai_features_enabled.*'           => ['string'],
            'ai_feature_limits'               => ['nullable', 'array'],
            'ai_feature_limits.*.teacher_daily'=> ['nullable', 'integer', 'min:1', 'max:9999'],
            'ai_feature_limits.*.student_daily'=> ['nullable', 'integer', 'min:1', 'max:9999'],
            'ai_feature_limits.*.per_minute'   => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $tenant = $this->resolveTenant();

        if (! $tenant) {
            return redirect()->route('admin.ai-settings.index')
                ->with('error', 'Tidak ada tenant tersedia. Buat tenant terlebih dahulu.');
        }

        $settings = $tenant->settings ?? [];

        // Enkripsi & simpan semua API key
        $encryptedKeys = [];
        $rawKeys = $validated['gemini_api_keys'] ?? [];

        foreach ($rawKeys as $entry) {
            $keyValue = trim($entry['key'] ?? '');
            if ($keyValue === '') {
                continue; // skip empty
            }
            $encryptedKeys[] = [
                'key'   => Crypt::encryptString($keyValue),
                'label' => trim($entry['label'] ?? '') ?: ('Key #' . (count($encryptedKeys) + 1)),
            ];
        }

        $settings['gemini_api_keys']      = $encryptedKeys;
        // Hapus key format lama
        unset($settings['gemini_api_key']);

        $settings['gemini_default_model'] = $validated['gemini_default_model'];
        $settings['ai_features_enabled']  = $validated['ai_features_enabled'] ?? [];
        $settings['ai_feature_limits']    = $validated['ai_feature_limits'] ?? [];

        $tenant->settings = $settings;
        $tenant->save();

        $count = count($encryptedKeys);
        return redirect()->route('admin.ai-settings.index')
            ->with('success', "Konfigurasi AI berhasil disimpan ({$count} API key). Disimpan di tenant \"" . e($tenant->name) . '".');
    }

    /**
     * Test koneksi ke Gemini API.
     */
    public function testConnection(Request $request)
    {
        $providedKey = trim($request->input('gemini_api_key', ''));

        if (! empty($providedKey)) {
            $result = $this->gemini->testConnection($providedKey);
        } else {
            $result = ['success' => false, 'error' => 'Masukkan API key untuk di-test.'];
        }

        return response()->json($result);
    }
}
