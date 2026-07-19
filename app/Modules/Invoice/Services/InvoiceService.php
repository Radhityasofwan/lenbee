<?php

namespace App\Modules\Invoice\Services;

use App\Models\Invoice;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    /**
     * Get paginated invoices based on user role and filters.
     */
    public function getPaginatedInvoices(Request $request): LengthAwarePaginator
    {
        $recipientCol = \App\Support\SchemaCache::hasColumn('invoices', 'student_id')
            ? 'student_id'
            : (\App\Support\SchemaCache::hasColumn('invoices', 'user_id') ? 'user_id' : null);

        $query = Invoice::with(['user', 'tenant', 'transactions'])
            ->when(!Auth::user()->isSystemAdmin(), function ($query) {
                if (Auth::user()->isOwner()) {
                    $query->where('tenant_id', Auth::user()->tenant_id);
                } else {
                    if (\App\Support\SchemaCache::hasColumn('invoices', 'student_id')) {
                        $query->where('student_id', Auth::user()->id);
                    } elseif (\App\Support\SchemaCache::hasColumn('invoices', 'user_id')) {
                        $query->where('user_id', Auth::user()->id);
                    }
                }
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                $query->whereDate('issue_date', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                $query->whereDate('issue_date', '<=', $dateTo);
            });

        return $query->latest('issue_date')->paginate(15);
    }

    /**
     * Get invoice with detailed information.
     */
    public function getInvoiceWithDetails(Invoice $invoice): Invoice
    {
        return $invoice->load([
            'user',
            'tenant',
            'transactions' => function ($query) {
                $query->latest();
            }
        ]);
    }

    /**
     * Create a new invoice.
     */
    public function createInvoice(array $data): Invoice
    {
        $data['tenant_id'] = Auth::user()->tenant_id;
        $data['invoice_number'] = Invoice::generateInvoiceNumber(Auth::user()->tenant);

        // Pastikan recipient tersimpan di kolom yang ada
        if (\App\Support\SchemaCache::hasColumn('invoices', 'student_id') && isset($data['user_id']) && !isset($data['student_id'])) {
            $data['student_id'] = $data['user_id'];
            unset($data['user_id']);
        }

        $invoice = Invoice::create($data);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'invoice_created',
            Auth::user(),
            Auth::user()->tenant,
            [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'user_id' => $invoice->recipient?->id,
                'user_name' => $invoice->recipient?->name,
                'amount' => $invoice->amount,
            ]
        );

        return $invoice;
    }

    /**
     * Update an existing invoice.
     */
    public function updateInvoice(Invoice $invoice, array $data): Invoice
    {
        $invoice->update($data);

        return $invoice->fresh();
    }

    /**
     * Delete an invoice.
     */
    public function deleteInvoice(Invoice $invoice): bool
    {
        return $invoice->delete();
    }

    /**
     * Get available users for invoice creation.
     */
    public function getAvailableUsers(): Collection
    {
        return User::where('tenant_id', Auth::user()->tenant_id)
            ->whereIn('role', ['student', 'parent'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Process payment for an invoice.
     */
    public function processPayment(Invoice $invoice, array $data): Transaction
    {
        $transaction = Transaction::create([
            'invoice_id' => $invoice->id,
            'user_id' => Auth::id(),
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'transaction_date' => now(),
            'status' => 'completed', // In real app, this would be 'pending' until payment gateway confirms
        ]);

        // Mark transaction as completed (in real app, this would be done by payment gateway callback)
        $transaction->markAsCompleted();

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'payment_made',
            Auth::user(),
            Auth::user()->tenant,
            [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'transaction_id' => $transaction->id,
                'amount' => $transaction->amount,
                'payment_method' => $transaction->payment_method,
            ]
        );

        return $transaction;
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(Invoice $invoice): void
    {
        $invoice->markAsPaid();

        // Create a manual transaction record
        Transaction::create([
            'invoice_id' => $invoice->id,
            'user_id' => $invoice->recipient?->id,
            'amount' => $invoice->remaining_amount,
            'payment_method' => 'other',
            'transaction_date' => now(),
            'status' => 'completed',
        ]);
    }

    /**
     * Send payment reminder.
     */
    public function sendReminder(Invoice $invoice): void
    {
        // In a real application, this would send an email or SMS
        // For now, we'll just log the activity
        \App\Models\ActivityLog::logActivity(
            'invoice_reminder_sent',
            Auth::user(),
            Auth::user()->tenant,
            [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'user_id' => $invoice->recipient?->id,
                'user_name' => $invoice->recipient?->name,
            ]
        );
    }

    /**
     * Download invoice as PDF.
     */
    public function downloadInvoice(Invoice $invoice): Response
    {
        $invoice = $this->getInvoiceWithDetails($invoice);

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

        return $pdf->download("invoice_{$invoice->invoice_number}.pdf");
    }

    /**
     * Void an invoice.
     */
    public function voidInvoice(Invoice $invoice): void
    {
        $invoice->update(['status' => 'void', 'paid_at' => null]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'invoice_voided',
            Auth::user(),
            Auth::user()->tenant,
            [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'user_id' => $invoice->recipient?->id,
                'user_name' => $invoice->recipient?->name,
            ]
        );
    }

    /**
     * Get invoice statistics.
     */
    public function getInvoiceStatistics(): array
    {
        $tenantId = Auth::user()->tenant_id;

        $totalInvoices = Invoice::where('tenant_id', $tenantId)->count();
        $pendingInvoices = Invoice::where('tenant_id', $tenantId)->where('status', 'pending')->count();
        $paidInvoices = Invoice::where('tenant_id', $tenantId)->where('status', 'paid')->count();
        $overdueInvoices = Invoice::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->where('due_date', '<', now())
            ->count();

        $totalAmount = Invoice::where('tenant_id', $tenantId)->sum('amount');
        $paidAmount = Invoice::where('tenant_id', $tenantId)->where('status', 'paid')->sum('amount');
        $pendingAmount = Invoice::where('tenant_id', $tenantId)->where('status', 'pending')->sum('amount');

        return [
            'total_invoices' => $totalInvoices,
            'pending_invoices' => $pendingInvoices,
            'paid_invoices' => $paidInvoices,
            'overdue_invoices' => $overdueInvoices,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'pending_amount' => $pendingAmount,
            'collection_rate' => $totalAmount > 0 ? round(($paidAmount / $totalAmount) * 100, 2) : 0,
        ];
    }

    /**
     * Export invoice data.
     */
    public function exportInvoiceData(Request $request)
    {
        $invoices = $this->getPaginatedInvoices($request)->items();

        $csvData = [];
        $csvData[] = [
            'Nomor Invoice', 'Nama Pengguna', 'Tanggal Terbit', 'Jatuh Tempo', 
            'Jumlah', 'Status', 'Deskripsi'
        ];

        foreach ($invoices as $invoice) {
            $csvData[] = [
                $invoice->invoice_number,
                $invoice->user?->name ?? '-',
                $invoice->issue_date->format('d/m/Y'),
                $invoice->due_date->format('d/m/Y'),
                $invoice->amount,
                $invoice->status_display_name,
                $invoice->description,
            ];
        }

        $filename = 'invoices_' . now()->format('Y-m-d') . '.csv';

        $handle = fopen('php://temp', 'w+');
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Create bulk invoices.
     */
    public function createBulkInvoices(array $data): int
    {
        $count = 0;
        $tenantId = Auth::user()->tenant_id;

        foreach ($data['user_ids'] as $userId) {
            $invoiceData = [
                'tenant_id' => $tenantId,
                \App\Support\SchemaCache::hasColumn('invoices', 'student_id') ? 'student_id' : 'user_id' => $userId,
                'invoice_number' => Invoice::generateInvoiceNumber(Auth::user()->tenant),
                'issue_date' => now(),
                'due_date' => $data['due_date'],
                'amount' => $data['amount'],
                'status' => 'pending',
                'description' => $data['description'],
            ];

            Invoice::create($invoiceData);
            $count++;
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'bulk_invoices_created',
            Auth::user(),
            Auth::user()->tenant,
            [
                'count' => $count,
                'amount' => $data['amount'],
                'description' => $data['description'],
            ]
        );

        return $count;
    }

    /**
     * Get overdue invoices.
     */
    public function getOverdueInvoices(): Collection
    {
        return Invoice::where('tenant_id', Auth::user()->tenant_id)
            ->where('status', 'pending')
            ->where('due_date', '<', now())
            ->with(['user'])
            ->get();
    }

    /**
     * Get upcoming due invoices.
     */
    public function getUpcomingDueInvoices(int $days = 7): Collection
    {
        return Invoice::where('tenant_id', Auth::user()->tenant_id)
            ->where('status', 'pending')
            ->where('due_date', '>', now())
            ->where('due_date', '<=', now()->addDays($days))
            ->with(['user'])
            ->get();
    }

    /**
     * Get recent transactions.
     */
    public function getRecentTransactions(int $limit = 10): Collection
    {
        return Transaction::whereHas('invoice', function ($query) {
            $query->where('tenant_id', Auth::user()->tenant_id);
        })
        ->with(['invoice.user'])
        ->latest()
        ->limit($limit)
        ->get();
    }
}

