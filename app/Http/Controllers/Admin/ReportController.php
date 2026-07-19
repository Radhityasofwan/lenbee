<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $data = [
            'total_users' => User::count(),
            'verified_users' => User::whereNotNull('email_verified_at')->count(),
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('is_active', true)->count(),
            'total_transactions' => Transaction::where('status', 'completed')->sum('amount'),
        ];

        return view('admin.reports.index', compact('data'));
    }

    /**
     * Menangani ekspor data laporan secara dinamis berdasarkan tipe.
     *
     * @param Request $request
     * @return StreamedResponse
     */
    public function export(Request $request): StreamedResponse
    {
        $type = $request->query('type', 'tenants');

        // Mengarahkan ke metode ekspor yang sesuai berdasarkan tipe
        return match ($type) {
            'users' => $this->exportUsers(),
            'transactions' => $this->exportTransactions(),
            default => $this->exportTenants(),
        };
    }

    /**
     * Mengekspor data tenant dengan efisien menggunakan chunking.
     */
    private function exportTenants(): StreamedResponse
    {
        $fileName = 'laporan-tenants-' . now()->format('Y-m-d') . '.csv';

        $headers = $this->getCsvHeaders($fileName);
        $columns = ['ID', 'Nama Tenant', 'Domain', 'Status Aktif', 'Tanggal Dibuat'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');

            Tenant::chunkById(200, function ($tenants) use ($file) {
                foreach ($tenants as $tenant) {
                    fputcsv($file, [
                        $tenant->id,
                        $tenant->name,
                        $tenant->domain,
                        $tenant->is_active ? 'Aktif' : 'Tidak Aktif',
                        $tenant->created_at->format('d M Y'),
                    ], ';');
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Mengekspor data user dengan efisien menggunakan chunking.
     */
    private function exportUsers(): StreamedResponse
    {
        $fileName = 'laporan-users-' . now()->format('Y-m-d') . '.csv';

        $headers = $this->getCsvHeaders($fileName);
        $columns = ['ID', 'Nama', 'Email', 'Peran', 'Tenant', 'Status Aktif', 'Tanggal Bergabung'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');

            User::with('tenant')->chunkById(200, function ($users) use ($file) {
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->role->value,
                        $user->tenant->name ?? 'N/A',
                        $user->is_active ? 'Aktif' : 'Tidak Aktif',
                        $user->created_at->format('d M Y'),
                    ], ';');
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Mengekspor data transaksi dengan efisien menggunakan chunking.
     */
    private function exportTransactions(): StreamedResponse
    {
        $fileName = 'laporan-pendapatan-' . now()->format('Y-m-d') . '.csv';

        $headers = $this->getCsvHeaders($fileName);
        $columns = ['ID Transaksi', 'Nama User', 'Tenant', 'Jumlah', 'Status', 'Tanggal Transaksi'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');

            Transaction::with(['user.tenant'])
                ->where('status', 'completed')
                ->chunkById(200, function ($transactions) use ($file) {
                    foreach ($transactions as $transaction) {
                        fputcsv($file, [
                            $transaction->id,
                            $transaction->user->name ?? 'N/A',
                            $transaction->user->tenant->name ?? 'N/A',
                            $transaction->amount,
                            $transaction->status,
                            $transaction->created_at->format('d M Y H:i'),
                        ], ';');
                    }
                });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Helper untuk menghasilkan header HTTP standar untuk unduhan CSV.
     */
    private function getCsvHeaders(string $fileName): array
    {
        return [
            "Content-type"        => "text/csv; charset=utf-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
    }
}
