<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Certificate extends Model
{
    use HasFactory;

    /**
     * Mass-assignable columns (versi baru).
     */
    protected $fillable = [
        'student_id','program_id','tenant_id',
        'issued_date','score','grade','status',
        'validation_code','certificate_number','file_path',
        'custom_title','custom_description',
        'score_source','score_assignment_id','score_assignment_ids',
    ];

    /**
     * Casts (versi baru).
     */
    protected $casts = [
        'issued_date' => 'date',
        'score'       => 'decimal:2',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'score_assignment_ids' => 'array',
    ];

    /* ======================
       Relationships
       ====================== */

    /** Student pemilik sertifikat. */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /** Program yang diselesaikan. */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /** Tenant penerbit. */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /* ======================
       Generators & Utilities
       ====================== */

    /** Generator kode validasi unik (format: XXXX-XXXX-XXXX). */
    public static function generateValidationCode(): string
    {
        return strtoupper(Str::random(8) . '-' . Str::random(4) . '-' . Str::random(4));
    }

    /** Nama file PDF yang konsisten & aman. */
    public function generateFileName(): string
    {
        $student = Str::slug(optional($this->student)->name ?? 'student');
        $program = Str::slug(optional($this->program)->title ?? 'program');
        $date    = optional($this->issued_date)->format('Y-m-d') ?? now()->format('Y-m-d');
        return "certificate-{$student}-{$program}-{$date}.pdf";
    }

    /* ======================
       Accessors untuk UI/Logic
       ====================== */

    /** Nomor sertifikat (fallback bila kosong). */
    public function getCertificateNumberAttribute(): string
    {
        $val = $this->attributes['certificate_number'] ?? null;
        if (!empty($val)) {
            return $val;
        }
        // Fallback yang tetap stabil walau tanpa relasi slug
        $tenantPart = $this->tenant_id ?: 'T';
        $idPart     = str_pad((string)($this->id ?? 0), 6, '0', STR_PAD_LEFT);
        return "CERT-{$tenantPart}-{$idPart}";
    }

    /** Skor dalam format 1 desimal (untuk tampilan cepat). */
    public function getFormattedScoreAttribute(): string
    {
        return is_null($this->score) ? '—' : number_format((float)$this->score, 1);
    }

    /** Letter grade (pakai kolom grade jika ada; fallback dari skor). */
    public function getLetterGradeAttribute(): string
    {
        if (!empty($this->grade)) {
            return (string) $this->grade;
        }
        if (is_null($this->score)) {
            return 'N/A';
        }
        $s = (float) $this->score;
        return match (true) {
            $s >= 90 => 'A',
            $s >= 80 => 'B',
            $s >= 70 => 'C',
            $s >= 60 => 'D',
            default  => 'F',
        };
    }

    /** Status (pakai kolom status jika ada; fallback dari skor). */
    public function getStatusAttribute(): string
    {
        $stored = $this->attributes['status'] ?? null;
        if (!is_null($stored) && $stored !== '') {
            return (string) $stored;
        }
        if (is_null($this->score)) {
            return 'Tidak Lengkap';
        }
        return ((float)$this->score >= 60) ? 'Lulus' : 'Tidak Lulus';
    }

    /** Warna status untuk UI. */
    public function getStatusColorAttribute(): string
    {
        $status = $this->status;
        return match ($status) {
            'Lulus'          => 'green',
            'Tidak Lulus'    => 'red',
            'Tidak Lengkap'  => 'gray',
            default          => ((float)($this->score ?? 0) >= 60 ? 'green' : 'red'),
        };
    }

    /** Valid bila punya validation_code & file_path. */
    public function isValid(): bool
    {
        return !empty($this->validation_code) && !empty($this->file_path);
    }

    /** URL validasi. */
    public function getValidationUrlAttribute(): string
    {
        return url('/certificates/validate/' . ($this->validation_code ?? ''));
    }

    /** URL unduhan (public storage). */
    public function getDownloadUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/' . ltrim($this->file_path, '/')) : null;
    }

    /** Data QR sederhana untuk validasi. */
    public function getQrCodeDataAttribute(): string
    {
        return json_encode([
            'certificate_id'  => $this->id,
            'validation_code' => $this->validation_code,
            'student_name'    => optional($this->student)->name,
            'program_title'   => optional($this->program)->title,
            'issued_date'     => optional($this->issued_date)->format('Y-m-d'),
            'score'           => $this->score,
            'validation_url'  => $this->validation_url,
        ]);
    }

    /** Lulus atau tidak (prioritaskan kolom status bila di-set). */
    public function isPassed(): bool
    {
        $status = $this->attributes['status'] ?? null;
        if (!is_null($status) && $status !== '') {
            return mb_strtolower($status) === 'lulus';
        }
        return !is_null($this->score) && (float)$this->score >= 60;
    }

    /* ======================
       Model Events
       ====================== */

    protected static function booted(): void
    {
        static::creating(function (self $c) {
            if (empty($c->getAttributes()['certificate_number'] ?? null)) {
                $tenantPart = $c->tenant_id ?? 'T';
                $c->certificate_number = 'CERT-' . $tenantPart . '-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5));
            }
            if (empty($c->getAttributes()['validation_code'] ?? null)) {
                $c->validation_code = self::generateValidationCode();
            }
            if (empty($c->getAttributes()['issued_date'] ?? null)) {
                $c->issued_date = now();
            }
        });
    }
}
