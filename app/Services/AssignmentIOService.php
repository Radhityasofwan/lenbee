<?php

namespace App\Services;

use App\Exports\AssignmentQuestionsExport;
use App\Imports\AssignmentQuestionsImport;
use App\Models\Assignment;
use App\Models\AssignmentOption;
use App\Models\AssignmentQuestion;
use Dompdf\Dompdf;
use Dompdf\Options as DompdfOptions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentIOService
{
    // =========================================================
    // EXPORTS
    // =========================================================

    /**
     * Export assignment questions to Excel (.xlsx) with a re-importable layout.
     */
    public function exportExcel(Assignment $assignment): BinaryFileResponse|StreamedResponse
    {
        $assignment->loadMissing(['questions.options', 'program']);
        $titleSlug = Str::slug($assignment->title ?: 'assignment');
        $filename  = "assignment-{$assignment->id}-{$titleSlug}.xlsx";

        return Excel::download(new AssignmentQuestionsExport($assignment), $filename);
    }

    /**
     * Export assignment to Word (.docx) "paper" (human-readable, no answer key).
     */
    public function exportWord(Assignment $assignment): BinaryFileResponse
    {
        $assignment->loadMissing(['questions.options', 'program']);

        $doc = new PhpWord();
        $doc->setDefaultFontName('Poppins');
        $doc->setDefaultFontSize(11);

        $section = $doc->addSection([
            'orientation' => 'portrait',
            // margins in twips (~ 20mm = 1134 twips)
            'marginTop'    => 1134,
            'marginRight'  => 1134,
            'marginBottom' => 1134,
            'marginLeft'   => 1134,
        ]);

        // Header
        $title = $assignment->title ?: 'Tugas';
        $program = optional($assignment->program)->title ?: '';
        $section->addText($title, ['bold' => true, 'size' => 16]);
        if ($program !== '') {
            $section->addText($program, ['italic' => true, 'size' => 11]);
        }
        if ($assignment->description) {
            $section->addTextBreak(1);
            $section->addText(strip_tags((string) $assignment->description), ['size' => 10], ['spaceAfter' => 120]);
        }
        $section->addTextBreak(1);

        // Body (questions)
        $questions = $this->normalizedQuestions($assignment);

        foreach ($questions as $q) {
            $section->addText($q['number'] . '. ' . $q['prompt'], ['bold' => false, 'size' => 11], ['spaceAfter' => 60]);

            if (in_array($q['type'], ['multiple_choice', 'true_false', 'matching'], true)) {
                foreach ($q['options'] as $opt) {
                    $section->addText("    {$opt['label']}. {$opt['text']}", ['size' => 11], ['spaceAfter' => 0]);
                }
            } elseif ($q['type'] === 'short_answer') {
                $section->addText('    Jawaban singkat:', ['italic' => true, 'size' => 10]);
                $section->addTextBreak(1);
                $section->addText(str_repeat(' …………………………………………………………………………… ', 2));
            } elseif ($q['type'] === 'essay' || $q['type'] === 'file_upload') {
                $section->addText('    Ruang jawaban:', ['italic' => true, 'size' => 10]);
                $section->addTextBreak(1);
                // add several lines
                for ($i = 0; $i < 5; $i++) {
                    $section->addText(str_repeat(' __________________________________________________________ ', 1));
                }
            }

            $section->addTextBreak(1);
        }

        // Save to temp and download
        $titleSlug = Str::slug($title ?: 'tugas');
        $tmpDir    = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }
        $path = $tmpDir . "/assignment-{$assignment->id}-{$titleSlug}.docx";
        $writer = WordIOFactory::createWriter($doc, 'Word2007');
        $writer->save($path);

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Export PDF paper (no answer key) using Blade view -> Dompdf.
     *
     * @param  array{paper?:string,margin_mm?:int,with_header?:bool,with_footer?:bool}  $opts
     */
    public function exportPdfPaper(Assignment $assignment, array $opts = []): BinaryFileResponse
    {
        $assignment->loadMissing(['questions.options', 'program']);
        $html = view('pdf.assignments.paper', [
            'assignment' => $assignment,
            'questions'  => $this->normalizedQuestions($assignment),
            'opts'       => $this->normalizePdfOpts($opts),
        ])->render();

        return $this->makePdfResponse(
            $html,
            "assignment-{$assignment->id}-" . Str::slug($assignment->title ?: 'tugas') . "-paper.pdf",
            $opts
        );
    }

    /**
     * Export PDF answer key using Blade view -> Dompdf.
     *
     * @param  array{paper?:string,margin_mm?:int,with_header?:bool,with_footer?:bool}  $opts
     */
    public function exportPdfAnswerKey(Assignment $assignment, array $opts = []): BinaryFileResponse
    {
        $assignment->loadMissing(['questions.options', 'program']);
        $html = view('pdf.assignments.answer-key', [
            'assignment' => $assignment,
            'questions'  => $this->normalizedQuestions($assignment),
            'opts'       => $this->normalizePdfOpts($opts),
        ])->render();

        return $this->makePdfResponse(
            $html,
            "assignment-{$assignment->id}-" . Str::slug($assignment->title ?: 'tugas') . "-answer-key.pdf",
            $opts
        );
    }

    // =========================================================
    // IMPORTS
    // =========================================================

    /**
     * Import questions from Excel (.xlsx) into an assignment.
     *
     * @param  'append'|'update'  $mode
     * @return array{created:int,updated:int,skipped:int,errors:array<int,array{row:int,message:string}>}
     */
    public function importExcel(UploadedFile $file, ?Assignment $assignment, string $mode = 'append'): array
    {
        $mode = in_array($mode, ['append', 'update'], true) ? $mode : 'append';

        $import = new AssignmentQuestionsImport($assignment, $mode);

        Excel::import($import, $file);

        // The import class should collect summary stats internally.
        return $import->result();
    }

    // =========================================================
    // INTERNAL: PDF helper & question normalization
    // =========================================================

    /**
     * @param  array{paper?:string,margin_mm?:int,with_header?:bool,with_footer?:bool}  $opts
     * @return array{paper:string,margin_mm:int,with_header:bool,with_footer:bool}
     */
    private function normalizePdfOpts(array $opts): array
    {
        return [
            'paper'       => $opts['paper']       ?? 'A4',
            'margin_mm'   => $opts['margin_mm']   ?? 20,
            'with_header' => (bool) ($opts['with_header'] ?? true),
            'with_footer' => (bool) ($opts['with_footer'] ?? true),
        ];
    }

    /**
     * Create a Dompdf response from HTML.
     */
    private function makePdfResponse(string $html, string $filename, array $opts = []): BinaryFileResponse
    {
        $opts = $this->normalizePdfOpts($opts);

        $dompdfOptions = new DompdfOptions();
        $dompdfOptions->set('isRemoteEnabled', true);       // allow remote fonts/images (e.g., Bunny Fonts, logos)
        $dompdfOptions->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($dompdfOptions);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($opts['paper'], 'portrait');
        $dompdf->render();

        $output = $dompdf->output();

        // Write to temp file for proper download response
        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }
        $path = $tmpDir . '/' . $filename;
        file_put_contents($path, $output);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/pdf',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Normalize questions into a unified array for export (PDF/Word/Excel mapping).
     *
     * Each question:
     *  - number: 1-based index
     *  - id, type, grading, points, prompt, order
     *  - options: array of { label, text, is_correct, weight, order }
     *  - meta: settings array (mode/answers/tags/explanation, etc.)
     *
     * @return array<int, array{
     *   number:int,id:int,type:string,grading:string,points:int,prompt:string,order:int,
     *   options:array<int,array{label:string,text:string,is_correct:bool,weight:float,order:int}>,
     *   meta:array|null
     * }>
     */
    private function normalizedQuestions(Assignment $assignment): array
    {
        $questions = $assignment->questions->sortBy('order')->values();

        $out = [];
        foreach ($questions as $idx => $q) {
            /** @var AssignmentQuestion $q */
            $type     = $q->type;
            $grading  = $q->grading;
            $points   = (int) $q->points;
            $prompt   = (string) $q->prompt;
            $order    = (int) $q->order;
            $settings = $q->settings ?? null;

            $options = [];
            if (in_array($type, ['multiple_choice', 'true_false', 'matching'], true)) {
                $options = $this->normalizedOptions($q);
            }

            // short_answer/essay/file_upload may include hints in meta
            $out[] = [
                'number'  => $idx + 1,
                'id'      => (int) $q->id,
                'type'    => $type,
                'grading' => $grading,
                'points'  => $points,
                'prompt'  => $prompt,
                'order'   => $order,
                'options' => $options,
                'meta'    => $settings ?: null,
            ];
        }

        return $out;
        }

    /**
     * Normalize options (ensures labels A/B/C..., booleans, weights).
     *
     * @return array<int, array{label:string,text:string,is_correct:bool,weight:float,order:int}>
     */
    private function normalizedOptions(AssignmentQuestion $q): array
    {
        $type = $q->type;
        $opts = $q->options ? $q->options->sortBy('order')->values() : collect();

        // For true_false, ensure options exist and are True/False
        if ($type === 'true_false' && $opts->isEmpty()) {
            $opts = collect([
                new AssignmentOption(['label' => 'A', 'text' => 'True',  'is_correct' => false, 'weight' => 1, 'order' => 1]),
                new AssignmentOption(['label' => 'B', 'text' => 'False', 'is_correct' => false, 'weight' => 1, 'order' => 2]),
            ]);
        }

        $result = [];
        foreach ($opts as $i => $opt) {
            $label = $opt->label ?: $this->letterFromIndex($i);
            $result[] = [
                'label'      => (string) $label,
                'text'       => (string) $opt->text,
                'is_correct' => (bool) $opt->is_correct,
                'weight'     => is_null($opt->weight) ? 1.0 : (float) $opt->weight,
                'order'      => (int) ($opt->order ?? ($i + 1)),
            ];
        }
        return $result;
    }

    /**
     * Convert 0-based index to alphabet label (A, B, C, ... Z, AA, AB, ...)
     */
    private function letterFromIndex(int $i): string
    {
        // Excel-like column letters
        $letters = '';
        $i2 = $i;
        do {
            $letters = chr(65 + ($i2 % 26)) . $letters;
            $i2 = intdiv($i2, 26) - 1;
        } while ($i2 >= 0);
        return $letters;
    }
}
