<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        // penerima bisa disimpan sebagai user_id ATAU student_id (tergantung skema)
        'user_id',
        'student_id',
        'invoice_number',
        'issue_date',
        'due_date',
        'amount',
        'status',
        'description',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date'   => 'date',
        'amount'     => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const STATUSES = [
        'pending'   => 'Menunggu Pembayaran',
        'paid'      => 'Lunas',
        'defaulted' => 'Gagal Bayar',
    ];

    // ==================== RELATIONS ====================
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Penerima invoice (student/parent) — otomatis memilih FK yang ada: user_id atau student_id.
     * Gunakan di mana-mana sebagai relasi utama penerima.
     */
    public function recipient(): BelongsTo
    {
        $fk = Schema::hasColumn($this->getTable(), 'user_id') ? 'user_id' : 'student_id';
        return $this->belongsTo(User::class, $fk);
    }

    /** Aliases untuk kompatibilitas lama */
    public function user(): BelongsTo     { return $this->recipient(); }
    public function student(): BelongsTo  { return $this->recipient(); }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // ==================== ACCESSORS/HELPERS ====================
    public function getStatusDisplayNameAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isPending(): bool    { return $this->status === 'pending'; }
    public function isPaid(): bool       { return $this->status === 'paid'; }
    public function isDefaulted(): bool  { return $this->status === 'defaulted'; }

    public function isOverdue(): bool
    {
        return $this->isPending() && $this->due_date?->isPast();
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'   => $this->isOverdue() ? 'red' : 'yellow',
            'paid'      => 'green',
            'defaulted' => 'red',
            default     => 'gray',
        };
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->transactions()
            ->where('status', 'completed')
            ->sum('amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, (float) $this->amount - (float) $this->total_paid);
    }

    public function isFullyPaid(): bool
    {
        return $this->remaining_amount <= 0;
    }

    public function markAsPaid(): void      { $this->update(['status' => 'paid']); }
    public function markAsDefaulted(): void { $this->update(['status' => 'defaulted']); }

    public static function generateInvoiceNumber(Tenant $tenant): string
    {
        $prefix   = 'INV';
        $date     = now()->format('Ymd');
        $sequence = self::where('tenant_id', $tenant->id)
            ->whereDate('created_at', now())
            ->count() + 1;

        $slug = property_exists($tenant, 'slug') && !empty($tenant->slug) ? $tenant->slug : $tenant->id;

        return sprintf('%s-%s-%s-%04d', $prefix, $slug, $date, $sequence);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format((float)$this->amount, 0, ',', '.');
    }
    public function getFormattedTotalPaidAttribute(): string
    {
        return 'Rp ' . number_format((float)$this->total_paid, 0, ',', '.');
    }
    public function getFormattedRemainingAmountAttribute(): string
    {
        return 'Rp ' . number_format((float)$this->remaining_amount, 0, ',', '.');
    }

    public function getDaysUntilDueAttribute(): int
    {
        return now()->diffInDays($this->due_date, false);
    }

    public function getDueDateStatusAttribute(): string
    {
        $days = $this->days_until_due;

        return $days < 0   ? 'Terlambat ' . abs($days) . ' hari'
             : ($days === 0 ? 'Jatuh tempo hari ini'
             : ($days <= 3  ? 'Jatuh tempo dalam ' . $days . ' hari'
             : 'Jatuh tempo ' . $this->due_date?->format('d/m/Y')));
    }
}
