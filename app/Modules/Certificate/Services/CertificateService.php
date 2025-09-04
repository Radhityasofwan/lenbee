<?php

namespace App\Modules\Certificate\Services;

use App\Models\Certificate;
use App\Models\Program;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateService
{
    /**
     * Get paginated certificates based on user role and filters.
     */
    public function getPaginatedCertificates(Request $request): LengthAwarePaginator
    {
        $query = Certificate::with(['student', 'program', 'tenant'])
            ->when(!Auth::user()->isSystemAdmin(), function ($query) {
                if (Auth::user()->isStudent()) {
                    $query->where('student_id', Auth::user()->id);
                } else {
                    $query->where('tenant_id', Auth::user()->tenant_id);
                }
            })
            ->when($request->program_id, function ($query, $programId) {
                $query->where('program_id', $programId);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('validation_code', 'like', "%{$search}%")
                      ->orWhereHas('student', function ($studentQuery) use ($search) {
                          $studentQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('program', function ($programQuery) use ($search) {
                          $programQuery->where('title', 'like', "%{$search}%");
                      });
                });
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                $query->whereDate('issue_date', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                $query->whereDate('issue_date', '<=', $dateTo);
            });

        return $query->latest('issued_date')->paginate(15);
    }

    /**
     * Get certificate with detailed information.
     */
    public function getCertificateWithDetails(Certificate $certificate): Certificate
    {
        return $certificate->load([
            'student',
            'program.user',
            'tenant'
        ]);
    }

    /**
     * Generate a new certificate.
     */
    public function generateCertificate(array $data): Certificate
    {
        $student = User::find($data['student_id']);
        $program = Program::find($data['program_id']);

        // Calculate final score
        $finalScore = $this->calculateFinalScore($student, $program);

        $certificate = Certificate::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'tenant_id' => Auth::user()->tenant_id,
            'issue_date' => now(),
            'final_score' => $finalScore,
            'validation_code' => Certificate::generateValidationCode(),
        ]);

        // Generate PDF
        $this->generateCertificatePdf($certificate);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'certificate_generated',
            Auth::user(),
            Auth::user()->tenant,
            [
                'certificate_id' => $certificate->id,
                'student_id' => $student->id,
                'student_name' => $student->name,
                'program_id' => $program->id,
                'program_title' => $program->title,
                'final_score' => $finalScore,
            ]
        );

        return $certificate;
    }

    /**
     * Delete a certificate.
     */
    public function deleteCertificate(Certificate $certificate): bool
    {
        // Delete PDF file
        if ($certificate->certificate_path) {
            Storage::delete($certificate->certificate_path);
        }

        return $certificate->delete();
    }

    /**
     * Get available programs for certificate generation.
     */
    public function getAvailablePrograms(): Collection
    {
        $query = Program::where('tenant_id', Auth::user()->tenant_id);

        if (Auth::user()->isTeacher()) {
            $query->where('user_id', Auth::id());
        }

        return $query->orderBy('title')->get();
    }

    /**
     * Get available students for certificate generation.
     */
    public function getAvailableStudents(): Collection
    {
        return User::where('tenant_id', Auth::user()->tenant_id)
            ->where('role', 'student')
            ->orderBy('name')
            ->get();
    }

    /**
     * Calculate final score for a student in a program.
     */
    private function calculateFinalScore(User $student, Program $program): float
    {
        $scores = $student->scores()
            ->where('program_id', $program->id)
            ->get();

        if ($scores->isEmpty()) {
            return 0;
        }

        return $scores->avg('score');
    }

    /**
     * Generate certificate PDF.
     */
    private function generateCertificatePdf(Certificate $certificate): void
    {
        $certificate = $this->getCertificateWithDetails($certificate);

        $pdf = Pdf::loadView('certificates.pdf', compact('certificate'));
        
        $filename = $certificate->generateFileName();
        $path = 'certificates/' . $filename;

        Storage::put($path, $pdf->output());

        $certificate->update(['certificate_path' => $path]);
    }

    /**
     * Download certificate PDF.
     */
    public function downloadCertificate(Certificate $certificate): Response
    {
        if (!$certificate->certificate_path || !Storage::exists($certificate->certificate_path)) {
            // Regenerate if not exists
            $this->generateCertificatePdf($certificate);
        }

        $filename = $certificate->generateFileName();

        return Storage::download($certificate->certificate_path, $filename);
    }

    /**
     * Regenerate certificate.
     */
    public function regenerateCertificate(Certificate $certificate): void
    {
        // Delete old PDF
        if ($certificate->certificate_path) {
            Storage::delete($certificate->certificate_path);
        }

        // Recalculate final score
        $finalScore = $this->calculateFinalScore($certificate->student, $certificate->program);
        $certificate->update(['final_score' => $finalScore]);

        // Generate new PDF
        $this->generateCertificatePdf($certificate);
    }

    /**
     * Validate certificate by validation code.
     */
    public function validateCertificate(string $validationCode): ?Certificate
    {
        return Certificate::where('validation_code', $validationCode)
            ->with(['student', 'program', 'tenant'])
            ->first();
    }

    /**
     * Get certificate statistics.
     */
    public function getCertificateStatistics(): array
    {
        $tenantId = Auth::user()->tenant_id;

        $totalCertificates = Certificate::where('tenant_id', $tenantId)->count();
        $passedCertificates = Certificate::where('tenant_id', $tenantId)
            ->where('score', '>=', 60)
            ->count();
        $failedCertificates = Certificate::where('tenant_id', $tenantId)
            ->where('score', '<', 60)
            ->count();

        $averageScore = Certificate::where('tenant_id', $tenantId)
            ->whereNotNull('score')
            ->avg('score') ?? 0;

        // Grade distribution
        $gradeA = Certificate::where('tenant_id', $tenantId)->where('score', '>=', 90)->count();
        $gradeB = Certificate::where('tenant_id', $tenantId)->whereBetween('score', [80, 89.99])->count();
        $gradeC = Certificate::where('tenant_id', $tenantId)->whereBetween('score', [70, 79.99])->count();
        $gradeD = Certificate::where('tenant_id', $tenantId)->whereBetween('score', [60, 69.99])->count();
        $gradeF = Certificate::where('tenant_id', $tenantId)->where('score', '<', 60)->count();

        return [
            'total_certificates' => $totalCertificates,
            'passed_certificates' => $passedCertificates,
            'failed_certificates' => $failedCertificates,
            'average_score' => round($averageScore, 2),
            'pass_rate' => $totalCertificates > 0 ? round(($passedCertificates / $totalCertificates) * 100, 2) : 0,
            'grade_distribution' => [
                'A' => $gradeA,
                'B' => $gradeB,
                'C' => $gradeC,
                'D' => $gradeD,
                'F' => $gradeF,
            ],
        ];
    }

    /**
     * Export certificate data.
     */
    public function exportCertificateData(Request $request)
    {
        $certificates = $this->getPaginatedCertificates($request)->items();

        $csvData = [];
        $csvData[] = [
            'Nomor Sertifikat', 'Nama Siswa', 'Program', 'Tanggal Terbit', 
            'Nilai Akhir', 'Grade', 'Status', 'Kode Validasi'
        ];

        foreach ($certificates as $certificate) {
            $csvData[] = [
                $certificate->certificate_number,
                $certificate->student->name,
                $certificate->program->title,
                $certificate->issue_date->format('d/m/Y'),
                $certificate->formatted_final_score,
                $certificate->final_score_letter,
                $certificate->status,
                $certificate->validation_code,
            ];
        }

        $filename = 'certificates_' . now()->format('Y-m-d') . '.csv';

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
     * Generate bulk certificates.
     */
    public function generateBulkCertificates(array $data): int
    {
        $program = Program::find($data['program_id']);
        $minimumScore = $data['minimum_score'];
        $count = 0;

        // Get students who have completed the program with minimum score
        $eligibleStudents = User::where('tenant_id', Auth::user()->tenant_id)
            ->where('role', 'student')
            ->whereHas('scores', function ($query) use ($program, $minimumScore) {
                $query->where('program_id', $program->id)
                      ->havingRaw('AVG(score) >= ?', [$minimumScore]);
            })
            ->whereDoesntHave('certificates', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->get();

        foreach ($eligibleStudents as $student) {
            $this->generateCertificate([
                'student_id' => $student->id,
                'program_id' => $program->id,
            ]);
            $count++;
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'bulk_certificates_generated',
            Auth::user(),
            Auth::user()->tenant,
            [
                'program_id' => $program->id,
                'program_title' => $program->title,
                'count' => $count,
                'minimum_score' => $minimumScore,
            ]
        );

        return $count;
    }

    /**
     * Revoke certificate.
     */
    public function revokeCertificate(Certificate $certificate): void
    {
        // Delete PDF file
        if ($certificate->certificate_path) {
            Storage::delete($certificate->certificate_path);
            $certificate->update(['certificate_path' => null]);
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'certificate_revoked',
            Auth::user(),
            Auth::user()->tenant,
            [
                'certificate_id' => $certificate->id,
                'student_id' => $certificate->student_id,
                'student_name' => $certificate->student->name,
                'program_id' => $certificate->program_id,
                'program_title' => $certificate->program->title,
            ]
        );
    }

    /**
     * Get recent certificates.
     */
    public function getRecentCertificates(int $limit = 10): Collection
    {
        return Certificate::where('tenant_id', Auth::user()->tenant_id)
            ->with(['student', 'program'])
            ->latest('issue_date')
            ->limit($limit)
            ->get();
    }

    /**
     * Get certificates for a specific student.
     */
    public function getStudentCertificates(User $student): Collection
    {
        return Certificate::where('student_id', $student->id)
            ->with(['program'])
            ->latest('issue_date')
            ->get();
    }

    /**
     * Get certificates for a specific program.
     */
    public function getProgramCertificates(Program $program): Collection
    {
        return Certificate::where('program_id', $program->id)
            ->with(['student'])
            ->latest('issue_date')
            ->get();
    }
}

