<?php

namespace App\Modules\Certificate\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Certificate;
use App\Models\Program;
use App\Modules\Certificate\Requests\GenerateCertificateRequest;
use App\Modules\Certificate\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(
        private CertificateService $certificateService
    ) {
        $this->middleware(['auth', 'verified', 'tenant']);
    }

    /**
     * Display a listing of certificates.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Certificate::class);

        $certificates = $this->certificateService->getPaginatedCertificates($request);

        return view('certificates.index', compact('certificates'));
    }

    /**
     * Show the form for generating a new certificate.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Certificate::class);

        $programs = $this->certificateService->getAvailablePrograms();
        $students = $this->certificateService->getAvailableStudents();

        $programId = (int) $request->query('program_id', 0);
        $assignments = collect();
        if ($programId > 0) {
            $assignments = Assignment::query()
                ->where('program_id', $programId)
                ->orderBy('title')
                ->get();
        }

        return view('certificates.create', compact('programs', 'students', 'assignments', 'programId'));
    }

    /**
     * Preview score for certificate based on selected source.
     */
    public function previewScore(Request $request): JsonResponse
    {
        $this->authorize('create', Certificate::class);

        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:users,id'],
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'score_source' => ['nullable', 'in:average_all,assignment,assignments'],
            'assignment_id' => ['nullable', 'integer', 'exists:assignments,id'],
            'assignment_ids' => ['nullable', 'array'],
            'assignment_ids.*' => ['integer', 'exists:assignments,id'],
        ]);

        $student = \App\Models\User::where('id', $data['student_id'])
            ->where('tenant_id', $request->user()->tenant_id)
            ->first();
        $program = Program::where('id', $data['program_id'])
            ->where('tenant_id', $request->user()->tenant_id)
            ->first();

        if (!$student || !$student->isStudent() || !$program) {
            return response()->json(['message' => 'Data tidak valid.'], 422);
        }

        $source = $data['score_source'] ?? 'average_all';
        $assignmentId = $source === 'assignment' ? (int) ($data['assignment_id'] ?? 0) : null;
        $assignmentIds = $source === 'assignments'
            ? collect($data['assignment_ids'] ?? [])->map(fn ($v) => (int) $v)->filter()->values()->all()
            : [];

        $score = $this->certificateService->previewScore($student, $program, $source, $assignmentId, $assignmentIds);

        return response()->json([
            'score' => $score,
            'formatted' => number_format((float) $score, 2),
        ]);
    }

    /**
     * Generate a new certificate.
     */
    public function store(GenerateCertificateRequest $request): RedirectResponse
    {
        $this->authorize('create', Certificate::class);

        $certificate = $this->certificateService->generateCertificate($request->validated());

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('success', 'Sertifikat berhasil dibuat.');
    }

    /**
     * Display the specified certificate.
     */
    public function show(Certificate $certificate): View
    {
        $this->authorize('view', $certificate);

        $certificate = $this->certificateService->getCertificateWithDetails($certificate);

        return view('certificates.show', compact('certificate'));
    }

    /**
     * Remove the specified certificate.
     */
    public function destroy(Certificate $certificate): RedirectResponse
    {
        $this->authorize('delete', $certificate);

        $this->certificateService->deleteCertificate($certificate);

        return redirect()
            ->route('certificates.index')
            ->with('success', 'Sertifikat berhasil dihapus.');
    }

    /**
     * Download certificate PDF.
     */
    public function download(Certificate $certificate)
    {
        $this->authorize('download', $certificate);

        return $this->certificateService->downloadCertificate($certificate);
    }

    /**
     * Regenerate certificate.
     */
    public function regenerate(Certificate $certificate): RedirectResponse
    {
        $this->authorize('regenerate', $certificate);

        $this->certificateService->regenerateCertificate($certificate);

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('success', 'Sertifikat berhasil dibuat ulang.');
    }

    /**
     * Validate certificate by validation code.
     */
    public function validateCode(Request $request): View
    {
        $request->validate([
            'validation_code' => ['required', 'string'],
        ]);

        $certificate = $this->certificateService->validateCertificate($request->validation_code);

        return view('certificates.validate', compact('certificate'));
    }

    /**
     * Show validation form.
     */
    public function validateForm(): View
    {
        return view('certificates.validate-form');
    }

    /**
     * Display certificate statistics.
     */
    public function statistics(): View
    {
        $this->authorize('viewStatistics', Certificate::class);

        $statistics = $this->certificateService->getCertificateStatistics();

        return view('certificates.statistics', compact('statistics'));
    }

    /**
     * Export certificate data.
     */
    public function export(Request $request)
    {
        $this->authorize('export', Certificate::class);

        return $this->certificateService->exportCertificateData($request);
    }

    /**
     * Show bulk generation form.
     */
    public function bulkGenerate(): View
    {
        $this->authorize('bulkGenerate', Certificate::class);

        $programs = $this->certificateService->getAvailablePrograms();

        return view('certificates.bulk-generate', compact('programs'));
    }

    /**
     * Process bulk certificate generation.
     */
    public function processBulkGenerate(Request $request): RedirectResponse
    {
        $this->authorize('bulkGenerate', Certificate::class);

        $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'minimum_score' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $count = $this->certificateService->generateBulkCertificates($request->validated());

        return redirect()
            ->route('certificates.index')
            ->with('success', "Berhasil membuat {$count} sertifikat.");
    }

    /**
     * Revoke certificate.
     */
    public function revoke(Certificate $certificate): RedirectResponse
    {
        $this->authorize('revoke', $certificate);

        $this->certificateService->revokeCertificate($certificate);

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('success', 'Sertifikat berhasil dicabut.');
    }

    /**
     * Share certificate publicly.
     */
    public function share(Certificate $certificate): View
    {
        $this->authorize('share', $certificate);

        $certificate = $this->certificateService->getCertificateWithDetails($certificate);

        return view('certificates.share', compact('certificate'));
    }

    /**
     * Public certificate view (for sharing).
     */
    public function public(string $validationCode): View
    {
        $certificate = $this->certificateService->validateCertificate($validationCode);

        if (!$certificate) {
            abort(404, 'Sertifikat tidak ditemukan.');
        }

        return view('certificates.public', compact('certificate'));
    }
}

