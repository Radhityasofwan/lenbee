<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::latest()->paginate(10);
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('admin.tenants.create');
    }

    public function store(Request $request)
    {
        // Validasi ketat agar tidak gagal di level SQL
        $validated = $request->validate([
            'name'          => ['required','string','max:100'],
            // domain: tanpa http/https, hanya karakter hostname valid, tidak boleh spasi/garis miring
            'domain'        => [
                'required','string','max:255',
                'regex:/^(?!https?:\/\/)(?!\/)([a-zA-Z0-9-]+\.)+[a-zA-Z0-9-]+$/',
                'unique:tenants,domain',
            ],
            // database_name: huruf/angka/underscore saja (hindari spasi & simbol aneh)
            'database_name' => ['required','string','max:100','regex:/^[A-Za-z0-9_]+$/','unique:tenants,database_name'],
            'is_active'     => ['nullable','boolean'],
        ], [
            'domain.regex'        => 'Domain harus berupa hostname (tanpa http/https) dan tanpa spasi.',
            'database_name.regex' => 'Nama database hanya boleh huruf, angka, atau underscore (_).',
        ]);

        // Normalisasi domain: lowercase + trim
        $domain = strtolower(trim($validated['domain']));
        // Buang trailing slash jika ada (antisipasi input "abc.test/")
        $domain = rtrim($domain, '/');

        // Default settings (aman)
        $settings = [
            'theme'    => 'default',
            'timezone' => 'Asia/Jakarta',
            'language' => 'id',
            'features' => [
                'certificates' => true,
                'invoicing'    => true,
                'schedules'    => true,
                'assignments'  => true,
            ],
        ];

        try {
            DB::transaction(function () use ($validated, $domain, $settings, $request) {
                Tenant::create([
                    'name'          => $validated['name'],
                    'domain'        => $domain,
                    'database_name' => strtolower($validated['database_name']),
                    'is_active'     => (bool)($validated['is_active'] ?? 0),
                    'settings'      => $settings, // kolom json → array akan otomatis diserialisasi
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Tenant store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withErrors(['store' => 'Gagal menyimpan tenant. '.$e->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant berhasil ditambahkan.');
    }

    public function edit(Tenant $tenant)
    {
        return view('admin.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name'          => ['required','string','max:100'],
            'domain'        => [
                'required','string','max:255',
                'regex:/^(?!https?:\/\/)(?!\/)([a-zA-Z0-9-]+\.)+[a-zA-Z0-9-]+$/',
                Rule::unique('tenants','domain')->ignore($tenant->id),
            ],
            'database_name' => [
                'required','string','max:100',
                'regex:/^[A-Za-z0-9_]+$/',
                Rule::unique('tenants','database_name')->ignore($tenant->id),
            ],
            'is_active'     => ['nullable','boolean'],
        ], [
            'domain.regex'        => 'Domain harus berupa hostname (tanpa http/https) dan tanpa spasi.',
            'database_name.regex' => 'Nama database hanya boleh huruf, angka, atau underscore (_).',
        ]);

        $domain = strtolower(trim($validated['domain']));
        $domain = rtrim($domain, '/');

        try {
            DB::transaction(function () use ($tenant, $validated, $domain) {
                $tenant->update([
                    'name'          => $validated['name'],
                    'domain'        => $domain,
                    'database_name' => strtolower($validated['database_name']),
                    'is_active'     => (bool)($validated['is_active'] ?? 0),
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Tenant update failed', [
                'tenant_id' => $tenant->id,
                'error'     => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['update' => 'Gagal memperbarui tenant. '.$e->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant berhasil diperbarui.');
    }

    public function toggleStatus(Tenant $tenant)
    {
        try {
            $tenant->is_active = ! (bool) $tenant->is_active;
            $tenant->save();
        } catch (\Throwable $e) {
            Log::error('Tenant toggleStatus failed', [
                'tenant_id' => $tenant->id,
                'error'     => $e->getMessage(),
            ]);

            return back()->withErrors(['status' => 'Gagal mengubah status tenant. '.$e->getMessage()]);
        }

        return back()->with('success', 'Status tenant diperbarui.');
    }
}
