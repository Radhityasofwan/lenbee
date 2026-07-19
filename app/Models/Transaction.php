<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'user_id',
        'amount',
        'payment_method',
        'transaction_date',
        'reference_number',
        'status',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Available transaction statuses.
     */
    public const STATUSES = [
        'completed' => 'Berhasil',
        'failed' => 'Gagal',
        'pending' => 'Menunggu',
    ];

    /**
     * Available payment methods.
     */
    public const PAYMENT_METHODS = [
        'bank_transfer' => 'Transfer Bank',
        'credit_card' => 'Kartu Kredit',
        'debit_card' => 'Kartu Debit',
        'e_wallet' => 'E-Wallet',
        'cash' => 'Tunai',
        'other' => 'Lainnya',
    ];

    /**
     * Get the invoice that owns the transaction.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Get the user who made the transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the status display name.
     */
    public function getStatusDisplayNameAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Get the payment method display name.
     */
    public function getPaymentMethodDisplayNameAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Check if transaction is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if transaction is failed.
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if transaction is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Get status color for UI display.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'green',
            'failed' => 'red',
            'pending' => 'yellow',
            default => 'gray',
        };
    }

    /**
     * Get status icon for UI display.
     */
    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'check-circle',
            'failed' => 'x-circle',
            'pending' => 'clock',
            default => 'question-mark-circle',
        };
    }

    /**
     * Mark transaction as completed.
     */
    public function markAsCompleted(): void
    {
        $this->update(['status' => 'completed']);

        // Check if invoice is fully paid and update status
        if ($this->invoice->isFullyPaid()) {
            $this->invoice->markAsPaid();
        }
    }

    /**
     * Mark transaction as failed.
     */
    public function markAsFailed(): void
    {
        $this->update(['status' => 'failed']);
    }

    /**
     * Get formatted amount.
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Get transaction reference number.
     */
    public function getReferenceNumberAttribute(): string
    {
        return 'TXN-' . str_pad($this->id, 8, '0', STR_PAD_LEFT);
    }

    /**
     * Generate unique transaction reference.
     */
    public static function generateReference(): string
    {
        return 'TXN-' . now()->format('YmdHis') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
    }
}

