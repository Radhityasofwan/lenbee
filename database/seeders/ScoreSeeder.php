<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Program;
use App\Models\Score;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoTenant = Tenant::where('domain', 'demo.lms-mini.com')->first();
        
        if ($demoTenant) {
            $programs = Program::where('tenant_id', $demoTenant->id)->get();
            $students = User::where('tenant_id', $demoTenant->id)->where('role', 'student')->get();

            foreach ($programs as $program) {
                $assignments = Assignment::where('program_id', $program->id)->get();
                
                foreach ($students->take(10) as $student) { // Limit to 10 students per program
                    foreach ($assignments as $assignment) {
                        // 80% chance of having a score
                        if (rand(1, 100) <= 80) {
                            $score = $this->generateRealisticScore($assignment->type);
                            
                            Score::create([
                                'student_id' => $student->id,
                                'program_id' => $program->id,
                                'assignment_id' => $assignment->id,
                                'score' => $score,
                                'max_score' => 100,
                                'notes' => $this->generateScoreNotes($score),
                                'recorded_at' => now()->subDays(rand(1, 30)),
                            ]);
                        }
                    }

                    // Add some general program scores (midterm, final, etc.)
                    $generalScores = [
                        ['type' => 'Kuis Harian', 'weight' => 0.2],
                        ['type' => 'Ujian Tengah Semester', 'weight' => 0.3],
                        ['type' => 'Ujian Akhir Semester', 'weight' => 0.5],
                    ];

                    foreach ($generalScores as $scoreType) {
                        $score = rand(60, 95);
                        
                        Score::create([
                            'student_id' => $student->id,
                            'program_id' => $program->id,
                            'score' => $score,
                            'max_score' => 100,
                            'score_type' => $scoreType['type'],
                            'weight' => $scoreType['weight'],
                            'notes' => $this->generateScoreNotes($score),
                            'recorded_at' => now()->subDays(rand(1, 60)),
                        ]);
                    }
                }
            }
        }

        // Create scores for other tenants
        $otherTenants = Tenant::whereNot('domain', 'demo.lms-mini.com')->where('is_active', true)->get();
        
        foreach ($otherTenants as $tenant) {
            $programs = Program::where('tenant_id', $tenant->id)->get();
            $students = User::where('tenant_id', $tenant->id)->where('role', 'student')->get();
            
            foreach ($programs as $program) {
                $assignments = Assignment::where('program_id', $program->id)->get();
                
                foreach ($students as $student) {
                    foreach ($assignments as $assignment) {
                        if (rand(1, 100) <= 70) { // 70% chance for other tenants
                            $score = $this->generateRealisticScore($assignment->type);
                            
                            Score::create([
                                'student_id' => $student->id,
                                'program_id' => $program->id,
                                'assignment_id' => $assignment->id,
                                'score' => $score,
                                'max_score' => 100,
                                'notes' => $this->generateScoreNotes($score),
                                'recorded_at' => now()->subDays(rand(1, 30)),
                            ]);
                        }
                    }
                }
            }
        }
    }

    private function generateRealisticScore(string $assignmentType): int
    {
        switch ($assignmentType) {
            case 'multiple_choice':
                // Multiple choice tends to have higher scores
                return rand(70, 100);
                
            case 'essay':
                // Essay scores are more varied
                return rand(60, 95);
                
            case 'file_upload':
                // File uploads depend on effort
                return rand(65, 90);
                
            default:
                return rand(60, 90);
        }
    }

    private function generateScoreNotes(int $score): string
    {
        if ($score >= 90) {
            $notes = [
                'Excellent work! Outstanding performance.',
                'Perfect understanding of the material.',
                'Exceptional quality and attention to detail.',
                'Demonstrates mastery of the subject.',
            ];
        } elseif ($score >= 80) {
            $notes = [
                'Good work! Shows solid understanding.',
                'Well done with minor areas for improvement.',
                'Strong performance overall.',
                'Good grasp of the concepts.',
            ];
        } elseif ($score >= 70) {
            $notes = [
                'Satisfactory work with room for improvement.',
                'Basic understanding demonstrated.',
                'Meets minimum requirements.',
                'Some concepts need reinforcement.',
            ];
        } else {
            $notes = [
                'Needs significant improvement.',
                'Additional study and practice required.',
                'Basic concepts not fully understood.',
                'Recommend additional tutoring.',
            ];
        }

        return $notes[array_rand($notes)];
    }
}

