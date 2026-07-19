<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AiFeedback;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AiFeedbackController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    private function requireFeature(string $feature): void
    {
        $tenant = Auth::user()?->tenant;
        $enabled = $tenant?->settings['ai_features_enabled'] ?? [];
        if (!in_array($feature, $enabled)) {
            abort(403, 'Fitur AI ini dinonaktifkan oleh admin.');
        }
    }

    /**
     * Generate feedback massal untuk semua submission sebuah tugas.
     *
     * POST /teacher/ai/feedback-mass/{assignment}
     */
    public function massFeedback(Request $request, $assignmentId)
    {
        $this->requireFeature('feedback_mass');
        $user       = Auth::user();
        $assignment = Assignment::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->with('program:id,title')
            ->findOrFail($assignmentId);

        $submissions = AssignmentSubmission::where('tenant_id', $user->tenant_id)
            ->where('assignment_id', $assignment->id)
            ->with('student:id,name')
            ->get();

        if ($submissions->isEmpty()) {
            return response()->json([
                'success' => false,
                'error'   => 'Belum ada pengumpulan untuk tugas ini.',
            ], 422);
        }

        $results = [];
        $total   = $submissions->count();

        foreach ($submissions as $i => $sub) {
            $studentName = $sub->student->name ?? 'Siswa';
            $score       = $sub->score ?? $sub->grade ?? 'belum dinilai';
            $answer      = $sub->answer_text ?? $sub->content ?? $sub->body ?? '(jawaban kosong)';
            $answer      = strip_tags($answer);
            $progTitle   = $assignment->program->title ?? 'N/A';

            $prompt = <<<PROMPT
Kamu adalah asisten guru. Berikan SATU kalimat feedback personal dalam Bahasa Indonesia untuk siswa berikut:

Nama: {$studentName}
Tugas: {$assignment->title}
Program: {$progTitle}
Skor: {$score}
Jawaban siswa (ringkasan): {$answer}

Format output: "{$studentName}, [satu kalimat feedback konstruktif dan memotivasi]"

⚠️ Jawab HANYA satu kalimat langsung. Tidak perlu pembukaan, penutup, atau penjelasan.
PROMPT;

            $result = $this->gemini->generate($prompt, 'feedback_mass');

            $feedback = $result['success']
                ? trim($result['text'] ?? '')
                : 'Terus semangat belajar! 💪';

            $results[] = [
                'student_id' => $sub->student_id,
                'name'       => $studentName,
                'score'      => $score,
                'feedback'   => $feedback,
            ];

            // Simpan ke DB agar muncul di dashboard siswa
            AiFeedback::create([
                'tenant_id'     => $user->tenant_id,
                'student_id'    => $sub->student_id,
                'assignment_id' => $assignment->id,
                'teacher_id'    => $user->id,
                'message'       => $feedback,
            ]);

            if ($i < $total - 1) {
                usleep(300_000);
            }
        }

        return response()->json([
            'success' => true,
            'data'    => $results,
            'total'   => $total,
        ]);
    }
}
