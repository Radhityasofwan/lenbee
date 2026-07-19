<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialQuestion;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AiQuestionController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    /** Gate: check if AI feature is enabled for tenant */
    private function requireFeature(string $feature): void
    {
        $tenant = Auth::user()?->tenant;
        $enabled = $tenant?->settings['ai_features_enabled'] ?? [];
        if (!in_array($feature, $enabled)) {
            abort(403, 'Fitur AI ini dinonaktifkan oleh admin. Hubungi admin untuk mengaktifkan.');
        }
    }

    /**
     * Generate soal dari topik/materi.
     *
     * POST /teacher/ai/generate-questions
     */
    public function generate(Request $request)
    {
        $this->requireFeature('question_gen');
        $user = Auth::user();

        $validated = $request->validate([
            'topic'      => ['required', 'string', 'max:5000'],
            'count'      => ['integer', 'min:1', 'max:20'],
            'type'       => ['required', 'string', 'in:multiple_choice,true_false,short_answer,essay,matching,mixed'],
            'level'      => ['nullable', 'string', 'in:basic,intermediate,advance'],
        ]);

        $topic  = $validated['topic'];
        $count  = (int) ($validated['count'] ?? 5);
        $type   = $validated['type'];
        $level  = $validated['level'] ?? 'intermediate';

        $prompt = $this->buildQuestionPrompt($topic, $count, $type, $level);

        $result = $this->gemini->generateJson($prompt, 'question_gen');

        if (! $result['success']) {
            Log::error('[AI Questions] Gemini error', ['error' => $result['error']]);
            return response()->json([
                'success' => false,
                'error'   => 'Gagal generate soal: ' . ($result['error'] ?? 'Unknown error'),
            ], 500);
        }

        return response()->json([
            'success'  => true,
            'data'     => $result['data'],
            'model'    => $result['model'],
        ]);
    }

    /**
     * Save AI-generated questions to a material.
     * POST /teacher/materials/{material}/questions/save
     */
    public function saveQuestions(Request $request, Material $material)
    {
        $user = Auth::user();
        abort_unless($material->tenant_id === $user->tenant_id, 403);

        $validated = $request->validate([
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question_text' => ['nullable', 'string'],
            'questions.*.question' => ['nullable', 'string'],
            'questions.*.options' => ['required', 'array', 'min:2'],
            'questions.*.correct_index' => ['nullable', 'integer', 'min:0'],
            'questions.*.correct_answer' => ['nullable', 'string'],
        ]);

        MaterialQuestion::where('material_id', $material->id)->delete();

        foreach ($validated['questions'] as $i => $q) {
            // Accept both field name formats (question_text OR question)
            $questionText = !empty($q['question_text']) ? $q['question_text'] : (!empty($q['question']) ? $q['question'] : 'Soal #' . ($i+1));

            // Normalize options: strip prefix if present, then re-add proper prefix
            $options = array_map(function($opt, $idx) {
                $cleaned = preg_replace('/^[A-E]\.\s*/i', '', trim((string)$opt));
                return chr(65 + $idx) . '. ' . $cleaned;
            }, $q['options'], array_keys($q['options']));

            // Determine correct key from either correct_index (int) or correct_answer (string)
            $correctIndex = isset($q['correct_index']) ? (int)$q['correct_index'] : null;
            if ($correctIndex === null && !empty($q['correct_answer'])) {
                $answer = strtoupper(trim((string)$q['correct_answer']));
                // Match by letter first
                foreach ($options as $oi => $opt) {
                    $optLetter = strtoupper(substr(trim($opt), 0, 1));
                    if ($optLetter === $answer || (strlen($answer) === 1 && $oi === ord($answer) - 65)) {
                        $correctIndex = $oi; break;
                    }
                }
            }
            $correctIndex = max(0, min(count($options)-1, (int)($correctIndex ?? 0)));
            $correctKey = chr(65 + $correctIndex);

            MaterialQuestion::create([
                'material_id' => $material->id,
                'question'    => $q['question_text'],
                'options'     => $options,
                'correct_key' => $correctKey,
                'order'       => $i + 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'count'   => count($validated['questions']),
            'message' => count($validated['questions']) . ' soal disimpan!',
        ]);
    }

    /**
     * Get existing questions for a material.
     * GET /teacher/materials/{material}/questions
     */
    public function getQuestions(Material $material)
    {
        $user = Auth::user();
        abort_unless($material->tenant_id === $user->tenant_id, 403);

        $questions = MaterialQuestion::where('material_id', $material->id)
            ->orderBy('order')->get();

        return response()->json([
            'questions' => $questions->map(fn($q) => [
                'id' => $q->id,
                'question' => $q->question,
                'options' => $q->options,
                'correct_key' => $q->correct_key,
            ]),
            'count' => $questions->count(),
        ]);
    }

    /**
     * Update a single question.
     * PUT /teacher/ai/questions/{question}
     */
    public function updateQuestion(Request $request, MaterialQuestion $question)
    {
        $user = Auth::user();
        $material = Material::findOrFail($question->material_id);
        abort_unless($material->tenant_id === $user->tenant_id, 403);

        $data = $request->validate([
            'question_text' => ['required', 'string'],
            'options' => ['required', 'array', 'min:2'],
            'correct_index' => ['required', 'integer', 'min:0'],
        ]);

        $options = array_map(function($opt, $idx) {
            $cleaned = preg_replace('/^[A-E]\.\s*/i', '', trim((string)$opt));
            return chr(65 + $idx) . '. ' . $cleaned;
        }, $data['options'], array_keys($data['options']));

        $question->update([
            'question' => $data['question_text'],
            'options' => $options,
            'correct_key' => chr(65 + max(0, min(count($options)-1, (int)$data['correct_index']))),
        ]);

        return response()->json(['success' => true, 'message' => 'Soal diperbarui!']);
    }

    /**
     * Delete a single question.
     * DELETE /teacher/ai/questions/{question}
     */
    public function deleteQuestion(Request $request, MaterialQuestion $question)
    {
        $user = Auth::user();
        $material = Material::findOrFail($question->material_id);
        abort_unless($material->tenant_id === $user->tenant_id, 403);

        $question->delete();
        return response()->json(['success' => true, 'message' => 'Soal dihapus!']);
    }

    /**
     * Build prompt untuk question generation.
     */
    protected function buildQuestionPrompt(string $topic, int $count, string $type, string $level): string
    {
        $levelLabel = match ($level) {
            'basic'        => 'dasar (pemahaman konsep sederhana)',
            'intermediate' => 'menengah (analisis dan aplikasi)',
            'advance'      => 'lanjut (sintesis dan evaluasi)',
            default        => 'menengah',
        };

        $typeInstruction = match ($type) {
            'multiple_choice' => "Semua soal harus pilihan ganda dengan 4 opsi (A-D). Setiap soal punya: question_text, options (array 4 string), correct_answer (index 0-3), explanation, points.",
            'true_false'      => "Semua soal harus benar/salah. Setiap soal punya: question_text, correct_answer (true/false), explanation, points.",
            'short_answer'    => "Semua soal harus isian singkat. Setiap soal punya: question_text, model_answer (jawaban referensi), keywords (array kata kunci), points.",
            'essay'           => "Semua soal harus essay. Setiap soal punya: question_text, rubric (2-3 kalimat kriteria penilaian), max_points.",
            'matching'        => "Semua soal harus menjodohkan. Setiap soal punya: question_text (instruksi), pairs (array of {left, right}), points.",
            'mixed'           => "Campur tipe soal: pilihan ganda, benar/salah, isian singkat, dan essay secara proporsional.",
            default           => "Pilihan ganda dengan 4 opsi.",
        };

        return <<<PROMPT
Kamu adalah asisten pembuat soal ujian profesional untuk guru di Indonesia.

TUGAS:
Buatkan {$count} soal tentang topik berikut. {$typeInstruction}

TOPIK: {$topic}
LEVEL: {$levelLabel}
JUMLAH SOAL: {$count}
BAHASA: Indonesia

INSTRUKSI OUTPUT:
Kembalikan HANYA JSON dengan struktur:
{
  "questions": [
    {
      "type": "<multiple_choice|true_false|short_answer|essay|matching>",
      "question_text": "<teks pertanyaan>",
      ...field spesifik per tipe soal,
      "points": <angka>,
      "explanation": "<penjelasan singkat jawaban>"
    }
  ],
  "metadata": {
    "topic": "{$topic}",
    "level": "{$level}",
    "count": {$count},
    "generated_at": "<timestamp>"
  }
}

⚠️ Soal harus sesuai dengan level {$levelLabel}.
⚠️ Soal harus jelas, tidak ambigu, dan bebas dari bias.
⚠️ Untuk pilihan ganda, semua opsi harus masuk akal.
⚠️ Explanation harus edukatif — jelaskan MENGAPA jawaban itu benar.
⚠️ Gunakan Bahasa Indonesia yang baik dan benar.
PROMPT;
    }
}
