<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Program;
use App\Models\Score;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $demoTenant = Tenant::where('domain', 'demo.lms-mini.com')->first();

        if ($demoTenant) {
            $programs = Program::where('tenant_id', $demoTenant->id)->get();
            $students = User::where('tenant_id', $demoTenant->id)->where('role', 'student')->get();

            foreach ($programs as $program) {
                $qualifiedStudents = $students->filter(function ($student) use ($program) {
                    $averageScore = Score::where('student_id', $student->id)
                                        ->where('program_id', $program->id)
                                        ->avg('score');
                    return $averageScore >= 75;
                });

                foreach ($qualifiedStudents->take(8) as $student) {
                    $averageScore = Score::where('student_id', $student->id)
                                        ->where('program_id', $program->id)
                                        ->avg('score');
                    $grade = $this->determineGrade($averageScore);
                    $certificateNumber = $this->generateCertificateNumber($demoTenant->id, $program->id, $student->id);

                    if (!Certificate::where('certificate_number', $certificateNumber)->exists()) {
                        Certificate::create([
                            'student_id' => $student->id,
                            'program_id' => $program->id,
                            'tenant_id' => $demoTenant->id,
                            'certificate_number' => $certificateNumber,
                            'validation_code' => strtoupper(Str::random(8)),
                            'issued_date' => now()->subDays(rand(1, 60)),
                            'score' => round($averageScore, 1),
                            'grade' => $grade,
                            'template' => 'default',
                            'status' => 'active',
                            'file_path' => "certificates/{$student->id}_{$program->id}_certificate.pdf",
                        ]);
                    }
                }
            }

            $excellentStudents = $students->random(min(5, $students->count()));

            foreach ($excellentStudents as $student) {
                $certificateNumber = $this->generateCertificateNumber($demoTenant->id, 0, $student->id);

                if (!Certificate::where('certificate_number', $certificateNumber)->exists()) {
                    Certificate::create([
                        'student_id' => $student->id,
                        'tenant_id' => $demoTenant->id,
                        'certificate_number' => $certificateNumber,
                        'validation_code' => strtoupper(Str::random(8)),
                        'issued_date' => now()->subDays(rand(30, 90)),
                        'score' => rand(85, 98),
                        'grade' => 'A',
                        'template' => 'achievement',
                        'status' => 'active',
                        'file_path' => "certificates/{$student->id}_achievement_certificate.pdf",
                        'custom_title' => 'Certificate of Excellence',
                        'custom_description' => 'Awarded for outstanding academic performance and dedication to learning.',
                    ]);
                }
            }
        }

        $otherTenants = Tenant::whereNot('domain', 'demo.lms-mini.com')
                             ->where('is_active', true)
                             ->get()
                             ->filter(function ($tenant) {
                                 $settings = json_decode($tenant->settings, true);
                                 return $settings['features']['certificates'] ?? false;
                             });

        foreach ($otherTenants as $tenant) {
            $programs = Program::where('tenant_id', $tenant->id)->get();
            $students = User::where('tenant_id', $tenant->id)->where('role', 'student')->get();

            foreach ($programs as $program) {
                $certifiedStudents = $students->random(min(2, $students->count()));

                foreach ($certifiedStudents as $student) {
                    $score = rand(75, 95);
                    $grade = $this->determineGrade($score);
                    $certificateNumber = $this->generateCertificateNumber($tenant->id, $program->id, $student->id);

                    if (!Certificate::where('certificate_number', $certificateNumber)->exists()) {
                        Certificate::create([
                            'student_id' => $student->id,
                            'program_id' => $program->id,
                            'tenant_id' => $tenant->id,
                            'certificate_number' => $certificateNumber,
                            'validation_code' => strtoupper(Str::random(8)),
                            'issued_date' => now()->subDays(rand(1, 30)),
                            'score' => $score,
                            'grade' => $grade,
                            'template' => 'default',
                            'status' => 'active',
                            'file_path' => "certificates/{$student->id}_{$program->id}_certificate.pdf",
                        ]);
                    }
                }
            }
        }
    }

    private function generateCertificateNumber(int $tenantId, int $programId, int $studentId): string
    {
        $year = date('Y');
        $month = date('m');

        if ($programId > 0) {
            return "CERT-{$tenantId}-{$programId}-{$year}{$month}-{$studentId}";
        } else {
            return "CERT-{$tenantId}-ACHV-{$year}{$month}-{$studentId}";
        }
    }

    private function determineGrade(float $score): string
    {
        if ($score >= 90) return 'A';
        if ($score >= 80) return 'B';
        if ($score >= 70) return 'C';
        if ($score >= 60) return 'D';
        return 'F';
    }
}