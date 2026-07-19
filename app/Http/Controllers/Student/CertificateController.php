<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Certificate, Program};
use App\Support\CertificatePdfAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Dompdf\Dompdf;
use Dompdf\Options;

class CertificateController extends Controller
{
    /**
     * GET /student/certificates
     * Sertifikat milik siswa. Filter: search, program_id.
     */
    public function index(Request $request)
    {
        $student = $request->user();
        $search  = trim((string) $request->query('search', ''));
        $pid     = (int) $request->query('program_id', 0);

        $dateCol = $this->col('certificates', ['issue_date','issued_date','recorded_at','created_at'], 'created_at');

        $q = Certificate::query()
            ->where('student_id', $student->id)
            ->when($this->has('certificates', 'tenant_id'), fn ($qr) => $qr->where('tenant_id', $student->tenant_id))
            ->when($pid > 0, fn ($qr) => $qr->where('program_id', $pid))
            ->when($search !== '', function ($qr) use ($search) {
                $qr->where(function ($w) use ($search) {
                    if ($this->has('certificates', 'certificate_number')) $w->orWhere('certificate_number', 'like', "%{$search}%");
                    if ($this->has('certificates', 'validation_code'))   $w->orWhere('validation_code', 'like', "%{$search}%");
                    $w->orWhereHas('program', fn ($pq) => $pq->where('title', 'like', "%{$search}%"));
                });
            })
            ->with('program:id,title')
            ->orderBy($dateCol, 'desc')
            ->paginate(12)
            ->withQueryString();

        $programOptions = Program::query()
            ->whereIn('id', (clone $q)->pluck('program_id')->filter()->unique())
            ->orderBy('title')
            ->pluck('title','id');

        return view('student.certificates.index', compact('q', 'programOptions', 'search'))
            ->with(['certificates' => $q]);
    }

    /** Download/generate PDF (tanpa perubahan besar). */
    public function download(Certificate $certificate)
    {
        $student = request()->user();

        if ($this->has('certificates', 'tenant_id') && $certificate->tenant_id !== $student->tenant_id) abort(404);
        if ($certificate->student_id !== $student->id) abort(404);

        $certificate->loadMissing(['student','program:id,title,user_id','tenant']);

        $pathCol = $this->col('certificates', ['certificate_path','file_path'], 'file_path');
        $path    = $certificate->{$pathCol};

        if (!$path || !Storage::disk('public')->exists($path)) {
            $verificationUrl = URL::route('certificate.verify', ['validation_code' => $certificate->validation_code], true);
            $backgroundImageDataUri = CertificatePdfAssets::backgroundDataUri($certificate);
            $qrDataUri = CertificatePdfAssets::qrDataUri($verificationUrl);
            $html = view()->exists('certificates.pdf')
                ? view('certificates.pdf', [
                    'certificate' => $certificate,
                    'verificationUrl' => $verificationUrl,
                    'backgroundImageDataUri' => $backgroundImageDataUri,
                    'qrDataUri' => $qrDataUri,
                ])->render()
                : $this->fallbackHtml($certificate, $verificationUrl);

            $opt = new Options(); $opt->set('isRemoteEnabled', true);
            $pdf = new Dompdf($opt); $pdf->loadHtml($html); $pdf->setPaper('A4','landscape'); $pdf->render();

            $relativePath = 'certificates/'.$certificate->id.'-'.Str::slug($certificate->student->name).'.pdf';
            Storage::disk('public')->put($relativePath, $pdf->output());
            $certificate->update([$pathCol => $relativePath]);
            $path = $relativePath;
        }

        return Storage::disk('public')->download($path, 'Sertifikat-'.Str::slug($certificate->student->name).'.pdf');
    }

    /* =========================== Helpers =========================== */

    private function has(string $table, string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $column); } catch (\Throwable) { return false; }
    }

    private function col(string $table, array $candidates, string $default): string
    {
        foreach ($candidates as $c) { if ($this->has($table, $c)) return $c; }
        return $default;
    }

    private function fallbackHtml($c, string $url): string
    {
        $student = e(optional($c->student)->name ?? 'Siswa');
        $program = e(optional($c->program)->title ?? 'Program');
        $tenant  = e(optional($c->tenant)->name ?? config('app.name','LMS'));
        $dateCol = $this->col('certificates', ['issue_date','issued_date','recorded_at','created_at'], 'created_at');
        $date    = optional($c->{$dateCol})->format('d M Y') ?? '—';
        $scoreCol= $this->col('certificates', ['final_score','score'], null);
        $score   = $scoreCol ? number_format((float) ($c->{$scoreCol} ?? 0), 2) : '—';
        $code    = e($c->validation_code ?? '—');

        return <<<HTML
<!doctype html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;color:#111}.box{border:2px solid #111;padding:24px}
h1{text-align:center;margin:0 0 8px}h2{text-align:center;margin:8px 0 12px}
.muted{color:#666;font-size:12px;text-align:center}table{width:100%;border-collapse:collapse;margin-top:18px;font-size:14px}
td{padding:4px 0;vertical-align:top}.center{text-align:center}
</style></head><body>
<div class="box">
<h1>SERTIFIKAT</h1>
<p class="muted">{$tenant}</p>
<p>Penerima:</p>
<h2>{$student}</h2>
<p class="center">atas penyelesaian program <strong>{$program}</strong>.</p>
<table>
<tr><td>Kode Validasi</td><td>: {$code}</td></tr>
<tr><td>Tanggal Terbit</td><td>: {$date}</td></tr>
<tr><td>Nilai Akhir</td><td>: {$score}</td></tr>
<tr><td>Verifikasi</td><td>: {$url}</td></tr>
</table>
<p class="muted" style="margin-top:24px;">Dokumen ini dihasilkan otomatis.</p>
</div>
</body></html>
HTML;
    }
}
