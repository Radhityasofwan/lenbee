{{-- resources/views/student/assignments/result.blade.php --}}
@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('title', 'Hasil: ' . ($assignment->title ?? 'Tugas'))

@section('content')
@php
 use Carbon\Carbon;

 $title = $assignment->title ?? 'Tugas';

 /** =========================
 * Normalisasi tanggal → Carbon|null
 * ========================= */
 $submittedAt = $submission->submitted_at
 ? ($submission->submitted_at instanceof Carbon
  ? $submission->submitted_at
  : Carbon::parse($submission->submitted_at))
 : null;

 $dueAt = $assignment->due_date
 ? ($assignment->due_date instanceof Carbon
  ? $assignment->due_date
  : Carbon::parse($assignment->due_date))
 : null;

 $isLate = ($submittedAt && $dueAt) ? $submittedAt->gt($dueAt) : false;

 /** =========================
 * Pertanyaan (aman N+1/null)
 * ========================= */
 $questions = $assignment->relationLoaded('questions')
 ? $assignment->questions
 : ($assignment->questions ?? collect());

 $qTotal = $questions instanceof \Illuminate\Support\Collection
 ? $questions->count()
 : (method_exists($questions, 'count') ? $questions->count() : (is_iterable($questions) ? count($questions) : 0));

 /** =========================
 * Skor/grade fallback
 * ========================= */
 $score = $submission->score
 ?? $submission->final_score
 ?? $submission->grade
 ?? null;

 $tz = config('app.timezone', 'Asia/Jakarta');

 $statusBadge = $isLate
 ? ['bg' => 'bg-rose-100 text-rose-700500/20300', 'text' => 'Terlambat']
 : ['bg' => 'bg-emerald-100 text-emerald-700500/20 ', 'text' => 'Tepat waktu'];

@endphp

<div class="space-y-6">
 <div class="card-soft" variant="default" density="soft" position="top-right">
 <div class="flex items-center justify-between">
  <h2 class="text-lg font-semibold text-slate-800 ">{{ $title }}</h2>
  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $statusBadge['bg'] }}">
  {{ $statusBadge['text'] }}
  </span>
 </div>

 <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
  <div>
  <dt class="text-slate-500 ">Dikumpulkan</dt>
  <dd class="font-semibold text-slate-800 ">
   {{ $submittedAt ? $submittedAt->timezone($tz)->format('d M Y, H:i') : '—' }}
  </dd>
  </div>
  <div>
  <dt class="text-slate-500 ">Tenggat</dt>
  <dd class="font-semibold text-slate-800 ">
   {{ $dueAt ? $dueAt->timezone($tz)->format('d M Y, H:i') : '—' }}
  </dd>
  </div>
  <div>
  <dt class="text-slate-500 ">Jumlah Soal</dt>
  <dd class="font-semibold text-slate-800 ">{{ $qTotal }}</dd>
  </div>
  <div>
  <dt class="text-slate-500 ">Nilai</dt>
  <dd class="font-semibold text-slate-800 ">
   {{ is_numeric($score) ? number_format((float)$score, 2) : 'Belum dinilai' }}
  </dd>
  </div>
 </dl>
 </div>

 {{-- Rincian jawaban (opsional) --}}
 @isset($submission->feedback)
 <div class="card-soft" variant="cool" density="soft" position="bottom-left">
  <h3 class="text-sm font-semibold mb-2">Feedback</h3>
  <div class="prose max-w-none text-sm">
  {!! nl2br(e($submission->feedback)) !!}
  </div>
 </div>
 @endisset

 {{-- Submission History --}}
 @php $history = $history ?? collect(); $totalQuestions = $totalQuestions ?? 0; @endphp
 @if($history->count() > 1)
 <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
  <h3 class="font-extrabold text-slate-800 flex items-center gap-2 mb-3">📋 Riwayat Pengerjaan ({{ $history->count() }}×)</h3>
  <div class="space-y-2">
   @foreach($history as $h)
   <div class="flex items-center gap-3 p-3 rounded-xl {{ $h->id === $submission->id ? 'bg-violet-50 border border-violet-200' : 'bg-slate-50' }}">
    <span class="text-lg">{{ $h->id === $submission->id ? '📌' : '📝' }}</span>
    <div class="flex-1">
     <div class="text-sm font-bold text-slate-700">
      {{ $h->submitted_at ? \Carbon\Carbon::parse($h->submitted_at)->format('d M Y, H:i') : '—' }}
      @if($h->id === $submission->id) <span class="text-xs text-violet-600 font-semibold">(terbaru)</span> @endif
     </div>
     <div class="text-xs text-slate-400">
      Skor: {{ is_numeric($h->score) ? number_format((float)$h->score, 1) : '—' }} · {{ $h->answers_count }}/{{ $totalQuestions }} soal dijawab
     </div>
    </div>
   </div>
   @endforeach
  </div>
 </div>
 @endif

 {{-- Lampiran --}}
 @if(!empty($submission->result_file_path))
 <div class="card-soft" variant="default" density="soft" position="top-left">
  <h3 class="text-sm font-semibold mb-2">Lampiran Hasil</h3>
  <a class="inline-flex items-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-white border border-slate-200 hover:bg-slate-50 transition"
  href="{{ Storage::disk('public')->url($submission->result_file_path) }}" target="_blank" rel="noopener">📥 Unduh Lampiran</a>
 </div>
 @endif

 @php
  $totalQuestions = $totalQuestions ?? $assignment->questions()->count();
  $currentIds = $assignment->questions()->pluck('id')->sort()->values();
  $answeredIds = $submission->answers()->pluck('question_id')->sort()->values();
  $hasNewQuestions = $currentIds->diff($answeredIds)->isNotEmpty();
 @endphp

 @if($hasNewQuestions)
 <div class="rounded-2xl border-2 border-violet-200 bg-violet-50 p-4">
  <p class="text-sm text-violet-700 font-semibold">📝 Guru telah menambahkan <strong>{{ $currentIds->diff($answeredIds)->count() }}</strong> soal baru! Kamu bisa mengerjakannya.</p>
  @if(Route::has('student.assignments.show'))
  <a href="{{ route('student.assignments.show', $assignment) }}" class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 rounded-2xl bg-violet-600 text-white font-semibold hover:bg-violet-500 shadow-sm transition">✏️ Kerjakan Soal Baru</a>
  @endif
 </div>
 @endif

 <div class="flex flex-wrap gap-3 pt-4">
  @if(Route::has('student.assignments.index'))
  <a href="{{ route('student.assignments.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 shadow-sm transition">← Kembali ke Daftar Tugas</a>
  @endif
 </div>
</div>
@endsection
