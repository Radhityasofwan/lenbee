<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentQuestion;
use App\Models\AssignmentOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use Dompdf\Dompdf;
use Dompdf\Options;

class AssignmentImportExportController extends Controller
{
    // =========================================================
    // ===============            EXPORT           =============
    // =========================================================

    public function exportExcel(Assignment $assignment)
    {
        $this->authorize('export', $assignment);
        if (!class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            return redirect()
                ->route('teacher.assignments.builder', $assignment->id)
                ->with('status', 'Paket phpoffice/phpspreadsheet belum terpasang. Jalankan: composer require phpoffice/phpspreadsheet');
        }

        $assignment->load(['questions.options', 'program']);
        [$questions] = $this->transformForExport($assignment);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Questions');

        // Header (format generik)
        $headers = [
            'A1' => 'question_id',
            'B1' => 'type',
            'C1' => 'grading',
            'D1' => 'points',
            'E1' => 'prompt',
            'F1' => 'options_json',
            'G1' => 'settings_json',
            'H1' => 'order'
        ];
        foreach ($headers as $cell => $label) {
            $sheet->setCellValue($cell, $label);
        }

        // Rows
        $r = 2;
        foreach ($questions as $q) {
            $sheet->setCellValue("A{$r}", $q['id']);
            $sheet->setCellValue("B{$r}", $q['type']);
            $sheet->setCellValue("C{$r}", $q['grading']);
            $sheet->setCellValue("D{$r}", $q['points']);
            $sheet->setCellValue("E{$r}", $q['prompt']);
            $sheet->setCellValue("F{$r}", json_encode($q['options'], JSON_UNESCAPED_UNICODE));
            $sheet->setCellValue("G{$r}", json_encode($q['meta'], JSON_UNESCAPED_UNICODE));
            $sheet->setCellValue("H{$r}", $q['order']);
            $r++;
        }

        foreach (range('A','H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = $this->safeFilename("{$assignment->title}_questions.xlsx");

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ]);
    }

    public function exportWord(Assignment $assignment)
    {
        $this->authorize('export', $assignment);
        if (!class_exists(\PhpOffice\PhpWord\PhpWord::class)) {
            return redirect()
                ->route('teacher.assignments.builder', $assignment->id)
                ->with('status', 'Paket phpoffice/phpword belum terpasang. Jalankan: composer require phpoffice/phpword');
        }

        $assignment->load(['questions.options', 'program']);
        [$questions] = $this->transformForExport($assignment);

        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();

        $section->addTitle($assignment->title ?? 'Tugas', 1);
        if ($assignment->program) {
            $section->addText('Program: '.$assignment->program->title, ['size'=>10, 'color'=>'555555']);
        }
        if ($assignment->description) {
            $section->addText(strip_tags((string)$assignment->description), ['size'=>10, 'color'=>'666666']);
        }
        $section->addTextBreak(1);

        foreach ($questions as $q) {
            $section->addText($q['number'].'. '.$q['prompt'], ['bold'=>true]);
            if (in_array($q['type'], ['multiple_choice','true_false','matching'])) {
                foreach ($q['options'] as $opt) {
                    $label = ($opt['label'] ?? '').($opt['label'] ? '. ' : '');
                    $section->addListItem($label . $opt['text'], 0);
                }
            } elseif ($q['type'] === 'short_answer') {
                $section->addText('Jawaban singkat: ____________');
                $section->addText(' ');
            } elseif (in_array($q['type'], ['essay','file_upload'])) {
                $section->addText(str_repeat('_', 80));
                $section->addText(str_repeat('_', 80));
                $section->addText(str_repeat('_', 80));
            }
            $section->addText('Poin: '.$q['points'], ['size'=>9, 'color'=>'555555']);
            $section->addTextBreak(1);
        }

        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $filename = $this->safeFilename("{$assignment->title}_questions.docx");

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ]);
    }

    public function exportPdf(Assignment $assignment)
    {
        $this->authorize('export', $assignment);
        $assignment->load(['questions.options', 'program']);

        [$questions, $opts] = $this->transformForExport($assignment);
        $html = view('pdf.assignments.paper', [
            'assignment' => $assignment,
            'questions'  => $questions,
            'opts'       => $opts,
        ])->render();

        $dompdf = $this->makeDompdf($html);
        $filename = $this->safeFilename("{$assignment->title}_naskah.pdf");

        return response()->streamDownload(function () use ($dompdf) {
            echo $dompdf->output();
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    public function exportKey(Assignment $assignment)
    {
        $this->authorize('export', $assignment);
        $assignment->load(['questions.options', 'program']);

        [$questions, $opts] = $this->transformForExport($assignment, withKey:true);
        $html = view('pdf.assignments.answer-key', [
            'assignment' => $assignment,
            'questions'  => $questions,
            'opts'       => $opts,
        ])->render();

        $dompdf = $this->makeDompdf($html);
        $filename = $this->safeFilename("{$assignment->title}_kunci.pdf");

        return response()->streamDownload(function () use ($dompdf) {
            echo $dompdf->output();
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    /** Template Excel multi-sheet (per tipe) */
public function exportTemplate(Assignment $assignment)
{
    $this->authorize('export', $assignment);

    if (!class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
        return redirect()
            ->route('teacher.assignments.builder', $assignment->id)
            ->with('status', 'Paket phpoffice/phpspreadsheet belum terpasang. Jalankan: composer require phpoffice/phpspreadsheet');
    }

    $s = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

    // helper isi sheet: header, contoh, gaya
        $fill = function (\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sh, array $headers, array $example) {
            foreach ($headers as $i => $h) {
                $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
                $sh->setCellValue($col.'1', $h);
            }
            if (!empty($example)) {
                $sh->fromArray([$example], null, 'A2');
            }
            // freeze header + autofilter + gaya ringkas
            $sh->freezePane('A2');
            $sh->setAutoFilter('A1:'.$sh->getHighestColumn().'1');
            $sh->getStyle('A1:'.$sh->getHighestColumn().'1')->getFont()->setBold(true);
            foreach (range(1, count($headers)) as $i) {
                $sh->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
            }
        };

        // Sheet 1: pakai sheet aktif bawaan → tidak ada sheet kosong tersisa
        $sh = $s->getActiveSheet();
        $sh->setTitle('Pilihan Ganda');
        $fill($sh,
            ['prompt','poin','opsi_a','opsi_b','opsi_c','opsi_d','opsi_e','opsi_f','kunci (A-F)','order'],
            ['Contoh pertanyaan pilihan ganda?','1','Opsi 1','Opsi 2','Opsi 3','Opsi 4','','','A','1']
        );

        // Sheet 2 — Benar / Salah
        $sh = $s->createSheet(); $sh->setTitle('Benar Salah');
        $fill($sh,
            ['prompt','poin','kunci (TRUE/FALSE)','order'],
            ['Bumi itu bulat.','1','TRUE','1']
        );

        // Sheet 3 — Jawaban Singkat
        $sh = $s->createSheet(); $sh->setTitle('Jawaban Singkat');
        $fill($sh,
            ['prompt','poin','mode (exact|contains|regex)','kunci_1','kunci_2','kunci_3','order'],
            ['Ibu kota Indonesia?','1','exact','Jakarta','','','1']
        );

        // Sheet 4 — Esai
        $sh = $s->createSheet(); $sh->setTitle('Esai');
        $fill($sh,
            ['prompt','poin','order'],
            ['Jelaskan proses terjadinya hujan.','10','1']
        );

        // Sheet 5 — Unggah File
        $sh = $s->createSheet(); $sh->setTitle('Unggah File');
        $fill($sh,
            ['prompt','poin','order'],
            ['Unggah laporan praktikum (PDF).','10','1']
        );

        // Sheet 6 — Menjodohkan
        $sh = $s->createSheet(); $sh->setTitle('Menjodohkan');
        $fill($sh,
            ['prompt','poin','kiri_1','kanan_1','kiri_2','kanan_2','kiri_3','kanan_3','order'],
            ['Jodohkan pasangan berikut.','3','Ibu','Mother','Ayah','Father','Kakek','Grandfather','1']
        );

        // Fokuskan kembali ke sheet pertama
        $s->setActiveSheetIndex(0);

        $writer   = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($s);
        $filename = $this->safeFilename('template_berdasarkan_tipe.xlsx');

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    /** Template Excel untuk 1 TIPE saja (sheet tunggal) */
    public function exportTemplateType(Assignment $assignment, string $type)
    {
        $this->authorize('export', $assignment);

        if (!class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            return redirect()
                ->route('teacher.assignments.builder', $assignment->id)
                ->with('status', 'Paket phpoffice/phpspreadsheet belum terpasang. Jalankan: composer require phpoffice/phpspreadsheet');
        }

        $map = [
            'multiple_choice' => [
                'title'   => 'Pilihan Ganda',
                'headers' => ['prompt','poin','opsi_a','opsi_b','opsi_c','opsi_d','opsi_e','opsi_f','kunci (A-F)','order'],
                'example' => ['Contoh pertanyaan pilihan ganda?','1','Opsi 1','Opsi 2','Opsi 3','Opsi 4','','','A','1'],
            ],
            'true_false' => [
                'title'   => 'Benar Salah',
                'headers' => ['prompt','poin','kunci (TRUE/FALSE)','order'],
                'example' => ['Bumi itu bulat.','1','TRUE','1'],
            ],
            'short_answer' => [
                'title'   => 'Jawaban Singkat',
                'headers' => ['prompt','poin','mode (exact|contains|regex)','kunci_1','kunci_2','kunci_3','order'],
                'example' => ['Ibu kota Indonesia?','1','exact','Jakarta','','','1'],
            ],
            'essay' => [
                'title'   => 'Esai',
                'headers' => ['prompt','poin','order'],
                'example' => ['Jelaskan proses terjadinya hujan.','10','1'],
            ],
            'file_upload' => [
                'title'   => 'Unggah File',
                'headers' => ['prompt','poin','order'],
                'example' => ['Unggah laporan praktikum (PDF).','10','1'],
            ],
            'matching' => [
                'title'   => 'Menjodohkan',
                'headers' => ['prompt','poin','kiri_1','kanan_1','kiri_2','kanan_2','kiri_3','kanan_3','order'],
                'example' => ['Jodohkan pasangan berikut.','3','Ibu','Mother','Ayah','Father','Kakek','Grandfather','1'],
            ],
        ];

        abort_unless(isset($map[$type]), 404);

        $cfg = $map[$type];

        $s  = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sh = $s->getActiveSheet();
        $sh->setTitle($cfg['title']);

        foreach ($cfg['headers'] as $i => $h) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
            $sh->setCellValue($col.'1', $h);
        }
        $sh->fromArray([$cfg['example']], null, 'A2');

        // header enak dilihat + freeze + autofilter
        $sh->freezePane('A2');
        $sh->setAutoFilter('A1:'.$sh->getHighestColumn().'1');
        $sh->getStyle('A1:'.$sh->getHighestColumn().'1')->getFont()->setBold(true);
        foreach (range(1, count($cfg['headers'])) as $i) {
            $sh->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }

        $writer   = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($s);
        $filename = $this->safeFilename('template_'.$type.'.xlsx');

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    // =========================================================
    // ===============             IMPORT           ============
    // =========================================================

    public function importExcel(Request $request, Assignment $assignment)
    {
        $this->authorize('import', $assignment);

        $data = $request->validate([
            'file' => ['required','file','mimes:xlsx','max:10240'],
            'mode' => ['required','in:append,update'],
        ]);

        if (!class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            return redirect()
                ->route('teacher.assignments.builder', $assignment->id)
                ->with('status', 'Paket phpoffice/phpspreadsheet belum terpasang. Jalankan: composer require phpoffice/phpspreadsheet');
        }

        $importErrors = [];
        $file = $data['file'];
        $mode = $data['mode'];

        DB::transaction(function () use ($file, $assignment, $mode, &$importErrors) {
            $wb = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());

            // Deteksi format: jika sheet berjudul 'Questions' / kolom 'type' ada -> format generik,
            // selain itu dianggap format multi-sheet (per tipe).
            $active = $wb->getActiveSheet();
            $headerRow = $this->readHeaderMap($active);

            if (isset($headerRow['type']) && isset($headerRow['prompt'])) {
                // === IMPORT FORMAT GENERIK LAMA ===
                $this->importGenericSheet($active, $assignment, $mode, $importErrors);
            } else {
                // === IMPORT FORMAT PER-TIPE (MULTI-SHEET) ===
                $this->importFromTypedSheets($wb, $assignment, $mode, $importErrors);
            }
        });

        return redirect()
            ->route('teacher.assignments.builder', $assignment->id)
            ->with('success', 'Import selesai.')
            ->with('import_errors', $importErrors);
    }

    /** Import “Paste Teks – Gaya Aiken” */
    public function importAiken(Request $request, Assignment $assignment)
    {
        $this->authorize('import', $assignment);

        $data = $request->validate([
            'aiken' => ['required','string'],
            'mode'  => ['required','in:append,replace'],
        ]);

        $text = str_replace(["\r\n", "\r"], "\n", trim($data['aiken']));
        if ($text === '') {
            return back()->with('status', 'Teks kosong.');
        }

        $blocks = preg_split("/\n\s*\n/", $text);
        $errors = [];
        $order  = (int) ($assignment->questions()->max('order') ?? 0);

        DB::transaction(function () use ($assignment, $blocks, $data, &$errors, &$order) {
            if ($data['mode'] === 'replace') {
                $assignment->questions()->delete();
                $order = 0;
            }

            foreach ($blocks as $idx => $block) {
                try {
                    $parsed = $this->parseAikenBlock($block);

                    $type     = $parsed['type'] ?? 'essay';
                    $prompt   = trim((string)($parsed['prompt'] ?? ''));
                    $points   = (int)($parsed['points'] ?? 1);
                    $grading  = in_array(($parsed['grading'] ?? ''), ['auto','manual'], true)
                                ? $parsed['grading']
                                : (in_array($type, ['essay','file_upload'], true) ? 'manual' : 'auto');
                    $settings = $this->normalizeSettings($type, $parsed['settings'] ?? []);
                    $options  = $this->normalizeOptions($type, $parsed['options'] ?? []);

                    if ($prompt === '' || $points < 1) {
                        throw new \RuntimeException('Prompt kosong atau poin < 1');
                    }

                    $q = $assignment->questions()->create([
                        'type'     => $type,
                        'grading'  => $grading,
                        'prompt'   => $prompt,
                        'points'   => $points,
                        'order'    => ++$order,
                        'settings' => $settings,
                    ]);

                    if (!in_array($type, ['essay','file_upload','short_answer'])) {
                        foreach ($options as $i => $opt) {
                            $q->options()->create([
                                'label'      => $opt['label'] ?? null,
                                'text'       => $opt['text'] ?? '',
                                'is_correct' => (bool)($opt['is_correct'] ?? false),
                                'weight'     => $opt['weight'] ?? 1,
                                'order'      => $i + 1,
                            ]);
                        }
                    }
                } catch (\Throwable $e) {
                    $errors[] = ['block' => $idx + 1, 'message' => $e->getMessage()];
                    continue;
                }
            }
        });

        return redirect()
            ->route('teacher.assignments.builder', $assignment->id)
            ->with('success', 'Import (Aiken) selesai.')
            ->with('import_errors', $errors);
    }

    // =========================================================
    // ===============            HELPERS           ============
    // =========================================================

    private function makeDompdf(string $html): Dompdf
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $dompdf;
    }

    private function safeFilename(string $name): string
    {
        $base = Str::of($name)->replace(['/', '\\'], '-')->squish()->toString();
        return $base ?: 'export';
    }

    /**
     * Transform ke struktur yang dipakai export & PDF views.
     * @return array [questions(array), opts(array)]
     */
    private function transformForExport(Assignment $assignment, bool $withKey = false): array
    {
        $questions = [];
        $i = 1;
        foreach ($assignment->questions as $q) {
            $row = [
                'id'      => $q->id,
                'number'  => $i++,
                'type'    => $q->type,
                'grading' => $q->grading,
                'points'  => (int) $q->points,
                'prompt'  => (string) $q->prompt,
                'order'   => (int) $q->order,
                'options' => [],
                'meta'    => is_array($q->settings) ? $q->settings : [],
            ];
            if (!in_array($q->type, ['essay','file_upload','short_answer'])) {
                $row['options'] = $q->options->map(function(AssignmentOption $opt) {
                    return [
                        'label'      => $opt->label,
                        'text'       => $opt->text,
                        'is_correct' => (bool)$opt->is_correct,
                        'weight'     => (float)$opt->weight,
                    ];
                })->values()->all();
            }
            $questions[] = $row;
        }

        $opts = [
            'with_header' => true,
            'with_footer' => true,
            'paper'       => 'A4',
            'margin_mm'   => 20,
            'with_key'    => $withKey,
        ];

        return [$questions, $opts];
    }

    // ----------------- Import helpers -----------------

    /** Baca header map (kolom => huruf) case-insensitive */
    private function readHeaderMap(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet): array
    {
        $map = [];
        $highestCol = $sheet->getHighestColumn();

        for ($col = 'A'; $col <= $highestCol; $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
            \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($col) + 1
        )) {
            $label = trim((string) $sheet->getCell($col.'1')->getValue());
            if ($label !== '') {
                $map[strtolower($label)] = $col;
            }
            if ($col === $highestCol) break;
        }
        return $map;
    }

    /** Import format generik lama (sheet tunggal) */
    private function importGenericSheet(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet, Assignment $assignment, string $mode, array &$importErrors): void
    {
        $headerMap  = $this->readHeaderMap($sheet);
        $highestRow = $sheet->getHighestRow();
        $orderBase  = (int) ($assignment->questions()->max('order') ?? 0);

        foreach (['type','grading','points','prompt'] as $req) {
            if (!isset($headerMap[$req])) {
                $importErrors[] = ['row'=>1, 'message'=>"Kolom header '{$req}' tidak ditemukan."];
            }
        }

        for ($row = 2; $row <= $highestRow; $row++) {
            try {
                $cell = function(string $key) use ($sheet, $headerMap, $row) {
                    $key = strtolower($key);
                    if (!isset($headerMap[$key])) return null;
                    $col = $headerMap[$key];
                    return $sheet->getCell($col.$row)->getValue();
                };

                $qid      = trim((string) ($cell('question_id') ?? ''));
                $type     = trim((string) ($cell('type') ?? ''));
                $grading  = trim((string) ($cell('grading') ?? 'auto'));
                $points   = (int) ($cell('points') ?? 1);
                $prompt   = (string) ($cell('prompt') ?? '');
                $optJson  = (string) ($cell('options_json') ?? '');
                $setJson  = (string) ($cell('settings_json') ?? '');
                $orderSet = $cell('order');

                if ($prompt === '' && $type === '') continue;

                if (!in_array($type, ['multiple_choice','true_false','short_answer','essay','file_upload','matching'], true)) {
                    $importErrors[] = ['row'=>$row,'message'=>"Tipe tidak valid: {$type}"]; continue;
                }
                if (!in_array($grading, ['auto','manual'], true)) {
                    $importErrors[] = ['row'=>$row,'message'=>"Grading tidak valid: {$grading}"]; continue;
                }
                if ($points < 1) {
                    $importErrors[] = ['row'=>$row,'message'=>"Poin minimal 1"]; continue;
                }

                $options = [];
                if ($optJson !== '') {
                    $decoded = json_decode($optJson, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) $options = $decoded;
                    else { $importErrors[] = ['row'=>$row,'message'=>"options_json bukan JSON valid"]; $options = []; }
                }

                $settings = null;
                if ($setJson !== '') {
                    $decoded = json_decode($setJson, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) $settings = $decoded;
                    else { $importErrors[] = ['row'=>$row,'message'=>"settings_json bukan JSON valid"]; $settings = null; }
                }

                $settings = $this->normalizeSettings($type, $settings ?? []);
                $options  = $this->normalizeOptions($type, $options ?? []);

                if ($mode === 'update' && $qid !== '') {
                    $q = AssignmentQuestion::where('assignment_id', $assignment->id)->where('id', $qid)->first();
                    if (!$q) { $importErrors[] = ['row'=>$row,'message'=>"question_id {$qid} tidak ditemukan di tugas ini"]; continue; }

                    $q->update([
                        'prompt'   => $prompt,
                        'points'   => $points,
                        'grading'  => $grading,
                        'settings' => $settings,
                    ]);

                    if (!in_array($q->type, ['essay','file_upload','short_answer'])) {
                        $q->options()->delete();
                        foreach ($options as $i => $opt) {
                            $q->options()->create([
                                'label'      => $opt['label'] ?? null,
                                'text'       => $opt['text'],
                                'is_correct' => (bool)($opt['is_correct'] ?? false),
                                'weight'     => $opt['weight'] ?? 1,
                                'order'      => $i + 1,
                            ]);
                        }
                    }

                    if ($orderSet !== null && is_numeric($orderSet)) {
                        $q->order = (int)$orderSet; $q->save();
                    }
                } else {
                    $q = $assignment->questions()->create([
                        'type'     => $type,
                        'grading'  => $grading,
                        'prompt'   => $prompt,
                        'points'   => $points,
                        'order'    => ($orderSet !== null && is_numeric($orderSet)) ? (int)$orderSet : (++$orderBase),
                        'settings' => $settings,
                    ]);
                    if (!empty($options) && !in_array($type, ['essay','file_upload','short_answer'])) {
                        foreach ($options as $i => $opt) {
                            $q->options()->create([
                                'label'      => $opt['label'] ?? null,
                                'text'       => $opt['text'],
                                'is_correct' => (bool)($opt['is_correct'] ?? false),
                                'weight'     => $opt['weight'] ?? 1,
                                'order'      => $i + 1,
                            ]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                $importErrors[] = ['row'=>$row, 'message'=>"Exception: ".$e->getMessage()];
                continue;
            }
        }
    }

    /** Import format per-tipe (multi-sheet) */
    private function importFromTypedSheets(\PhpOffice\PhpSpreadsheet\Spreadsheet $wb, Assignment $assignment, string $mode, array &$importErrors): void
    {
        if ($mode === 'update') {
            $importErrors[] = ['row'=>1,'message'=>'Template per-tipe tidak mendukung mode UPDATE, dialihkan ke APPEND.'];
        }

        $order = (int) ($assignment->questions()->max('order') ?? 0);

        foreach ($wb->getAllSheets() as $sheet) {
            $title = strtolower(trim($sheet->getTitle()));
            $headers = array_map('strtolower', array_keys($this->readHeaderMap($sheet)));
            $highestRow = $sheet->getHighestRow();

            // helper ambil kolom by nama
            $hmap = $this->readHeaderMap($sheet);
            $cell = function(string $key, int $row) use ($sheet, $hmap) {
                $key = strtolower($key);
                if (!isset($hmap[$key])) return null;
                return $sheet->getCell($hmap[$key].$row)->getValue();
            };

            // Pilihan Ganda
            if (str_contains($title, 'ganda')) {
                for ($r=2; $r <= $highestRow; $r++) {
                    $prompt = trim((string)($cell('prompt', $r) ?? ''));
                    if ($prompt === '') continue;

                    $points = (int)($cell('poin', $r) ?? 1);
                    $orderSet = $cell('order', $r);

                    $key = strtoupper(trim((string)($cell('kunci (a-f)', $r) ?? '')));
                    $labels = ['A','B','C','D','E','F'];
                    $options = [];
                    foreach ($labels as $idx => $L) {
                        $text = trim((string)($cell('opsi_'.strtolower($L), $r) ?? ''));
                        if ($text !== '') {
                            $options[] = [
                                'label' => $L,
                                'text'  => $text,
                                'is_correct' => ($L === $key),
                                'weight' => 1,
                            ];
                        }
                    }

                    $q = $assignment->questions()->create([
                        'type'     => 'multiple_choice',
                        'grading'  => 'auto',
                        'prompt'   => $prompt,
                        'points'   => max(1, $points),
                        'order'    => (is_numeric($orderSet) ? (int)$orderSet : (++$order)),
                        'settings' => null,
                    ]);
                    foreach ($options as $i => $opt) {
                        $q->options()->create([
                            'label'=>$opt['label'],'text'=>$opt['text'],
                            'is_correct'=>$opt['is_correct'],'weight'=>1,'order'=>$i+1
                        ]);
                    }
                }
                continue;
            }

            // Benar Salah
            if (str_contains($title, 'benar') || str_contains($title, 'salah')) {
                for ($r=2; $r <= $highestRow; $r++) {
                    $prompt = trim((string)($cell('prompt', $r) ?? ''));
                    if ($prompt === '') continue;

                    $points = (int)($cell('poin', $r) ?? 1);
                    $orderSet = $cell('order', $r);
                    $kunciRaw = strtolower(trim((string)($cell('kunci (true/false)', $r) ?? '')));

                    $bool = in_array($kunciRaw, ['true','t','benar','b'], true) ? true
                           : (in_array($kunciRaw, ['false','f','salah','s'], true) ? false : null);

                    $opts = [
                        ['label'=>null,'text'=>'True','is_correct'=>($bool === true),'weight'=>1],
                        ['label'=>null,'text'=>'False','is_correct'=>($bool === false),'weight'=>1],
                    ];

                    $q = $assignment->questions()->create([
                        'type'     => 'true_false',
                        'grading'  => 'auto',
                        'prompt'   => $prompt,
                        'points'   => max(1, $points),
                        'order'    => (is_numeric($orderSet) ? (int)$orderSet : (++$order)),
                        'settings' => null,
                    ]);
                    foreach ($opts as $i => $opt) {
                        $q->options()->create(['label'=>null,'text'=>$opt['text'],'is_correct'=>$opt['is_correct'],'weight'=>1,'order'=>$i+1]);
                    }
                }
                continue;
            }

            // Jawaban Singkat
            if (str_contains($title, 'singkat')) {
                for ($r=2; $r <= $highestRow; $r++) {
                    $prompt = trim((string)($cell('prompt', $r) ?? ''));
                    if ($prompt === '') continue;

                    $points = (int)($cell('poin', $r) ?? 1);
                    $orderSet = $cell('order', $r);
                    $mode = strtolower(trim((string)($cell('mode (exact|contains|regex)', $r) ?? 'exact')));
                    if (!in_array($mode, ['exact','contains','regex'], true)) $mode = 'exact';

                    // kumpulkan kunci_1..kunci_50
                    $answers = [];
                    for ($i=1; $i<=50; $i++) {
                        $ans = trim((string)($cell('kunci_'.$i, $r) ?? ''));
                        if ($ans !== '') $answers[] = $ans;
                    }

                    $assignment->questions()->create([
                        'type'     => 'short_answer',
                        'grading'  => 'auto',
                        'prompt'   => $prompt,
                        'points'   => max(1, $points),
                        'order'    => (is_numeric($orderSet) ? (int)$orderSet : (++$order)),
                        'settings' => ['mode'=>$mode,'answers'=>$answers],
                    ]);
                }
                continue;
            }

            // Esai
            if ($title === 'esai' || str_contains($title, 'esai')) {
                for ($r=2; $r <= $highestRow; $r++) {
                    $prompt = trim((string)($cell('prompt', $r) ?? ''));
                    if ($prompt === '') continue;

                    $points = (int)($cell('poin', $r) ?? 1);
                    $orderSet = $cell('order', $r);

                    $assignment->questions()->create([
                        'type'     => 'essay',
                        'grading'  => 'manual',
                        'prompt'   => $prompt,
                        'points'   => max(1, $points),
                        'order'    => (is_numeric($orderSet) ? (int)$orderSet : (++$order)),
                        'settings' => null,
                    ]);
                }
                continue;
            }

            // Unggah File
            if (str_contains($title, 'unggah') || str_contains($title, 'file')) {
                for ($r=2; $r <= $highestRow; $r++) {
                    $prompt = trim((string)($cell('prompt', $r) ?? ''));
                    if ($prompt === '') continue;

                    $points = (int)($cell('poin', $r) ?? 1);
                    $orderSet = $cell('order', $r);

                    $assignment->questions()->create([
                        'type'     => 'file_upload',
                        'grading'  => 'manual',
                        'prompt'   => $prompt,
                        'points'   => max(1, $points),
                        'order'    => (is_numeric($orderSet) ? (int)$orderSet : (++$order)),
                        'settings' => null,
                    ]);
                }
                continue;
            }

            // Menjodohkan
            if (str_contains($title, 'jodoh') || str_contains($title, 'matching')) {
                for ($r=2; $r <= $highestRow; $r++) {
                    $prompt = trim((string)($cell('prompt', $r) ?? ''));
                    if ($prompt === '') continue;

                    $points = (int)($cell('poin', $r) ?? 1);
                    $orderSet = $cell('order', $r);

                    // pasangan kiri_i / kanan_i
                    $pairs = [];
                    for ($i=1; $i<=50; $i++) {
                        $l = trim((string)($cell('kiri_'.$i, $r) ?? ''));
                        $k = trim((string)($cell('kanan_'.$i, $r) ?? ''));
                        if ($l !== '' && $k !== '') {
                            $pairs[] = ['label'=>null,'text'=>"$l = $k",'is_correct'=>true,'weight'=>1];
                        }
                    }

                    $q = $assignment->questions()->create([
                        'type'     => 'matching',
                        'grading'  => 'auto',
                        'prompt'   => $prompt,
                        'points'   => max(1, $points),
                        'order'    => (is_numeric($orderSet) ? (int)$orderSet : (++$order)),
                        'settings' => null,
                    ]);
                    foreach ($pairs as $i => $opt) {
                        $q->options()->create([
                            'label'=>null, 'text'=>$opt['text'],
                            'is_correct'=>true, 'weight'=>1, 'order'=>$i+1
                        ]);
                    }
                }
                continue;
            }
        }
    }

    /** Parser 1 blok Aiken (terima EN/ID) */
    private function parseAikenBlock(string $block): array
    {
        $lines = array_values(array_filter(array_map('trim', explode("\n", $block)), fn($l) => $l !== ''));
        if (empty($lines)) throw new \RuntimeException('Blok kosong');

        $out = [
            'type'     => null,
            'points'   => null,
            'grading'  => null,
            'prompt'   => null,
            'settings' => [],
            'options'  => [],
        ];

        // key-value header
        $kv = [];
        foreach ($lines as $ln) {
            if (preg_match('/^([A-Z_ ]+)\s*:\s*(.+)$/i', $ln, $m)) {
                $k = strtolower(str_replace(' ', '', $m[1]));
                $kv[$k] = trim($m[2]);
            }
        }

        $type    = isset($kv['type']) ? strtolower($kv['type']) : (isset($kv['tipe']) ? strtolower($kv['tipe']) : null);
        $points  = $kv['points'] ?? $kv['point'] ?? $kv['poin'] ?? null;
        $grading = $kv['grading'] ?? null;
        if ($grading && !in_array($grading, ['auto','manual'], true)) $grading = null;

        $mode    = $kv['mode']    ?? null;
        $answers = $kv['answers'] ?? $kv['answerlist'] ?? null;
        $pairs   = $kv['pairs']   ?? $kv['pasangan'] ?? null;

        // prompt
        $prompt = null;
        foreach ($lines as $ln) {
            if (preg_match('/^(Q|QUESTION|PERTANYAAN)\s*:\s*(.+)$/i', $ln, $m)) { $prompt = trim($m[2]); break; }
        }
        if (!$prompt) {
            foreach ($lines as $ln) {
                if (preg_match('/^[A-E]\s*[\.\)]\s+/i', $ln)) continue;
                if (preg_match('/^(ANSWER|JAWABAN|KUNCI)\s*:/i', $ln)) continue;
                if (preg_match('/^[A-Z_ ]+\s*:/', $ln)) continue;
                $prompt = preg_replace('/^\d+\s*[\.\)]\s*/', '', $ln);
                break;
            }
        }
        if (!$prompt) throw new \RuntimeException('Prompt tidak ditemukan');

        // opsi MCQ
        $options = [];
        foreach ($lines as $ln) {
            if (preg_match('/^([A-J])\s*[\.\)]\s+(.+)$/i', $ln, $m)) {
                $label = strtoupper($m[1]);
                $text  = trim($m[2]);
                $options[] = ['label' => $label, 'text' => $text, 'is_correct' => false, 'weight' => 1];
            }
        }

        // jawaban MCQ/TF
        $answerOne = null;
        foreach ($lines as $ln) {
            if (preg_match('/^(ANSWER|JAWABAN|KUNCI)\s*:\s*(.+)$/i', $ln, $m)) { $answerOne = trim($m[2]); break; }
        }

        if (!$type) {
            if (!empty($options)) $type = 'multiple_choice';
            elseif ($answerOne && $this->isBooleanAnswer($answerOne)) $type = 'true_false';
            else $type = 'essay';
        }

        if ($type === 'multiple_choice') {
            if ($answerOne) {
                $answerOne = strtoupper($answerOne);
                foreach ($options as &$o) if ($o['label'] === $answerOne) $o['is_correct'] = true;
            }
            $out['options'] = $options;
        } elseif ($type === 'true_false') {
            if (empty($options)) {
                $options = [
                    ['label'=>null,'text'=>'True',  'is_correct'=>false,'weight'=>1],
                    ['label'=>null,'text'=>'False', 'is_correct'=>false,'weight'=>1],
                ];
            }
            $bool = $this->normalizeBoolAnswer($answerOne);
            foreach ($options as &$o) {
                if (strcasecmp($o['text'],'true')===0)  $o['is_correct'] = ($bool === true);
                if (strcasecmp($o['text'],'false')===0) $o['is_correct'] = ($bool === false);
            }
            $out['options'] = $options;
        } elseif ($type === 'short_answer') {
            $mode = $mode ?: 'exact';
            $list = [];
            if ($answers) {
                $list = array_values(array_filter(array_map(fn($v)=>trim($v), explode(',', $answers)), fn($v)=>$v!==''));
            }
            $out['settings'] = ['mode'=>$mode, 'answers'=>$list];
        } elseif ($type === 'matching') {
            $pairsArr = [];
            if ($pairs) {
                foreach (explode(';', $pairs) as $pair) {
                    if (str_contains($pair, '=')) {
                        [$l, $r] = array_map('trim', explode('=', $pair, 2));
                        if ($l !== '' && $r !== '') {
                            $pairsArr[] = ['label'=>null,'text'=>"$l = $r",'is_correct'=>true,'weight'=>1];
                        }
                    }
                }
            }
            $out['options'] = $pairsArr;
        }

        $out['type']    = $type;
        $out['prompt']  = $prompt;
        $out['points']  = $points ? (int)$points : null;
        $out['grading'] = $grading;

        return $out;
    }

    private function isBooleanAnswer(?string $v): bool
    {
        if ($v === null) return false;
        $v = mb_strtolower(trim($v));
        return in_array($v, ['true','false','t','f','benar','salah','b','s'], true);
    }

    private function normalizeBoolAnswer(?string $v): ?bool
    {
        if ($v === null) return null;
        $v = mb_strtolower(trim($v));
        return in_array($v, ['true','t','benar','b'], true) ? true
             : (in_array($v, ['false','f','salah','s'], true) ? false : null);
    }

    // =================== Normalizer ===================

    private function normalizeSettings(string $type, array $settings): ?array
    {
        if ($type === 'short_answer') {
            $mode = $settings['mode'] ?? 'exact';
            if (!in_array($mode, ['exact','contains','regex'], true)) $mode = 'exact';
            $answers = collect($settings['answers'] ?? [])
                ->map(fn($v)=>trim((string)$v))->filter()->values()->all();
            return ['mode'=>$mode, 'answers'=>$answers];
        }
        return !empty($settings) ? $settings : null;
    }

    private function normalizeOptions(string $type, array $options): array
    {
        if ($type === 'true_false') {
            if (empty($options)) {
                $options = [
                    ['label'=>null,'text'=>'True','is_correct'=>false,'weight'=>1],
                    ['label'=>null,'text'=>'False','is_correct'=>false,'weight'=>1],
                ];
            }
            $trueIdx=null; $falseIdx=null;
            foreach ($options as $i => $o) {
                if (strcasecmp($o['text'] ?? '', 'true') === 0)  $trueIdx = $i;
                if (strcasecmp($o['text'] ?? '', 'false') === 0) $falseIdx = $i;
            }
            $hasCorrect = array_values(array_filter($options, fn($o)=>!empty($o['is_correct'])));
            if (count($hasCorrect) > 1 && $trueIdx !== null) {
                $options[$trueIdx]['is_correct'] = true;
                if ($falseIdx !== null) $options[$falseIdx]['is_correct'] = false;
            }
            return array_values(array_map(function($o){
                return [
                    'label'      => $o['label'] ?? null,
                    'text'       => (string)($o['text'] ?? ''),
                    'is_correct' => (bool)($o['is_correct'] ?? false),
                    'weight'     => $o['weight'] ?? 1,
                ];
            }, $options));
        }

        if ($type === 'multiple_choice') {
            $clean = [];
            foreach ($options as $o) {
                $text = trim((string)($o['text'] ?? ''));
                if ($text === '') continue;
                $clean[] = [
                    'label'      => $o['label'] ?? null,
                    'text'       => $text,
                    'is_correct' => (bool)($o['is_correct'] ?? false),
                    'weight'     => $o['weight'] ?? 1,
                ];
            }
            return array_values($clean);
        }

        if ($type === 'matching') {
            return array_values(array_map(function($o){
                return [
                    'label'      => $o['label'] ?? null,
                    'text'       => (string)($o['text'] ?? ''),
                    'is_correct' => (bool)($o['is_correct'] ?? false),
                    'weight'     => $o['weight'] ?? 1,
                ];
            }, $options ?? []));
        }

        return [];
    }
}
