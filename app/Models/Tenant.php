<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'domain',
        'database_name',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings'  => 'array',
        'created_at'=> 'datetime',
        'updated_at'=> 'datetime',
    ];

    /**
     * Tambahan atribut virtual yang bisa dipanggil di view:
     * - logo_url : URL publik siap pakai untuk <img>.
     * - logo_path: nilai mentah yang tersimpan (opsional, berguna untuk debug).
     */
    protected $appends = [
        'logo_url',
        'logo_path',
    ];

    /**
     * Relasi: Tenant memiliki banyak User.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi: Tenant memiliki banyak Program.
     */
    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    /**
     * Relasi: Tenant memiliki banyak Schedule.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Relasi: Tenant memiliki banyak Invoice.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Relasi: Tenant memiliki banyak Certificate.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * Relasi: Tenant memiliki banyak ActivityLog.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /* ============================================================
     |  Accessors untuk logo (tanpa mengubah skema/arsitektur)
     |  - Mengambil nilai logo dari kolom JSON `settings`
     |    dengan berbagai kemungkinan key yang umum dipakai.
     |  - Jika path relatif (storage), dikonversi ke asset() publik.
     |  - Jika absolute URL (http/https), dipakai apa adanya.
     * ============================================================*/

    /**
     * Mendapatkan nilai mentah logo yang tersimpan di settings.
     * Return contoh:
     *   - 'logos/tenant-1.png' (path relatif di storage)
     *   - 'https://cdn.example.com/tenant-1.png' (absolute URL)
     *   - null (jika tidak ada)
     */
    public function getLogoPathAttribute(): ?string
    {
        $settings = $this->settings ?? [];
        if (!is_array($settings)) {
            $settings = json_decode((string) $settings, true) ?: [];
        }

        // Dukungan beberapa kemungkinan penamaan key agar tidak
        // mengganggu implementasi yang sudah ada.
        $candidates = [
            'logo_path',
            'logo_url',
            'logo',
            'branding.logo_path',
            'branding.logo',
            'brand.logo_path',
            'brand.logo',
        ];

        foreach ($candidates as $key) {
            $value = data_get($settings, $key);
            if (!empty($value)) {
                return $value;
            }
        }

        return null;
    }

    /**
     * URL publik siap pakai untuk <img src="...">.
     */
    public function getLogoUrlAttribute(): ?string
    {
        $raw = $this->logo_path;

        if (!$raw) {
            return null;
        }

        // Jika sudah absolute URL atau data URI
        if (preg_match('/^https?:\/\//i', $raw) || str_starts_with($raw, 'data:image/')) {
            return $raw;
        }

        $normalized = ltrim($raw, '/');

        // Jika value sudah diawali 'storage/', normalisasi ke path disk public
        if (preg_match('/^storage\//i', $normalized)) {
            $normalized = preg_replace('/^storage\//i', '', $normalized);
        }

        if (Storage::disk('public')->exists($normalized)) {
            if (Route::has('media.public')) {
                return route('media.public', ['path' => $normalized]);
            }
            return Storage::disk('public')->url($normalized);
        }

        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        return null;
    }
}
