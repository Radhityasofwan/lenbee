<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialController extends Controller
{
    /**
     * GET /student/materials
     * Daftar materi yang terlihat untuk siswa, dibatasi oleh Program::visibleTo($student).
     * Filter: q, program_id, classroom_id (opsional).
     */
    public function index(Request $request)
    {
        $student     = $request->user();
        $q           = trim((string) $request->query('q', ''));
        $programId   = (int) $request->query('program_id', 0);
        $classroomId = (int) $request->query('classroom_id', 0);

        $materials = Material::query()
            ->whereHas('program', function ($p) use ($student, $classroomId, $programId) {
                $p->visibleTo($student)
                  ->when($programId > 0, fn ($qq) => $qq->where('id', $programId))
                  ->when(
                      $classroomId > 0,
                      fn ($qq) => \App\Support\SchemaCache::hasColumn('programs', 'classroom_id')
                          ? $qq->where('classroom_id', $classroomId)
                          : $qq->whereHas('classroom', fn ($c) => $c->where('classrooms.id', $classroomId))
                  );
            })
            ->when($q !== '', fn ($qr) => $qr->where('title', 'like', "%{$q}%"))
            ->with(['program:id,title,classroom_id,level', 'creator:id,name'])
            ->when($this->hasColumn('materials', 'order'),
                fn ($qr) => $qr->orderBy('order', 'asc')->orderBy('id', 'asc'),
                fn ($qr) => $qr->latest('id'))
            ->paginate(12)
            ->withQueryString();

        // Mark locked materials
        $materials->getCollection()->transform(function ($m) use ($student) {
            $m->is_locked = !$m->isUnlockedFor($student);
            return $m;
        });

        // Filter dropdown options
        $classrooms = \App\Models\Classroom::query()
            ->where('tenant_id', $student->tenant_id)
            ->whereHas('users', fn($q) => $q->where('users.id', $student->id))
            ->orderBy('name')->get(['id','name']);
        $programs = \App\Models\Program::query()->visibleTo($student)
            ->orderBy('title')->pluck('title','id');

        return view('student.materials.index', [
            'materials'    => $materials,
            'q'            => $q,
            'programId'    => $programId,
            'classroomId'  => $classroomId,
            'classrooms'   => $classrooms,
            'programs'     => $programs,
        ]);
    }

    /**
     * GET /student/materials/{material}
     * Detail materi — hanya bila programnya visible untuk siswa.
     */
    public function show(Request $request, int $materialId)
    {
        $student  = $request->user();

        $material = Material::query()
            ->with(['program:id,title,classroom_id', 'creator:id,name'])
            ->where('id', $materialId)
            ->whereHas('program', fn ($p) => $p->visibleTo($student))
            ->firstOrFail();

        // Event → evaluasi mission (read material)
        event(new \App\Events\MaterialRead($student, $material->id));

        // Sidebar daftar materi lain dalam program yang sama (opsional)
        $materials = Material::query()
            ->with('program:id,title')
            ->where('program_id', $material->program_id)
            ->when($this->hasColumn('materials', 'order'),
                fn ($qr) => $qr->orderBy('order', 'asc')->orderBy('id', 'asc'),
                fn ($qr) => $qr->latest('id'))
            ->paginate(12, ['*'], 'mpage')
            ->withQueryString();

        $comments = $material->comments()
            ->with(['user:id,name,avatar_path','replies.user:id,name,avatar_path','replies.replies.user:id,name,avatar_path'])
            ->whereNull('parent_id')
            ->latest()
            ->paginate(10, ['*'], 'cpage')
            ->withQueryString();

        return view('student.materials.show', compact('material', 'materials', 'comments'));
    }

    /* =========================== Reflection Quiz =========================== */

    public function quiz(int $materialId)
    {
        $student = auth()->user();
        $material = Material::whereHas('program', fn($p) => $p->visibleTo($student))
            ->findOrFail($materialId);

        $questions = \App\Models\MaterialQuestion::where('material_id', $materialId)
            ->orderBy('order')->get();

        if ($questions->isEmpty()) {
            return response()->json(['questions' => [], 'total' => 0]);
        }

        $existing = DB::table('material_question_answers')
            ->where('user_id', $student->id)
            ->where('material_id', $materialId)
            ->first();

        return response()->json([
            'material_id' => $materialId,
            'title' => $material->title,
            'questions' => $questions->map(fn($q) => [
                'id' => $q->id,
                'question' => $q->question,
                'options' => $q->options,
            ]),
            'previous_score' => $existing?->score ?? null,
            'passed' => ($existing?->score ?? 0) >= 90,
        ]);
    }

    public function submitQuiz(Request $request, int $materialId)
    {
        $student = $request->user();
        $material = Material::whereHas('program', fn($p) => $p->visibleTo($student))
            ->findOrFail($materialId);

        $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['string', 'size:1'],
        ]);

        $questions = \App\Models\MaterialQuestion::where('material_id', $materialId)->get();
        $total = $questions->count();
        if ($total === 0) {
            return response()->json(['error' => 'No questions'], 400);
        }

        $correct = 0;
        $submittedAnswers = $request->input('answers', []);
        foreach ($questions as $q) {
            $selected = strtoupper($submittedAnswers[$q->id] ?? '');
            if ($selected === strtoupper($q->correct_key)) {
                $correct++;
            }
        }

        $score = $total > 0 ? round(($correct / $total) * 100) : 0;
        $passed = $score >= 90;

        DB::table('material_question_answers')->updateOrInsert(
            ['user_id' => $student->id, 'material_id' => $materialId],
            [
                'answers' => json_encode($submittedAnswers),
                'score' => $score,
                'total' => $total,
                'updated_at' => now(),
            ]
        );

        // Mark material as completed if passed
        if ($passed && \App\Support\SchemaCache::hasTable('material_reads')) {
            DB::table('material_reads')->updateOrInsert(
                ['user_id' => $student->id, 'material_id' => $materialId],
                ['completed_at' => now(), 'updated_at' => now()]
            );
        }

        return response()->json([
            'score' => $score,
            'correct' => $correct,
            'total' => $total,
            'passed' => $passed,
            'message' => $passed ? '🎉 Selamat! Kamu lulus!' : '📚 Coba lagi! Minimal 90%',
        ]);
    }

    /* =========================== Comments =========================== */

    public function comment(Request $request, int $materialId)
    {
        $student = $request->user();
        $material = Material::whereHas('program', fn($p) => $p->visibleTo($student))
            ->findOrFail($materialId);

        $data = $request->validate([
            'content'   => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ]);

        $material->comments()->create([
            'tenant_id' => $student->tenant_id,
            'parent_id' => $data['parent_id'] ?? null,
            'user_id'   => $student->id,
            'content'   => $data['content'],
        ]);

        if (\App\Support\SchemaCache::hasTable('material_reads')) {
            \Illuminate\Support\Facades\DB::table('material_reads')->updateOrInsert(
                ['user_id' => $student->id, 'material_id' => $materialId],
                ['completed_at' => now(), 'updated_at' => now()]
            );
        }

        return back()->with('success', 'Komentar berhasil dikirim! 💬');
    }

    public function updateComment(Request $request, int $materialId, int $commentId)
    {
        $student = $request->user();
        $comment = \App\Models\Comment::where('user_id', $student->id)->findOrFail($commentId);

        $data = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update(['content' => $data['content']]);

        return back()->with('success', 'Komentar diperbarui.');
    }

    public function destroyComment(Request $request, int $materialId, int $commentId)
    {
        $student = $request->user();
        $comment = \App\Models\Comment::where('user_id', $student->id)->findOrFail($commentId);
        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }

    /* =========================== Helpers =========================== */

    private function hasColumn(string $table, string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $column); } catch (\Throwable) { return false; }
    }
}
