<?php

namespace App\Services;

use App\Models\AssignmentSubmission;
use App\Models\AssignmentAnswer;
use App\Models\Score;
use Illuminate\Support\Facades\Schema;

class AssignmentGrader
{
    /**
     * Grade one submission:
     * - Auto-grade soal dengan grading=auto (mcq/true_false/short_answer/matching)
     * - Simpan skor per-pertanyaan (answers.score) jika kolomnya ada
     * - Hitung total 0..100
     * - Jika SEMUA soal bisa auto-grade => ubah status menjadi 'graded' (langsung final)
     * - Jika ADA soal manual => simpan nilai parsial, status dibiarkan (biasanya 'submitted')
     */
    public function grade(AssignmentSubmission $submission): void
    {
        $submission->load([
            'assignment.questions.options',      // butuh points, type, grading, settings, options
            'answers',                            // existing answers per question
            'student',
        ]);

        $questions = $submission->assignment?->questions ?? collect();
        if ($questions->isEmpty()) {
            // tidak ada soal → biarkan menunggu penilaian manual
            return;
        }

        $totalPoints   = 0.0;
        $earnedPoints  = 0.0;
        $hasManualPart = false;

        // apakah table answers punya kolom 'score'?
        $answersHaveScoreCol = \App\Support\SchemaCache::hasColumn((new AssignmentAnswer)->getTable(), 'score');

        $answersByQ = $submission->answers->keyBy('question_id');

        foreach ($questions as $q) {
            $points = (float) ($q->points ?? 1); // default 1 poin jika kolom points tidak ada
            $totalPoints += $points;

            /** @var AssignmentAnswer|null $ans */
            $ans = $answersByQ->get($q->id);
            if (! $ans) {
                // belum ada jawaban → anggap 0 untuk perhitungan, dan tetap manual jika grading manual
                if (($q->grading ?? 'auto') !== 'auto') $hasManualPart = true;
                continue;
            }

            $score = null; // nilai poin untuk soal ini (0..points)

            if (($q->grading ?? 'auto') === 'auto') {
                switch ($q->type) {
                    case 'multiple_choice':
                    case 'true_false':
                        $score = $this->scoreMCQ($points, $q->options?->all() ?? [], $ans);
                        break;

                    case 'short_answer':
                        $settings = (array) ($q->settings ?? []);
                        // fallback kalau ada kolom correct_answer_text
                        if (!isset($settings['answers']) && !empty($q->correct_answer_text ?? '')) {
                            $settings['mode']    = $settings['mode'] ?? 'exact';
                            $settings['answers'] = [$q->correct_answer_text];
                        }
                        $score = $this->scoreShort($points, $settings, (string)($ans->answer_text ?? ''));
                        break;

                    case 'matching':
                        $score = $this->scoreMatching($points, (array)($q->settings ?? []), (array)($ans->selected_option_ids ?? []));
                        break;

                    // tipe lain (essay, file_upload) tidak auto
                    default:
                        $hasManualPart = true;
                }
            } else {
                // manual
                $hasManualPart = true;
            }

            if ($score !== null) {
                $earnedPoints += (float) $score;

                if ($answersHaveScoreCol) {
                    $ans->score = $score;
                    $ans->save();
                }
            }
        }

        // Hitung nilai akhir (0..100)
        $percent = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : null;

        // Simpan nilai ke submission
        if ($percent !== null) {
            // kalau ada bagian manual: simpan nilai parsial tetapi BIARKAN status 'submitted'
            // kalau semua auto: langsung graded
            if ($hasManualPart) {
                $submission->grade = $percent;
                $submission->save();

                $this->upsertScore($submission, $percent, 'Auto-partial (menunggu penilaian manual)');
            } else {
                // gunakan method grade() pada model agar multi-tenant & scores sinkron
                $submission->grade($percent, 'Auto-graded');
            }
        }
    }

    /**
     * Multiple Choice / True False
     * - Mendukung single maupun multi-correct
     * - Partial credit berdasarkan weight untuk opsi benar; penalti ringan untuk salah
     */
    private function scoreMCQ(int|float $points, array $options, AssignmentAnswer $ans): float
    {
        $selected = collect($ans->selected_option_ids ?? []);
        if (!is_array($ans->selected_option_ids) && $ans->selected_option_ids !== null) {
            $selected = collect([$ans->selected_option_ids]); // bila datang scalar
        }

        $opts        = collect($options);
        $correct     = $opts->where('is_correct', true);
        $correctIds  = $correct->pluck('id')->map(fn($v)=>(int)$v)->sort()->values();
        $selectedIds = $selected->map(fn($v)=>(int)$v)->sort()->values();

        // full score jika exact set
        if ($selectedIds->all() === $correctIds->all()) {
            return (float) $points;
        }

        // partial credit: proporsi weight benar yang dipilih, minus penalti untuk salah
        $maxWeight = (float) max(1, (float) $correct->sum('weight'));
        $score = 0.0;

        foreach ($opts as $opt) {
            $isChosen = $selectedIds->contains((int) ($opt->id ?? 0));
            if (!empty($opt->is_correct) && $isChosen) {
                $w = (float) ($opt->weight ?? 1);
                $score += $points * ($w / $maxWeight);
            } elseif (empty($opt->is_correct) && $isChosen) {
                // penalti opsional: 25% dari satu porsi benar dibagi jumlah opsi (ringan)
                $score -= $points * 0.25 * (1.0 / max(1.0, $opts->count()));
            }
        }

        return max(0.0, round($score, 2));
    }

    /**
     * Short Answer
     * settings:
     *   - mode: exact|contains|regex (default: exact)
     *   - answers: array of acceptable answers (string / regex pattern)
     */
    private function scoreShort(int|float $points, array $settings, string $text): float
    {
        $mode    = ($settings['mode'] ?? 'exact') ?: 'exact';
        $answers = collect($settings['answers'] ?? [])->filter()->values();

        $normText    = $this->normalize($text);
        $normAnswers = $answers->map(fn($a) => $this->normalize((string) $a));

        $ok = false;

        if ($mode === 'exact') {
            $ok = $normAnswers->contains($normText);

        } elseif ($mode === 'contains') {
            $ok = $normAnswers->some(fn($needle) => str_contains($normText, $needle));

        } elseif ($mode === 'regex') {
            foreach ($answers as $patternRaw) {
                $pattern = (string) $patternRaw;
                if (@preg_match($pattern, (string) $text)) { $ok = true; break; }
            }
        }

        return $ok ? (float) $points : 0.0;
    }

    /**
     * Matching
     * settings:
     *   - pairs: array of ["left" => <id_left>, "right" => <id_right>] sebagai kebenaran
     * answer:
     *   - selected_option_ids: array of {"left":<id_left>, "right":<id_right>}
     * Skor = (benar / total) * points
     */
    private function scoreMatching(int|float $points, array $settings, array $selectedPairs): float
    {
        $correctPairs = collect($settings['pairs'] ?? []);
        $total = max(1, $correctPairs->count());
        if ($total === 0) return 0.0;

        $correctSet  = $correctPairs->map(fn($p) => ((int)($p['left'] ?? 0)).':'.((int)($p['right'] ?? 0)))->toArray();
        $selectedSet = collect($selectedPairs)->map(fn($p) => ((int)($p['left'] ?? 0)).':'.((int)($p['right'] ?? 0)))->toArray();

        $correctCount = 0;
        foreach ($selectedSet as $pair) {
            if (in_array($pair, $correctSet, true)) $correctCount++;
        }

        $ratio = $correctCount / $total;
        return round($points * $ratio, 2);
    }

    /**
     * Normalize string untuk perbandingan jawaban pendek:
     * - lowercase, trim, collapse whitespace
     */
    private function normalize(?string $text): string
    {
        $text = (string) $text;
        $text = trim(mb_strtolower($text));
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text; // collapse whitespace
        return $text;
    }

    /**
     * Upsert ke tabel scores (multi-tenant aware) TANPA mengubah status submission.
     */
    private function upsertScore(AssignmentSubmission $submission, float $percent, ?string $notes = null): void
    {
        $submission->loadMissing('assignment', 'student');

        $tenantId  = $submission->assignment->tenant_id ?? $submission->student->tenant_id ?? null;
        $programId = $submission->assignment->program_id ?? null;

        $attrs = [
            'score' => $percent,
            'notes' => $notes,
        ];
        if ($tenantId !== null)  $attrs['tenant_id']  = $tenantId;
        if ($programId !== null) $attrs['program_id'] = $programId;

        Score::updateOrCreate(
            ['student_id' => $submission->student_id, 'assignment_id' => $submission->assignment_id],
            $attrs
        );
    }
}
