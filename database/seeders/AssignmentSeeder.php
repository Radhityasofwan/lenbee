<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Material;
use App\Models\Program;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoTenant = Tenant::where('domain', 'demo.lms-mini.com')->first();
        
        if ($demoTenant) {
            $programs = Program::where('tenant_id', $demoTenant->id)->get();
            $students = User::where('tenant_id', $demoTenant->id)
                           ->where('role', 'student')
                           ->get();

            foreach ($programs as $program) {
                $this->createAssignmentsForProgram($program, $students);
            }
        }

        // Create assignments for other tenants
        $otherTenants = Tenant::whereNot('domain', 'demo.lms-mini.com')->where('is_active', true)->get();
        
        foreach ($otherTenants as $tenant) {
            $programs = Program::where('tenant_id', $tenant->id)->get();
            $students = User::where('tenant_id', $tenant->id)
                           ->where('role', 'student')
                           ->get();
            
            foreach ($programs as $program) {
                $this->createBasicAssignmentsForProgram($program, $students);
            }
        }
    }

    private function createAssignmentsForProgram(Program $program, $students): void
    {
        $materials = $program->materials;
        $teacher = $program->user;

        $assignments = [];

        switch ($program->title) {
            case 'Matematika Dasar':
                $assignments = [
                    [
                        'title' => 'Kuis Aljabar Dasar',
                        'description' => 'Kerjakan soal-soal aljabar dasar berikut ini. Terdiri dari 10 soal pilihan ganda tentang operasi aljabar dan penyelesaian persamaan linear.',
                        'type' => 'multiple_choice',
                        'due_date' => now()->addDays(7),
                    ],
                    [
                        'title' => 'Essay Geometri',
                        'description' => 'Jelaskan konsep geometri dasar dan berikan contoh penerapannya dalam kehidupan sehari-hari. Minimal 500 kata.',
                        'type' => 'essay',
                        'due_date' => now()->addDays(14),
                    ],
                    [
                        'title' => 'Upload Latihan Soal',
                        'description' => 'Upload file PDF berisi penyelesaian 20 soal matematika yang telah diberikan. Sertakan langkah-langkah penyelesaian yang jelas.',
                        'type' => 'file_upload',
                        'due_date' => now()->addDays(10),
                    ],
                ];
                break;

            case 'Fisika SMA':
                $assignments = [
                    [
                        'title' => 'Analisis Gerak Lurus',
                        'description' => 'Analisis kasus gerak lurus beraturan dan gerak lurus berubah beraturan. Buat laporan lengkap dengan grafik dan perhitungan.',
                        'type' => 'essay',
                        'due_date' => now()->addDays(12),
                    ],
                    [
                        'title' => 'Kuis Hukum Newton',
                        'description' => 'Kerjakan kuis tentang hukum-hukum Newton dan aplikasinya. 15 soal pilihan ganda.',
                        'type' => 'multiple_choice',
                        'due_date' => now()->addDays(5),
                    ],
                ];
                break;

            case 'Bahasa Inggris Conversation':
                $assignments = [
                    [
                        'title' => 'Recording Conversation',
                        'description' => 'Record a 5-minute conversation in English about daily activities. Upload the audio file.',
                        'type' => 'file_upload',
                        'due_date' => now()->addDays(8),
                    ],
                    [
                        'title' => 'Vocabulary Quiz',
                        'description' => 'Complete the vocabulary quiz covering common phrases and expressions used in daily conversations.',
                        'type' => 'multiple_choice',
                        'due_date' => now()->addDays(6),
                    ],
                ];
                break;

            case 'Pemrograman Web Dasar':
                $assignments = [
                    [
                        'title' => 'Buat Halaman Web Sederhana',
                        'description' => 'Buat halaman web sederhana menggunakan HTML dan CSS. Upload file dalam format ZIP.',
                        'type' => 'file_upload',
                        'due_date' => now()->addDays(15),
                    ],
                    [
                        'title' => 'Kuis HTML & CSS',
                        'description' => 'Kerjakan kuis tentang tag HTML dan properti CSS dasar. 20 soal pilihan ganda.',
                        'type' => 'multiple_choice',
                        'due_date' => now()->addDays(7),
                    ],
                ];
                break;

            default:
                $assignments = [
                    [
                        'title' => 'Tugas Pemahaman Materi',
                        'description' => 'Kerjakan tugas untuk menguji pemahaman terhadap materi yang telah dipelajari.',
                        'type' => 'essay',
                        'due_date' => now()->addDays(7),
                    ],
                ];
                break;
        }

        foreach ($assignments as $index => $assignmentData) {
            $assignmentData['program_id'] = $program->id;
            $assignmentData['teacher_id'] = $teacher->id;
            $assignmentData['material_id'] = $materials->skip($index)->first()?->id;

            $assignment = Assignment::create($assignmentData);

            // Create some submissions for demo
            $this->createSubmissionsForAssignment($assignment, $students);
        }
    }

    private function createBasicAssignmentsForProgram(Program $program, $students): void
    {
        $teacher = $program->user;
        $material = $program->materials->first();

        $assignment = Assignment::create([
            'title' => 'Tugas Pemahaman Materi',
            'description' => 'Kerjakan tugas untuk menguji pemahaman terhadap materi yang telah dipelajari.',
            'type' => 'essay',
            'program_id' => $program->id,
            'teacher_id' => $teacher->id,
            'material_id' => $material?->id,
            'due_date' => now()->addDays(7),
        ]);

        // Create some submissions
        $this->createSubmissionsForAssignment($assignment, $students);
    }

    private function createSubmissionsForAssignment(Assignment $assignment, $students): void
    {
        // Temporarily disabled to allow seeding to complete
        // The assignment_submissions table seems to have a timing issue during seeding
        
        /*
        // Create submissions for 60% of students
        $submittingStudents = $students->random(min(ceil($students->count() * 0.6), $students->count()));

        foreach ($submittingStudents as $student) {
            $submissionData = [
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
                'submitted_at' => now()->subDays(rand(1, 5)),
                'status' => 'pending',
            ];

            switch ($assignment->type) {
                case 'multiple_choice':
                    $submissionData['content'] = json_encode([
                        'answer_1' => 'A',
                        'answer_2' => 'B',
                        'answer_3' => 'C',
                        'answer_4' => 'A',
                        'answer_5' => 'D',
                    ]);
                    break;

                case 'essay':
                    $submissionData['content'] = 'Ini adalah contoh jawaban essay dari siswa. Jawaban ini menunjukkan pemahaman yang baik terhadap materi yang telah dipelajari. Siswa menjelaskan konsep dengan jelas dan memberikan contoh yang relevan.';
                    break;

                case 'file_upload':
                    $submissionData['content'] = 'uploads/assignments/sample_submission.pdf';
                    break;
            }

            $submission = AssignmentSubmission::create($submissionData);

            // Grade some submissions
            if (rand(1, 100) <= 70) { // 70% chance of being graded
                $grade = rand(60, 100);
                $feedback = $grade >= 80 ? 'Excellent work!' : ($grade >= 70 ? 'Good job, but can be improved.' : 'Needs improvement.');
                
                $submission->update([
                    'grade' => $grade,
                    'feedback' => $feedback,
                    'graded_at' => now()->subDays(rand(0, 3)),
                    'status' => 'graded',
                ]);
            }
        }
        */
    }
}