<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Assignment, AssignmentSubmission};
use App\Services\AssignmentGrader;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    /**
     * GET /student/assignments
     * Daftar tugas dari program yang visible untuk siswa.
     * Filter: q, program_id, classroom_id (opsional).
     */
    public function index(Request $request)
    {
        $student     = $request->user();
        $q           = trim((string) $request->query('q', ''));
        $programId   = (int) $request->query('program_id', 0);
        $classroomId = (int) $request->query('classroom_id', 0);

        $assignmentsQ = Assignment::query()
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
            ->when($q !== '', fn ($qr) => $qr->where('title', 'like', "%{$q}%"));

        $this->applyAudienceFilter($assignmentsQ, $student);

        $assignments = $assignmentsQ
            ->with('program:id,title,classroom_id,level')
            ->withCount('questions')
            ->when($this->hasColumn('assignments', 'due_date'),
                fn ($qr) => $qr->orderBy('due_date', 'asc')->orderBy('id', 'asc'),
                fn ($qr) => $qr->latest('id'))
            ->paginate(15)
            ->withQueryString();

        // Mark locked items
        $assignments->getCollection()->transform(function ($a) use ($student) {
            $a->is_locked = !$a->isUnlockedFor($student);
            return $a;
        });

        // Submission map — withCount('answers') menghindari N+1 di view
        $submissions = AssignmentSubmission::query()
            ->where('student_id', $student->id)
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->withCount('answers')
            ->get()
            ->keyBy('assignment_id');

        return view('student.assignments.index', compact('assignments', 'submissions', 'q', 'programId', 'classroomId'));
    }

    public function show(Assignment $assignment)
    {
        $this->authorize('workOn', $assignment);

        $student = Auth::user();
        $assignment->load(['program', 'questions.options']);

        $lastSub = $assignment->submissions()
            ->where('student_id', $student->id)
            ->latest()->first();

        $paperDone = empty($assignment->paper_file_path)
            || ($lastSub && !empty($lastSub->answer_file_path));

        $currentQuestionIds = $assignment->questions->pluck('id')->sort()->values();
        $lastAnsweredIds = $lastSub ? $lastSub->answers()->pluck('question_id')->sort()->values() : collect();
        $allDigitalDone = $currentQuestionIds->isEmpty()
            || $currentQuestionIds->diff($lastAnsweredIds)->isEmpty();

        // Hanya redirect jika SEMUA bagian (kertas + digital) sudah selesai dikerjakan
        if ($paperDone && $allDigitalDone) {
            return redirect()->route('student.assignments.result', $assignment->id)
                ->with('info', 'Kamu sudah menyelesaikan semua bagian tugas ini.');
        }

        // Cari submission in_progress — atau pakai existing yang sudah submitted (untuk upload kertas)
        $submission = $assignment->submissions()
            ->where('student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        if (! $submission) {
            if ($lastSub && !$paperDone) {
                // Paper belum diupload → pakai submission yang sudah ada
                $submission = $lastSub;
            } elseif ($lastSub && !$allDigitalDone) {
                // Digital belum selesai → pakai submission yang sudah ada (mungkin status 'submitted' dari upload kertas)
                $submission = $lastSub;
            } elseif ($lastSub && in_array($lastSub->status, ['in_progress'])) {
                $submission = $lastSub;
            } else {
                $submission = $assignment->submissions()->create([
                    'student_id' => $student->id,
                    'tenant_id'  => $student->tenant_id,
                    'status'     => 'in_progress',
                ]);
            }
        }

        $submission->load('answers');

        return view('student.assignments.work', compact('assignment', 'submission'));
    }

    public function submit(Assignment $assignment, Request $request, AssignmentGrader $grader)
    {
        $this->authorize('submit', $assignment);

        $student    = Auth::user();
        $submission = $assignment->submissions()->where('student_id', $student->id)->latest()->firstOrFail();

        $currentQuestionIds = $assignment->questions->pluck('id');
        $lastAnsweredIds = $submission->answers()->pluck('question_id');
        $paperAnswered = empty($assignment->paper_file_path) || !empty($submission->answer_file_path);
        $allDigitalDone = $currentQuestionIds->isEmpty() || $currentQuestionIds->diff($lastAnsweredIds)->isEmpty();

        // Graded → tidak bisa submit. Jika submitted + semua sudah selesai → tidak perlu submit.
        if ($submission->status === 'graded'
            || ($submission->status === 'submitted' && $paperAnswered && $allDigitalDone)) {
            return redirect()->route('student.assignments.result', $assignment->id)
                ->with('info', 'Tugas ini sudah dikumpulkan sebelumnya.');
        }

        foreach ($assignment->questions as $q) {
            $payload = [];
            if (in_array($q->type, ['multiple_choice', 'true_false', 'matching'])) {
                $ids = $request->input("q.{$q->id}.options", []);
                $payload['selected_option_ids'] = is_array($ids) ? $ids : [];
            } elseif ($q->type === 'file_upload') {
                if ($file = $request->file("q.{$q->id}.file")) {
                    $payload['answer_file_path'] = $file->store('assignment_uploads', 'public');
                } else {
                    $payload['answer_text'] = $request->input("q.{$q->id}.text", '');
                }
            } else {
                $payload['answer_text'] = $request->input("q.{$q->id}.text", '');
            }

            $submission->answers()->updateOrCreate(
                ['question_id' => $q->id],
                $payload
            );
        }

        $submission->update(['status' => 'submitted', 'submitted_at' => $submission->submitted_at ?? now()]);

        event(new \App\Events\AssignmentSubmitted($submission));
        $grader->grade($submission);
        event(new \App\Events\AssignmentGraded($submission));

        return redirect()->route('student.assignments.result', $assignment->id)
            ->with('success', 'Tugas berhasil dikirim. Skor otomatis telah diproses.');
    }

    public function result(Assignment $assignment)
    {
        $this->authorize('view', $assignment);

        $assignment->load('questions');

        $student = Auth::user();
        $submission = $assignment->submissions()
            ->with(['answers.question.options'])
            ->where('student_id', $student->id)
            ->latest()->firstOrFail();

        // Riwayat pengumpulan (semua submission sebelumnya)
        $history = $assignment->submissions()
            ->where('student_id', $student->id)
            ->whereIn('status', ['submitted','graded'])
            ->withCount('answers')
            ->latest()
            ->get();

        $totalQuestions = $assignment->questions()->count();

        return view('student.assignments.result', compact('assignment', 'submission', 'history', 'totalQuestions'));
    }

    const MAX_UPLOAD_REVISIONS = 3;

    /** POST student/assignments/{assignment}/answer-file — upload jawaban kertas */
    public function uploadAnswerFile(Assignment $assignment, Request $request)
    {
        $this->authorize('workOn', $assignment);

        $request->validate([
            'answer_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,heic', 'max:30720'],
        ]);

        $student = Auth::user();

        $submission = $assignment->submissions()->firstOrCreate(
            ['student_id' => $student->id, 'tenant_id' => $student->tenant_id],
            ['status' => 'in_progress']
        );

        // Cek batas upload: max 3 revisi, kecuali diizinkan guru
        if (! $submission->override_upload_limit && $submission->answer_upload_count >= self::MAX_UPLOAD_REVISIONS) {
            return redirect()->back()
                ->with('error', 'Kamu sudah mencapai batas maksimal ' . self::MAX_UPLOAD_REVISIONS . '× upload. Hubungi guru jika ingin mengunggah ulang.');
        }

        // Hapus file lama jika ada
        if ($submission->answer_file_path) {
            Storage::disk('public')->delete($submission->answer_file_path);
        }

        $path = $request->file('answer_file')->store('assignment_answers', 'public');

        $updates = [
            'answer_file_path'    => $path,
            'answer_upload_count' => $submission->answer_upload_count + 1,
        ];

        // Hanya set sebagai submitted jika TIDAK ada soal digital yang belum dijawab
        $hasPendingDigital = $assignment->questions()->exists()
            && $assignment->questions()->count() > $submission->answers()->count();

        if (! $hasPendingDigital) {
            $updates['status']       = 'submitted';
            $updates['submitted_at'] = $submission->submitted_at ?? now();
        }

        $submission->update($updates);

        // Jika paper-only (tidak ada soal digital), langsung ke halaman hasil
        if (!$assignment->questions()->exists()) {
            return redirect()->route('student.assignments.result', $assignment->id)
                ->with('success', 'Jawaban kertas berhasil dikirim! Guru akan segera memeriksa.');
        }

        return redirect()->route('student.assignments.show', $assignment->id)
            ->with('success', 'Jawaban kertas berhasil dikirim!');
    }

    /* =========================== Helpers =========================== */

    private function hasColumn(string $table, string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $column); } catch (\Throwable) { return false; }
    }

    /**
     * Filter assignments berdasarkan audiens (auto/manual) agar konsisten dengan policy.
     */
    private function applyAudienceFilter(Builder $q, $student): void
    {
        $asgTable = $q->getModel()->getTable();
        $studentId = (int) $student->id;

        if ($this->hasColumn($asgTable, 'tenant_id') && !empty($student->tenant_id)) {
            $q->where($asgTable . '.tenant_id', $student->tenant_id);
        }

        $hasAssignScope = $this->hasColumn($asgTable, 'assign_scope');
        $hasPivot = \App\Support\SchemaCache::hasTable('assignment_user')
            && $this->hasColumn('assignment_user', 'assignment_id')
            && $this->hasColumn('assignment_user', 'user_id');

        $hasProgramClassroom = \App\Support\SchemaCache::hasTable('programs')
            && $this->hasColumn('programs', 'classroom_id')
            && \App\Support\SchemaCache::hasTable('classroom_user')
            && $this->hasColumn('classroom_user', 'classroom_id')
            && $this->hasColumn('classroom_user', 'user_id');

        $hasClassroomLevel = $this->hasColumn('classroom_user', 'level');
        $hasAsgLevel = $this->hasColumn($asgTable, 'level');
        $hasProgramLevel = $this->hasColumn('programs', 'level');

        $effectiveLevelExpr = null;
        if ($hasAsgLevel && $hasProgramLevel) {
            $effectiveLevelExpr = "COALESCE({$asgTable}.level, programs.level)";
        } elseif ($hasAsgLevel) {
            $effectiveLevelExpr = "{$asgTable}.level";
        } elseif ($hasProgramLevel) {
            $effectiveLevelExpr = "programs.level";
        }

        if ($hasAssignScope) {
            $q->where(function ($w) use (
                $asgTable,
                $studentId,
                $hasPivot,
                $hasProgramClassroom,
                $hasClassroomLevel,
                $effectiveLevelExpr
            ) {
                if ($hasPivot) {
                    $w->where(function ($m) use ($asgTable, $studentId) {
                        $m->where($asgTable . '.assign_scope', 'manual')
                          ->whereExists(function ($x) use ($asgTable, $studentId) {
                              $x->select(DB::raw(1))
                                ->from('assignment_user')
                                ->whereColumn('assignment_user.assignment_id', $asgTable . '.id')
                                ->where('assignment_user.user_id', $studentId);
                          });
                    });
                }

                $w->orWhere(function ($a) use (
                    $asgTable,
                    $studentId,
                    $hasProgramClassroom,
                    $hasClassroomLevel,
                    $effectiveLevelExpr
                ) {
                    $a->where(function ($s) use ($asgTable) {
                        $s->where($asgTable . '.assign_scope', 'auto')
                          ->orWhereNull($asgTable . '.assign_scope');
                    });

                    if (!$hasProgramClassroom) {
                        $a->whereRaw('1=0');
                        return;
                    }

                    $a->whereExists(function ($x) use (
                        $asgTable,
                        $studentId,
                        $hasClassroomLevel,
                        $effectiveLevelExpr
                    ) {
                        $x->select(DB::raw(1))
                          ->from('programs')
                          ->join('classroom_user', 'classroom_user.classroom_id', '=', 'programs.classroom_id')
                          ->whereColumn('programs.id', $asgTable . '.program_id')
                          ->where('classroom_user.user_id', $studentId);

                        if ($effectiveLevelExpr && $hasClassroomLevel) {
                            $x->where(function ($qq) use ($effectiveLevelExpr) {
                                $qq->whereNull('classroom_user.level')
                                   ->orWhereRaw('LOWER(classroom_user.level) = LOWER(' . $effectiveLevelExpr . ')');
                            });
                        }
                    });
                });
            });
        } elseif ($hasPivot) {
            $q->whereExists(function ($x) use ($asgTable, $studentId) {
                $x->select(DB::raw(1))
                  ->from('assignment_user')
                  ->whereColumn('assignment_user.assignment_id', $asgTable . '.id')
                  ->where('assignment_user.user_id', $studentId);
            });
        }
    }
}
