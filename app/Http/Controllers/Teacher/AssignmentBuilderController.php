<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{
    Assignment,
    AssignmentQuestion,
    AssignmentOption,
    AssignmentSubmission
};
use App\Services\AssignmentGrader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AssignmentBuilderController extends Controller
{
    public function edit($assignmentId)
    {
        $assignment = $this->ownedAssignment($assignmentId)
            ->load(['questions.options','program']);

        return view('teacher.assignments.builder', compact('assignment'));
    }

    public function storeQuestion(Request $r, $assignmentId)
    {
        $assignment = $this->ownedAssignment($assignmentId);

        $data = $r->validate([
            'type'     => 'required|in:multiple_choice,true_false,short_answer,essay,file_upload,matching',
            'grading'  => 'required|in:auto,manual',
            'prompt'   => 'required|string',
            'points'   => 'required|integer|min:1',
            'settings' => 'array',
            'options'  => 'array',
            'options.*.label'      => 'nullable|string|max:10',
            'options.*.text'       => 'nullable|string',
            'options.*.is_correct' => 'nullable',
            'options.*.weight'     => 'nullable|numeric',
        ]);

        $type     = $data['type'];
        $settings = $this->normalizeSettings($type, $data['settings'] ?? []);
        $options  = $this->normalizeOptions($type, $data['options'] ?? []);

        $q = $assignment->questions()->create([
            'type'     => $type,
            'grading'  => $data['grading'],
            'prompt'   => $data['prompt'],
            'points'   => $data['points'],
            'order'    => ($assignment->questions()->max('order') ?? 0) + 1,
            'settings' => $settings,
        ]);

        if (!empty($options)) {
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

        return back()->with('success','Soal ditambahkan.');
    }

    public function updateQuestion(Request $r, $assignmentId, AssignmentQuestion $question)
    {
        $assignment = $this->ownedAssignment($assignmentId);
        abort_unless($question->assignment_id === $assignment->id, 404);

        $data = $r->validate([
            'prompt'   => 'required|string',
            'points'   => 'required|integer|min:1',
            'grading'  => 'required|in:auto,manual',
            'settings' => 'array',
            'options'  => 'array',
            'options.*.label'      => 'nullable|string|max:10',
            'options.*.text'       => 'nullable|string',
            'options.*.is_correct' => 'nullable',
            'options.*.weight'     => 'nullable|numeric',
        ]);

        $settings = $this->normalizeSettings($question->type, $data['settings'] ?? []);
        $question->update([
            'prompt'   => $data['prompt'],
            'points'   => $data['points'],
            'grading'  => $data['grading'],
            'settings' => $settings,
        ]);

        // Opsi hanya untuk MCQ/TF/Matching
        if (!in_array($question->type, ['essay','file_upload','short_answer']) && array_key_exists('options', $data)) {
            $options = $this->normalizeOptions($question->type, $data['options'] ?? []);
            $question->options()->delete();
            foreach ($options as $i => $opt) {
                $question->options()->create([
                    'label'      => $opt['label'] ?? null,
                    'text'       => $opt['text'],
                    'is_correct' => (bool)($opt['is_correct'] ?? false),
                    'weight'     => $opt['weight'] ?? 1,
                    'order'      => $i + 1,
                ]);
            }
        }

        return back()->with('success','Soal diperbarui.');
    }

    public function destroyQuestion($assignmentId, AssignmentQuestion $question)
    {
        $assignment = $this->ownedAssignment($assignmentId);
        abort_unless($question->assignment_id === $assignment->id, 404);

        $question->delete();

        return back()->with('success','Soal dihapus.');
    }

    public function reorder(Request $r, $assignmentId)
    {
        $assignment = $this->ownedAssignment($assignmentId);
        $payload = $r->validate(['ids' => 'required|array|min:1']);
        $ids = collect($payload['ids'])->map(fn($v) => (int)$v)->values();

        // Pastikan semua id milik assignment ini
        $validIds = $assignment->questions()->pluck('id');
        if ($ids->diff($validIds)->isNotEmpty()) {
            return response()->json(['ok'=>false,'message'=>'Invalid question ids'], 422);
        }

        DB::transaction(function () use ($assignment, $ids) {
            foreach ($ids as $i => $qid) {
                $assignment->questions()->where('id',$qid)->update(['order'=>$i+1]);
            }
        });

        return response()->json(['ok'=>true]);
    }

    public function autoGradeAll($assignmentId, AssignmentGrader $grader)
    {
        $assignment = $this->ownedAssignment($assignmentId);
        $subs = AssignmentSubmission::where('assignment_id',$assignment->id)->get();
        foreach ($subs as $sub) { $grader->grade($sub); }
        return back()->with('success','Auto-grade selesai untuk semua submission.');
    }

    /** Upload soal kertas (PDF/gambar) untuk tugas ini */
    public function uploadPaper(Request $request, $assignmentId)
    {
        $assignment = $this->ownedAssignment($assignmentId);

        $request->validate([
            'paper_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:20480'],
        ]);

        if ($assignment->paper_file_path) {
            Storage::disk('public')->delete($assignment->paper_file_path);
        }

        $path = $request->file('paper_file')->store('assignment_papers', 'public');
        $assignment->update(['paper_file_path' => $path]);

        return redirect()->route('teacher.assignments.builder', $assignment->id)
            ->with('success', 'Soal kertas berhasil diupload.');
    }

    /** Hapus soal kertas */
    public function deletePaper(Request $request, $assignmentId)
    {
        $assignment = $this->ownedAssignment($assignmentId);

        if ($assignment->paper_file_path) {
            Storage::disk('public')->delete($assignment->paper_file_path);
            $assignment->update(['paper_file_path' => null]);
        }

        return redirect()->route('teacher.assignments.builder', $assignment->id)
            ->with('success', 'File soal kertas dihapus.');
    }

    private function ownedAssignment($id): Assignment
    {
        $tenant  = Auth::user()->tenant_id;
        $teacher = Auth::id();

        return Assignment::when(\App\Support\SchemaCache::hasColumn('assignments','tenant_id'), fn($q)=>$q->where('tenant_id',$tenant))
            ->where('teacher_id',$teacher)
            ->findOrFail($id);
    }

    /**
     * Normalisasi settings sesuai tipe soal
     * - short_answer: mode {exact|contains|regex}, answers[] dibersihkan
     * - matching: biarkan apa adanya (pairs) bila ada
     */
    private function normalizeSettings(string $type, array $settings): ?array
    {
        if ($type === 'short_answer') {
            $mode = $settings['mode'] ?? 'exact';
            if (!in_array($mode, ['exact','contains','regex'], true)) $mode = 'exact';

            $answers = collect($settings['answers'] ?? [])
                ->map(fn($v)=>trim((string)$v))
                ->filter()
                ->values()
                ->all();

            return ['mode'=>$mode, 'answers'=>$answers];
        }

        // matching (pairs), essay/file_upload/mcq/tf tidak butuh settings khusus
        return !empty($settings) ? $settings : null;
    }

    /**
     * Normalisasi opsi:
     * - true_false: auto buat True/False bila kosong, pastikan hanya satu yang benar
     * - mcq: buang opsi kosong
     */
    private function normalizeOptions(string $type, array $options): array
    {
        if ($type === 'true_false') {
            // jika tidak ada opsi, buat default
            if (empty($options)) {
                $options = [
                    ['label'=>null,'text'=>'True','is_correct'=>false,'weight'=>1],
                    ['label'=>null,'text'=>'False','is_correct'=>false,'weight'=>1],
                ];
            }
            // pastikan hanya SATU correct; bila keduanya dicentang, pilih True saja
            $trueIdx  = null;
            $falseIdx = null;
            foreach ($options as $i => $o) {
                if (strcasecmp($o['text'] ?? '', 'true') === 0)  $trueIdx = $i;
                if (strcasecmp($o['text'] ?? '', 'false') === 0) $falseIdx = $i;
            }
            $hasCorrect = array_values(array_filter($options, fn($o)=>!empty($o['is_correct'])));
            if (count($hasCorrect) > 1) {
                // reset, biar aman
                if ($trueIdx !== null) {
                    $options[$trueIdx]['is_correct'] = true;
                    if ($falseIdx !== null) $options[$falseIdx]['is_correct'] = false;
                }
            }
            // bersihkan struktur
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

        // tipe lain tidak pakai options
        return [];
    }
}
