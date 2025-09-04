<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Dompdf\Dompdf;
use Dompdf\Options;

class CertificateController extends Controller
{
    /* =========================================================================
     | Helpers: schema guard
     * ========================================================================= */
    private array $colCache = [];

    private function hasCol(string $table, string $col): bool
    {
        $key = "$table.$col";
        if (!array_key_exists($key, $this->colCache)) {
            try { $this->colCache[$key] = Schema::hasColumn($table, $col); }
            catch (\Throwable) { $this->colCache[$key] = false; }
        }
        return $this->colCache[$key];
    }

    private function dateColumn(): string
    {
        return $this->hasCol('certificates','issue_date')   ? 'issue_date'
             : ($this->hasCol('certificates','issued_date') ? 'issued_date'
             : ($this->hasCol('certificates','recorded_at') ? 'recorded_at' : 'created_at'));
    }

    private function scoreColumn(): ?string
    {
        return $this->hasCol('certificates','final_score') ? 'final_score'
             : ($this->hasCol('certificates','score') ? 'score' : null);
    }

    private function pathColumn(): string
    {
        return $this->hasCol('certificates','certificate_path') ? 'certificate_path'
             : ($this->hasCol('certificates','file_path') ? 'file_path' : 'file_path');
    }

    /* =========================================================================
     | INDEX
     * ========================================================================= */
    public function index(Request $request)
    {
        $student  = $request->user();
        $tenantId = (int) $student->tenant_id;

        $dateCol  = $this->dateColumn();
        $scoreCol = $this->scoreColumn();

        $base = Certificate::query()
            ->where('student_id', $student->id)
            ->when($this->hasCol('certificates','tenant_id'), fn ($q) => $q->where('tenant_id',$tenantId));

        $programIds = (clone $base)->pluck('program_id')->filter()->unique();
        $programOptions = Program::whereIn('id', $programIds)->orderBy('title')->pluck('title','id');

        $certificates = (clone $base)
            ->with('program:id,title')
            ->when($request->filled('program_id'), fn ($q) => $q->where('program_id',$request->program_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = trim($request->search);
                $q->where(function ($qq) use ($s) {
                    if ($this->hasCol('certificates','certificate_number')) {
                        $qq->orWhere('certificate_number','like',"%{$s}%");
                    }
                    if ($this->hasCol('certificates','validation_code')) {
                        $qq->orWhere('validation_code','like',"%{$s}%");
                    }
                    $qq->orWhereHas('program', fn ($pq) => $pq->where('title','like',"%{$s}%"));
                });
            })
            ->orderBy($dateCol,'desc')
            ->paginate(12)
            ->withQueryString();

        $stats = (clone $base)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw($scoreCol ? "AVG($scoreCol) as avgScore" : "0 as avgScore")
            ->selectRaw($scoreCol ? "SUM(CASE WHEN $scoreCol >= 60 THEN 1 ELSE 0 END) as passed" : "0 as passed")
            ->first();

        $total   = (int) $stats->total;
        $avg     = (float) $stats->avgScore;
        $passed  = (int) $stats->passed;
        $passPct = $total > 0 ? round(($passed / $total) * 100, 1) : 0;

        return view('student.certificates.index', compact(
            'certificates','programOptions','total','avg','passPct'
        ));
    }

    /* =========================================================================
     | DOWNLOAD (generate pdf bila belum ada)
     * ========================================================================= */
    public function download(Certificate $certificate)
    {
        $student = Auth::user();

        // Guard
        if ($this->hasCol('certificates','tenant_id') && $certificate->tenant_id !== $student->tenant_id) {
            abort(404);
        }
        if ($certificate->student_id !== $student->id) {
            abort(404);
        }

        $certificate->loadMissing(['student','program:id,title,user_id','tenant']);

        $pathCol = $this->pathColumn();
        $path    = $certificate->{$pathCol};

        if (!$path || !Storage::disk('public')->exists($path)) {
            // Buat PDF
            $verificationUrl = URL::route('certificate.verify', ['validation_code' => $certificate->validation_code], true);

            $html = view()->exists('certificates.pdf')
                ? view('certificates.pdf', [
                    'certificate' => $certificate,
                    'verificationUrl' => $verificationUrl,
                ])->render()
                : $this->fallbackHtml($certificate, $verificationUrl);

            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4','landscape');
            $dompdf->render();

            $relativePath = 'certificates/'.$certificate->id.'-'.Str::slug($certificate->student->name).'.pdf';
            Storage::disk('public')->put($relativePath, $dompdf->output());
            $certificate->update([$pathCol => $relativePath]);
            $path = $relativePath;
        }

        $downloadName = 'Sertifikat-'.Str::slug($certificate->student->name).'.pdf';
        return Storage::disk('public')->download($path, $downloadName);
    }

    /* =========================================================================
     | Fallback HTML sederhana
     * ========================================================================= */
    private function fallbackHtml(Certificate $c, string $verificationUrl): string
    {
        $student = e(optional($c->student)->name ?? 'Siswa');
        $program = e(optional($c->program)->title ?? 'Program');
        $tenant  = e(optional($c->tenant)->name ?? config('app.name','LMS'));
        $date    = optional($c->{$this->dateColumn()})->format('d M Y') ?? '—';
        $scoreV  = $this->scoreColumn() ? ($c->{$this->scoreColumn()} ?? null) : null;
        $score   = is_null($scoreV) ? '—' : number_format((float) $scoreV,2);
        $code    = e($c->validation_code ?? '—');

        return <<<HTML
<!doctype html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;color:#111}
.box{border:2px solid #111;padding:24px}
h1{text-align:center;margin:0 0 8px}
h2{text-align:center;margin:8px 0 12px}
.muted{color:#666;font-size:12px;text-align:center}
table{width:100%;border-collapse:collapse;margin-top:18px;font-size:14px}
td{padding:4px 0;vertical-align:top}
.center{text-align:center}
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
<tr><td>Verifikasi</td><td>: {$verificationUrl}</td></tr>
</table>
<p class="muted" style="margin-top:24px;">Dokumen ini dihasilkan otomatis.</p>
</div>
</body></html>
HTML;
    }
}
