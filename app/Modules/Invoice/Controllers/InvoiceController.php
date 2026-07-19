<?php

namespace App\Modules\Invoice\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Transaction;
use App\Modules\Invoice\Requests\StoreInvoiceRequest;
use App\Modules\Invoice\Requests\UpdateInvoiceRequest;
use App\Modules\Invoice\Requests\PayInvoiceRequest;
use App\Modules\Invoice\Services\InvoiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceService $invoiceService
    ) {
        $this->middleware(['auth', 'verified', 'tenant']);
    }

    /**
     * Display a listing of invoices.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Invoice::class);

        $invoices = $this->invoiceService->getPaginatedInvoices($request);

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create(): View
    {
        $this->authorize('create', Invoice::class);

        $users = $this->invoiceService->getAvailableUsers();

        return view('invoices.create', compact('users'));
    }

    /**
     * Store a newly created invoice.
     */
    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $this->authorize('create', Invoice::class);

        $invoice = $this->invoiceService->createInvoice($request->validated());

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice berhasil dibuat.');
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice): View
    {
        $this->authorize('view', $invoice);

        $invoice = $this->invoiceService->getInvoiceWithDetails($invoice);

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the invoice.
     */
    public function edit(Invoice $invoice): View
    {
        $this->authorize('update', $invoice);

        $users = $this->invoiceService->getAvailableUsers();

        return view('invoices.edit', compact('invoice', 'users'));
    }

    /**
     * Update the specified invoice.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->authorize('update', $invoice);

        $this->invoiceService->updateInvoice($invoice, $request->validated());

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice berhasil diperbarui.');
    }

    /**
     * Remove the specified invoice.
     */
    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->authorize('delete', $invoice);

        $this->invoiceService->deleteInvoice($invoice);

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice berhasil dihapus.');
    }

    /**
     * Show payment form.
     */
    public function pay(Invoice $invoice): View
    {
        $this->authorize('pay', $invoice);

        $paymentMethods = Transaction::PAYMENT_METHODS;

        return view('invoices.pay', compact('invoice', 'paymentMethods'));
    }

    /**
     * Process payment.
     */
    public function processPayment(PayInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->authorize('pay', $invoice);

        $transaction = $this->invoiceService->processPayment($invoice, $request->validated());

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Pembayaran berhasil diproses.');
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(Invoice $invoice): RedirectResponse
    {
        $this->authorize('markAsPaid', $invoice);

        $this->invoiceService->markAsPaid($invoice);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice berhasil ditandai sebagai lunas.');
    }

    /**
     * Send reminder.
     */
    public function sendReminder(Invoice $invoice): RedirectResponse
    {
        $this->authorize('sendReminder', $invoice);

        $this->invoiceService->sendReminder($invoice);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Pengingat berhasil dikirim.');
    }

    /**
     * Download invoice PDF.
     */
    public function download(Invoice $invoice)
    {
        $this->authorize('download', $invoice);

        return $this->invoiceService->downloadInvoice($invoice);
    }

    /**
     * Void invoice.
     */
    public function void(Invoice $invoice): RedirectResponse
    {
        $this->authorize('void', $invoice);

        $this->invoiceService->voidInvoice($invoice);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice berhasil dibatalkan.');
    }

    /**
     * Display invoice statistics.
     */
    public function statistics(): View
    {
        $this->authorize('viewStatistics', Invoice::class);

        $statistics = $this->invoiceService->getInvoiceStatistics();

        return view('invoices.statistics', compact('statistics'));
    }

    /**
     * Export invoice data.
     */
    public function export(Request $request)
    {
        $this->authorize('export', Invoice::class);

        return $this->invoiceService->exportInvoiceData($request);
    }

    /**
     * Show bulk invoice creation form.
     */
    public function bulkCreate(): View
    {
        $this->authorize('createBulk', Invoice::class);

        $users = $this->invoiceService->getAvailableUsers();

        return view('invoices.bulk-create', compact('users'));
    }

    /**
     * Process bulk invoice creation.
     */
    public function processBulkCreate(Request $request): RedirectResponse
    {
        $this->authorize('createBulk', Invoice::class);

        $request->validate([
            'user_ids' => ['required', 'array'],
            'user_ids.*' => ['exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'due_date' => ['required', 'date', 'after:today'],
        ]);

        $count = $this->invoiceService->createBulkInvoices($request->validated());

        return redirect()
            ->route('invoices.index')
            ->with('success', "Berhasil membuat {$count} invoice.");
    }
}

