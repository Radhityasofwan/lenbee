<?php

namespace App\Imports;

use App\Models\Assignment;
use App\Models\AssignmentQuestion;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AssignmentQuestionsImport implements ToCollection, WithHeadingRow
{
    private int $created = 0;
    private int $updated = 0;
    private int $skipped = 0;
    /** @var array<int, array{row:int,message:string}> */
    private array $errors = [];

    /**
     * @param  'append'|'update'  $mode
     */
    public function __construct(
        private ?Assignment $assignment,
        private string $mode = 'append'
    ) {
        $this->mode = in_array($mode, ['append','update'], true) ? $mode : 'append';
    }

    public function headingRow(): int
    {
        return 1;
    }

    /**
     * @return array{created:int,updated:int,skipped:int,errors:array<int,array{row:int,message:string}>}
     */
    public function result(): array
    {
        return [
            'created' => $this->created,
            'updated' => $this->updated,
            'skipped' => $this->skipped,
            'errors'  => $this->errors,
        ];
    }

    public function collection(Collection $rows)
    {
        if (!$this->assignment) {
            // For now we require an assignment target (append/update).
            $this->errors[] = ['row' => 1, 'message' => 'Target assignment is required.'];
            return;
        }

        // Start order baseline
        $nextOrder = (int) (($this->assignment->questions()->max('order')) ?? 0) + 1;

        // Heading row is 1 → data rows start from 2
        $rowIndex = 1;

        foreach ($rows as $row) {
            $rowIndex++;

            try {
                $data = $this->sanitizeRow($row);

                // Validation (minimum)
                $this->validateRow($data, $rowIndex);

                // Determine order
                $order = (int) ($data['order'] ?? 0);
                if ($order <= 0) {
                    $order = $nextOrder++;
                }

                if ($this->mode === 'update' && !empty($data['question_id'])) {
                    $this->updateQuestion((int) $data['question_id'], $data, $order);
                } else {
                    $this->createQuestion($data, $order);
                }
            } catch (\Throwable $e) {
                $this->skipped++;
                $this->errors[] = ['row' => $rowIndex, 'message' => $e->getMessage()];
            }
        }
    }

    /**
     * Normalize & sanitize row input
     */
    private function sanitizeRow(Collection|array $row): array
    {
        $r = is_array($row) ? $row : $row->toArray();
        // normalize keys to snake (excel already heading row)
        $map = fn($k) => is_string($k) ? strtolower(trim($k)) : $k;
        $norm = [];
        foreach ($r as $k => $v) {
            $norm[$map($k)] = is_string($v) ? trim($v) : $v;
        }
        return $norm;
    }

    /**
     * Throw ValidationException on fail (minimal rules)
     */
    private function validateRow(array $d, int $rowIndex): void
    {
        $type    = strtolower((string) ($d['type'] ?? ''));
        $grading = strtolower((string) ($d['grading'] ?? ''));
        $points  = (int) ($d['points'] ?? 0);
        $prompt  = (string) ($d['prompt'] ?? '');

        $allowedTypes   = ['multiple_choice','true_false','short_answer','essay','file_upload','matching'];
        $allowedGrading = ['auto','manual'];

        if (!in_array($type, $allowedTypes, true)) {
            throw new ValidationException(null, "Row {$rowIndex}: invalid type '{$type}'.");
        }
        if (!in_array($grading, $allowedGrading, true)) {
            throw new ValidationException(null, "Row {$rowIndex}: invalid grading '{$grading}'.");
        }
        if ($points < 1) {
            throw new ValidationException(null, "Row {$rowIndex}: points must be >= 1.");
        }
        if ($prompt === '') {
            throw new ValidationException(null, "Row {$rowIndex}: prompt is required.");
        }

        // MCQ minimal: at least 2 non-empty options when type=multiple_choice (we'll still allow empty; service will prune)
    }

    private function createQuestion(array $d, int $order): void
    {
        DB::transaction(function () use ($d, $order) {
            $q = $this->assignment->questions()->create([
                'type'     => (string) strtolower($d['type']),
                'grading'  => (string) strtolower($d['grading']),
                'prompt'   => (string) $d['prompt'],
                'points'   => (int) $d['points'],
                'order'    => $order,
                'settings' => $this->buildSettings($d),
            ]);

            $opts = $this->buildOptions($d);
            foreach ($opts as $i => $opt) {
                $q->options()->create([
                    'label'      => $opt['label'] ?? null,
                    'text'       => $opt['text'],
                    'is_correct' => (bool) ($opt['is_correct'] ?? false),
                    'weight'     => $opt['weight'] ?? 1,
                    'order'      => $i + 1,
                ]);
            }

            $this->created++;
        });
    }

    private function updateQuestion(int $questionId, array $d, int $order): void
    {
        $q = $this->assignment->questions()->where('id', $questionId)->first();
        if (!$q) {
            // cannot update non-owned question; fallback create
            $this->createQuestion($d, $order);
            return;
        }

        DB::transaction(function () use ($q, $d, $order) {
            $q->update([
                'type'     => (string) strtolower($d['type']),
                'grading'  => (string) strtolower($d['grading']),
                'prompt'   => (string) $d['prompt'],
                'points'   => (int) $d['points'],
                'order'    => $order,
                'settings' => $this->buildSettings($d),
            ]);

            // Replace options where relevant
            if (!in_array($q->type, ['essay','file_upload','short_answer'], true)) {
                $q->options()->delete();
                $opts = $this->buildOptions($d);
                foreach ($opts as $i => $opt) {
                    $q->options()->create([
                        'label'      => $opt['label'] ?? null,
                        'text'       => $opt['text'],
                        'is_correct' => (bool) ($opt['is_correct'] ?? false),
                        'weight'     => $opt['weight'] ?? 1,
                        'order'      => $i + 1,
                    ]);
                }
            } else {
                // ensure no options for non-option types
                $q->options()->delete();
            }

            $this->updated++;
        });
    }

    /**
     * Build settings array from row
     */
    private function buildSettings(array $d): ?array
    {
        $type = strtolower((string) ($d['type'] ?? ''));

        if ($type === 'short_answer') {
            $mode = strtolower((string) ($d['short_answer_mode'] ?? 'exact'));
            if (!in_array($mode, ['exact','contains','regex'], true)) {
                $mode = 'exact';
            }
            $keys = array_filter(array_map('trim', explode(';', (string) ($d['short_answer_keys'] ?? ''))));
            return [
                'mode'    => $mode,
                'answers' => array_values($keys),
            ];
        }

        if ($type === 'matching') {
            // Allow raw JSON passthrough for complex pairs
            $json = (string) ($d['settings_json'] ?? '');
            if ($json !== '') {
                $decoded = json_decode($json, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }
            }
            return null;
        }

        // Explanation/Tags (generic extras)
        $explanation = (string) ($d['explanation'] ?? '');
        $tags = array_filter(array_map('trim', explode(';', (string) ($d['tags'] ?? ''))));
        $result = [];
        if ($explanation !== '') $result['explanation'] = $explanation;
        if (!empty($tags)) $result['tags'] = array_values($tags);

        return !empty($result) ? $result : null;
    }

    /**
     * Build options array for MCQ/TF/Matching
     *
     * @return array<int, array{label?:string,text:string,is_correct?:bool,weight?:float}>
     */
    private function buildOptions(array $d): array
    {
        $type = strtolower((string) ($d['type'] ?? ''));

        if ($type === 'true_false') {
            $ans = strtoupper((string) ($d['true_false_answer'] ?? ''));
            $trueCorrect  = $ans === 'TRUE';
            $falseCorrect = $ans === 'FALSE';

            return [
                ['label' => 'A', 'text' => 'True',  'is_correct' => $trueCorrect,  'weight' => 1],
                ['label' => 'B', 'text' => 'False', 'is_correct' => $falseCorrect, 'weight' => 1],
            ];
        }

        if ($type === 'multiple_choice') {
            $texts = [
                'A' => (string) ($d['option_a'] ?? ''),
                'B' => (string) ($d['option_b'] ?? ''),
                'C' => (string) ($d['option_c'] ?? ''),
                'D' => (string) ($d['option_d'] ?? ''),
                'E' => (string) ($d['option_e'] ?? ''),
            ];
            $weights = [
                'A' => (string) ($d['option_a_weight'] ?? '1'),
                'B' => (string) ($d['option_b_weight'] ?? '1'),
                'C' => (string) ($d['option_c_weight'] ?? '1'),
                'D' => (string) ($d['option_d_weight'] ?? '1'),
                'E' => (string) ($d['option_e_weight'] ?? '1'),
            ];
            $correct = strtoupper((string) ($d['correct_option'] ?? ''));

            $out = [];
            $order = 1;
            foreach (['A','B','C','D','E'] as $L) {
                $txt = trim($texts[$L]);
                if ($txt === '') continue;

                $w = (float) (is_numeric($weights[$L]) ? $weights[$L] : 1);
                $out[] = [
                    'label'      => $L,
                    'text'       => $txt,
                    'is_correct' => ($correct === $L),
                    'weight'     => $w,
                ];
                $order++;
            }
            return $out;
        }

        if ($type === 'matching') {
            // Expect options in settings_json for now; no standard columns
            return [];
        }

        // essay, file_upload, short_answer => no options
        return [];
    }
}
