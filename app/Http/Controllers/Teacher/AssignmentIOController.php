<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Services\AssignmentIOService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentIOController extends Controller
{
    public function __construct(
        private AssignmentIOService $io
    ) {
        // route group teacher sudah punya middleware auth/verified/role/tenant.scope
        // Tidak perlu menambahkannya lagi di sini.
    }

    /**
     * Export: Excel (.xlsx) — format tabular yang bisa di-reimport.
     */
    public function exportExcel(Assignment $assignment): BinaryFileResponse|StreamedResponse
    {
        $this->authorize('update', $assignment);

        return $this->io->exportExcel($assignment);
    }

    /**
     * Export: Word (.docx) — naskah human-readable.
     */
    public function exportWord(Assignment $assignment): BinaryFileResponse|StreamedResponse
    {
        $this->authorize('update', $assignment);

        return $this->io->exportWord($assignment);
    }

    /**
     * Export: PDF naskah soal (tanpa kunci).
     */
    public function exportPdf(Assignment $assignment): BinaryFileResponse|StreamedResponse
    {
        $this->authorize('update', $assignment);

        // opsi tambahan bisa diturunkan: paper=A4, margin=20, show_header=true, dll.
        return $this->io->exportPdfPaper($assignment, [
            'paper'       => 'A4',
            'margin_mm'   => 20,
            'with_header' => true,
            'with_footer' => true,
        ]);
    }

    /**
     * Export: PDF kunci jawaban.
     */
    public function exportPdfKey(Assignment $assignment): BinaryFileResponse|StreamedResponse
    {
        $this->authorize('update', $assignment);

        return $this->io->exportPdfAnswerKey($assignment, [
            'paper'       => 'A4',
            'margin_mm'   => 20,
            'with_header' => true,
            'with_footer' => true,
        ]);
    }

    /**
     * Import: Excel (.xlsx) — append/update soal ke assignment.
     *
     * Dukung parameter:
     * - mode: 'append' (default) | 'update'
     * - file: berkas .xlsx
     */
    public function importExcel(Request $request, Assignment $assignment): RedirectResponse
    {
        $this->authorize('update', $assignment);

        // Validasi ringan di controller; validasi detail baris dikerjakan di service/import class.
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:10240'], // 10MB
            'mode' => ['nullable', 'in:append,update'],
        ]);

        $mode = $validated['mode'] ?? 'append';

        try {
            $result = $this->io->importExcel($validated['file'], $assignment, $mode);

            // $result disarankan berbentuk:
            // [
            //   'created' => int,
            //   'updated' => int,
            //   'skipped' => int,
            //   'errors'  => [ ['row'=>int,'message'=>string], ... ]
            // ]
            $created = $result['created'] ?? 0;
            $updated = $result['updated'] ?? 0;
            $skipped = $result['skipped'] ?? 0;
            $errors  = $result['errors']  ?? [];

            $msg = "Import selesai. Tambah: {$created}, Update: {$updated}, Lewati: {$skipped}.";
            if (!empty($errors)) {
                // Simpan ringkasan error ke session (bisa ditampilkan di builder)
                // Untuk error detail panjang, service bisa menyimpan log ke storage dan mengembalikan path.
                return back()->with('status', $msg)
                             ->with('import_errors', $errors);
            }

            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['import' => 'Gagal mengimpor berkas: ' . $e->getMessage()]);
        }
    }
}
