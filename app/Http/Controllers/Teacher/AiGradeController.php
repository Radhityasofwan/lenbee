<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AiGradeController extends Controller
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
     * AI Grading untuk satu submission (essay / short answer).
     *
     * POST /teacher/ai/grade/submission/{submission}
     */
    public function gradeSubmission(Request $request, $submissionId)
    {
        $this->requireFeature('essay_grading');
        $user = Auth::user();

        $submission = AssignmentSubmission::where('tenant_id', $user->tenant_id)
            ->with(['assignment', 'student'])
            ->findOrFail($submissionId);

        // Pastikan tugas ini milik guru
        $assignment = $submission->assignment;
        if ($assignment->teacher_id !== $user->id) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        // Ambil jawaban siswa sebagai teks
        $jawaban = $submission->answer_text
            ?? $submission->content
            ?? $submission->body
            ?? '';

        if (empty(trim(strip_tags($jawaban)))) {
            return response()->json([
                'success' => false,
                'error'   => 'Jawaban siswa kosong — tidak bisa dinilai.',
            ], 422);
        }

        // Ambil rubrik dari assignment
        $rubrik   = $assignment->rubric ?? '';
        $maxScore = (int) ($assignment->max_score ?? 100);

        if (empty(trim($rubrik))) {
            // Fallback: nilai tanpa rubrik, pakai instruksi umum
            $rubrik = "Nilai berdasarkan: kelengkapan jawaban, ketepatan konsep, dan kualitas argumen.";
        }

        // Bangun prompt
        $prompt = $this->buildGradingPrompt($jawaban, $rubrik, $maxScore);

        // Panggil Gemini
        $result = $this->gemini->generateJson($prompt, 'essay_grading');

        if (! $result['success']) {
            Log::error('[AI Grade] Gemini error', ['error' => $result['error']]);
            return response()->json([
                'success' => false,
                'error'   => 'Gagal menghubungi AI: ' . ($result['error'] ?? 'Unknown'),
            ], 500);
        }

        return response()->json([
            'success'  => true,
            'data'     => $result['data'],
            'model'    => $result['model'],
        ]);
    }

    /**
     * Bangun prompt untuk grading.
     */
    protected function buildGradingPrompt(string $jawaban, string $rubrik, int $maxScore): string
    {
        return <<<PROMPT
Kamu adalah asisten penilai tugas siswa yang adil dan objektif.

TUGAS:
Nilai jawaban essay siswa berdasarkan rubrik yang diberikan. Berikan skor numerik, feedback konstruktif, strengths, dan areas to improve.

RUBRIK PENILAIAN:
{$rubrik}

SKOR MAKSIMAL: {$maxScore}

JAWABAN SISWA:
{$jawaban}

INSTRUKSI OUTPUT:
Kembalikan HANYA JSON dengan struktur berikut:
{
  "score": <angka 0-{$maxScore}>,
  "max_score": {$maxScore},
  "feedback": "<2-4 kalimat feedback konstruktif dalam Bahasa Indonesia>",
  "strengths": ["<satu kekuatan>", "<opsional: kekuatan lain>"],
  "areas_to_improve": ["<satu area perbaikan>", "<opsional: area lain>"]
}

⚠️ Feedback HARUS dalam Bahasa Indonesia.
⚠️ Skor harus mencerminkan kualitas jawaban RELATIVE terhadap rubrik.
⚠️ Jangan terlalu keras, jangan terlalu lunak. Objektif dan membangun.
PROMPT;
    }

    /**
     * Bulk AI grading — nilai SEMUA submission (semua tipe soal, termasuk yang sudah dinilai).
     * POST /teacher/ai/grade/bulk/{assignment}
     */
    public function bulkGrade(Request $request, $assignmentId)
    {
        $this->requireFeature('essay_grading');
        $user       = Auth::user();
        $assignment = \App\Models\Assignment::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($assignmentId);

        $rubrik   = $assignment->rubric ?? '';
        $maxScore = (int) ($assignment->max_score ?? 100);

        // Accept optional flag: force re-grade all (default) or only ungraded
        $onlyUngraded = $request->boolean('only_ungraded', false);

        // Ambil SEMUA submission untuk tugas ini
        $submissions = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->when($onlyUngraded, fn($q) => $q->whereNull('grade'))
            ->with(['student', 'answers.question'])
            ->get();

        if ($submissions->isEmpty()) {
            return response()->json(['success' => false, 'error' => 'Tidak ada submission untuk tugas ini.']);
        }

        $totalGraded   = 0;
        $totalReviewed = 0;
        foreach ($submissions as $sub) {
            // Kumpulkan semua jawaban dari submission ini
            $answers = $sub->answers ?? collect();
            if ($answers->isEmpty()) continue;

            $essayParts = [];
            $allAnswersText = [];
            $totalObjectiveScore = 0;
            $objectiveCount = 0;

            foreach ($answers as $ans) {
                $q = $ans->question;
                $qType = strtolower($q->type ?? '');
                $answerText = $ans->answer_text ?? $ans->content ?? '';
                $answerText = strip_tags(trim($answerText));

                if (in_array($qType, ['essay', 'short_answer'])) {
                    $essayParts[] = "Soal: {$q->question_text}\nJawaban: {$answerText}";
                } elseif (in_array($qType, ['multiple_choice', 'true_false', 'matching'])) {
                    $allAnswersText[] = "Soal: {$q->question_text}\nJawaban: {$answerText}";
                    // Auto-calculate objective score
                    $isCorrect = false;
                    if ($qType === 'multiple_choice') {
                        $selected = $ans->selected_option_ids ?? [];
                        $correct  = $q->options()->where('is_correct', true)->pluck('id')->all();
                        sort($selected); sort($correct);
                        $isCorrect = $selected == $correct;
                    } elseif ($qType === 'true_false') {
                        $isCorrect = strtolower($answerText) === strtolower($q->correct_answer ?? '');
                    }
                    if ($isCorrect) { $totalObjectiveScore++; $objectiveCount++; }
                    else $objectiveCount++;
                } else {
                    $allAnswersText[] = "Soal ({$qType}): {$q->question_text}\nJawaban: {$answerText}";
                }
            }

            // 1) Grade essay/short answer via AI
            if (!empty($essayParts)) {
                $jawaban = implode("\n\n---\n\n", $essayParts);
                $prompt = $this->buildGradingPrompt($jawaban, $rubrik ?: 'Nilai berdasarkan kelengkapan dan ketepatan jawaban.', $maxScore);
                $result = $this->gemini->generateJson($prompt, 'essay_grading');

                if ($result['success']) {
                    $score = (int) ($result['data']['score'] ?? 0);
                    $sub->grade($score);
                    $totalGraded++;
                    usleep(300_000);
                }
            }

            // 2) Review ALL answers with AI feedback
            if (!empty($allAnswersText)) {
                $combined = implode("\n\n---\n\n", $allAnswersText);
                $reviewPrompt = $this->buildReviewPrompt($combined, $objectiveCount > 0 ? $totalObjectiveScore : null, $objectiveCount);
                $reviewResult = $this->gemini->generateJson($reviewPrompt, 'essay_grading');

                if ($reviewResult['success']) {
                    // Store AI review as note/feedback on submission
                    $feedback = $reviewResult['data']['overall_feedback'] ?? '';
                    if ($feedback && method_exists($sub, 'update')) {
                        $currentGrade = $sub->grade ?? 0;
                        $aiSuggested = (int)($reviewResult['data']['suggested_score'] ?? $currentGrade);
                        // Only update grade if higher or was 0
                        if ($aiSuggested > 0 && ($currentGrade == 0 || $aiSuggested > $currentGrade)) {
                            $sub->grade(max($currentGrade, $aiSuggested));
                        }
                    }
                    $totalReviewed++;
                    usleep(300_000);
                }
            }
        }

        return response()->json([
            'success' => true,
            'graded'  => $totalGraded,
            'reviewed'=> $totalReviewed,
            'total'   => $submissions->count(),
            'message' => "{$totalGraded} dinilai, {$totalReviewed} direview dari {$submissions->count()} submission.",
        ]);
    }

    /**
     * Build review prompt for all question types.
     */
    protected function buildReviewPrompt(string $answersText, ?int $objectiveScore, int $objectiveCount): string
    {
        $scoreInfo = '';
        if ($objectiveScore !== null && $objectiveCount > 0) {
            $scoreInfo = "Skor objektif (auto-grade): {$objectiveScore}/{$objectiveCount} benar.\n";
        }

        return <<<PROMPT
Kamu adalah asisten penilai tugas yang adil. Review SEMUA jawaban siswa berikut.

{$scoreInfo}
JAWABAN SISWA:
{$answersText}

INSTRUKSI:
Review semua jawaban. Berikan overall_feedback (2-4 kalimat Bahasa Indonesia), strengths (array), areas_to_improve (array), dan suggested_score (0-100).

OUTPUT JSON:
{"overall_feedback":"...","strengths":["..."],"areas_to_improve":["..."],"suggested_score":angka}
PROMPT;
    }


    /**
     * Cek kuota AI — baca dari Cache (sama dengan yang ditulis middleware ThrottleAiUsage).
     * GET /teacher/ai/quota?feature=question_gen
     */
    public function quota(Request $request)
    {
        $user   = Auth::user();
        $tenant = $user->tenant;
        $limits = $tenant?->settings['ai_feature_limits'] ?? [];

        // Feature key: default question_gen, bisa di-override via query param
        $feature = $request->query('feature', 'question_gen');
        $featureCfg = $limits[$feature] ?? [];

        // Default limits (konsisten dgn middleware)
        $isTeacher = method_exists($user, 'isTeacher') ? $user->isTeacher()
            : (strtolower($user->role?->value ?? $user->role ?? '') === 'teacher');
        $defaultDaily = $isTeacher ? 50 : 30;

        $limit = (int)($featureCfg['teacher_daily'] ?? $featureCfg['student_daily'] ?? $defaultDaily);

        // BACA DARI CACHE — key yang sama digunakan oleh ThrottleAiUsage middleware
        $todayKey = 'ai_usage:' . date('Y-m-d') . ':user:' . $user->id;
        $used = (int) \Illuminate\Support\Facades\Cache::get($todayKey, 0);

        $remaining = max(0, $limit - $used);

        return response()->json([
            'success'   => true,
            'remaining' => $remaining,
            'limit'     => $limit,
            'used'      => $used,
            'feature'   => $feature,
        ]);
    }
}
