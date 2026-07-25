{{-- resources/views/student/assignments/result.blade.php --}}
@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', 'Hasil: ' . ($assignment->title ?? 'Tugas'))

@section('content')
@php
 use Carbon\Carbon;

 $title       = $assignment->title ?? 'Tugas';
 $programName = $assignment->program->title ?? '—';
 $history     = $history ?? collect();
 $totalQuestions = $totalQuestions ?? 0;

 $submittedAt = $submission->submitted_at
     ? ($submission->submitted_at instanceof Carbon ? $submission->submitted_at : Carbon::parse($submission->submitted_at))
     : null;
 $dueAt = $assignment->due_date
     ? ($assignment->due_date instanceof Carbon ? $assignment->due_date : Carbon::parse($assignment->due_date))
     : null;
 $isLate = ($submittedAt && $dueAt) ? $submittedAt->gt($dueAt) : false;
 $tz = config('app.timezone', 'Asia/Jakarta');

 $questions = $assignment->relationLoaded('questions')
     ? $assignment->questions
     : ($assignment->questions ?? collect());
 $qTotal = method_exists($questions, 'count') ? $questions->count() : (is_iterable($questions) ? count($questions) : 0);

 $score = $submission->score ?? $submission->final_score ?? $submission->grade ?? null;
 $isGraded   = is_numeric($score);
 $hasPaper   = !empty($assignment->paper_file_path);
 $hasAnswer  = !empty($submission->answer_file_path);

 // Tipe tugas
 $hasDigital = $qTotal > 0;

 // Score color
 if ($isGraded) {
     $sc = (float) $score;
     if ($sc >= 80)      { $scoreColor = '#6B8A6B'; $scoreBg = '#EDE6DC'; $scoreText = '#4A3728'; }
     elseif ($sc >= 60)  { $scoreColor = '#C4A882'; $scoreBg = '#F0EAE0'; $scoreText = '#4A3728'; }
     else                { $scoreColor = '#C49A72'; $scoreBg = '#F5EEE5'; $scoreText = '#4A3728'; }
 }

 // New questions check
 $currentIds  = $questions->pluck('id')->sort()->values();
 $answeredIds = $submission->answers()->pluck('question_id')->sort()->values();
 $hasNewQ     = $currentIds->diff($answeredIds)->isNotEmpty();
@endphp

<div class="space-y-5">

 {{-- ============ HERO: Score & Status ============ --}}
 <div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
  title="{{ $title }}"
  subtitle="{{ $programName }}"
  class="rounded-3xl">
  <div class="flex flex-wrap items-center gap-6">

   {{-- Score display --}}
   <div class="flex flex-col items-center justify-center w-24 h-24 rounded-3xl shrink-0"
        @if($isGraded) style="background:{{ $scoreBg }}" @else style="background:#F1F5F9" @endif>
    @if($isGraded)
     <div class="text-3xl font-extrabold leading-none" style="color:{{ $scoreColor }}">
      {{ number_format($sc, 0) }}
     </div>
     <div class="text-[10px] font-bold mt-0.5" style="color:{{ $scoreText }}">/100</div>
    @else
     <div class="text-3xl">⏳</div>
     <div class="text-[10px] font-semibold text-slate-500 mt-0.5 text-center leading-tight">Belum<br>Dinilai</div>
    @endif
   </div>

   {{-- Meta grid --}}
   <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-8 gap-y-2 text-sm flex-1">
    <div>
     <div class="text-xs text-slate-500">Dikumpulkan</div>
     <div class="font-semibold text-slate-800">{{ $submittedAt ? $submittedAt->timezone($tz)->format('d M Y, H:i') : '—' }}</div>
    </div>
    <div>
     <div class="text-xs text-slate-500">Tenggat</div>
     <div class="font-semibold text-slate-800">{{ $dueAt ? $dueAt->timezone($tz)->format('d M Y, H:i') : '—' }}</div>
    </div>
    <div>
     <div class="text-xs text-slate-500">Ketepatan</div>
     <div class="font-semibold {{ $isLate ? 'text-[#C49A72]' : 'text-[#6B8A6B]' }}">
      {{ $isLate ? '⚠ Terlambat' : '✓ Tepat Waktu' }}
     </div>
    </div>
    @if($isGraded)
    <div>
     <div class="text-xs text-slate-500">Nilai</div>
     <div class="font-extrabold text-lg" style="color:{{ $scoreColor }}">{{ number_format($sc, 2) }}</div>
    </div>
    @endif
    @if($hasDigital)
    <div>
     <div class="text-xs text-slate-500">Soal Digital</div>
     <div class="font-semibold text-slate-800">{{ $qTotal }} soal</div>
    </div>
    @endif
    <div>
     <div class="text-xs text-slate-500">Status</div>
     <div class="font-semibold">
      @if($submission->status === 'graded')
       <span class="text-[#6B8A6B]">✓ Sudah Dinilai</span>
      @elseif($submission->status === 'submitted')
       <span class="text-[#B8A080]">⏳ Menunggu Penilaian</span>
      @else
       <span class="text-slate-500">{{ ucfirst($submission->status ?? '—') }}</span>
      @endif
     </div>
    </div>
   </div>
  </div>
 </div>

 {{-- ============ JAWABAN KERTAS ============ --}}
 @if($hasPaper)
 @php
  $ansExt = $hasAnswer ? strtolower(pathinfo($submission->answer_file_path, PATHINFO_EXTENSION)) : null;
  $ansIsImg = $hasAnswer && in_array($ansExt, ['jpg','jpeg','png','webp','heic']);
  $ansIsPdf = $hasAnswer && $ansExt === 'pdf';
  $uploadCount = (int) ($submission->answer_upload_count ?? 0);
  $uploadLimitReached = $uploadCount >= 3 && !$submission->override_upload_limit;
 @endphp
 <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 overflow-hidden"
      style="border-left: 4px solid {{ $hasAnswer ? '#6B8A6B' : '#C49A72' }}">
  <div class="p-5">
   <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
    📤 Jawaban Kertas
    @if($hasAnswer)
     <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#EDE6DC] text-[#6B5B4A]">✓ Sudah Dikirim</span>
    @else
     <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#F5EEE5] text-[#C49A72]">Belum Dikirim</span>
    @endif
   </h3>
   <p class="text-[11px] text-slate-400 mb-4">Upload ke-{{ $uploadCount }}/3</p>

   @if($hasAnswer)
    {{-- Image preview --}}
    @if($ansIsImg)
    <div class="mb-4 rounded-2xl overflow-hidden bg-slate-50 border border-slate-100"
         x-data="{ zoom: false }" @click="zoom=true">
     <img src="{{ Storage::disk('public')->url($submission->answer_file_path) }}"
          alt="Jawaban kertas"
          class="w-full max-h-64 object-contain cursor-zoom-in hover:opacity-90 transition">
     <p class="text-center text-xs text-slate-400 py-2">Klik untuk memperbesar</p>
     {{-- Zoom modal --}}
     <div x-show="zoom" @click.self="zoom=false" x-cloak
          class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
      <div class="relative max-w-5xl w-full">
       <button @click="zoom=false" class="absolute -top-10 right-0 text-white/80 hover:text-white text-3xl leading-none">✕</button>
       <img src="{{ Storage::disk('public')->url($submission->answer_file_path) }}"
            alt="Jawaban kertas" class="w-full rounded-2xl shadow-2xl">
      </div>
     </div>
    </div>
    @elseif($ansIsPdf)
    <div class="mb-4 rounded-2xl overflow-hidden border border-slate-200">
     <iframe src="{{ Storage::disk('public')->url($submission->answer_file_path) }}"
             class="w-full" style="height:50vh" title="Jawaban kertas PDF"></iframe>
    </div>
    @endif

    <div class="flex items-center gap-3 flex-wrap">
     <a href="{{ Storage::disk('public')->url($submission->answer_file_path) }}"
        target="_blank" rel="noopener"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#F8F3EC] text-[#7A6548] text-sm font-semibold border border-[#EDE6DC] hover:bg-[#EDE6DC] transition">
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Download Jawaban
     </a>
     @if(!$uploadLimitReached)
     <a href="{{ route('student.assignments.show', $assignment->id) }}"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
      🔄 Ganti / Upload Ulang
     </a>
     @endif
    </div>

    @if($uploadLimitReached)
    <p class="mt-3 text-xs text-[#B8A080] bg-[#F5EEE5] rounded-xl px-3 py-2 inline-flex items-center gap-2">
     ⏳ Kamu sudah mencapai batas upload ({{ $uploadCount }}×). Hubungi guru untuk mendapatkan izin upload ulang.
    </p>
    @endif

    @if(!$isGraded)
    <p class="mt-3 text-xs text-[#B8A080] bg-[#F5EEE5] rounded-xl px-3 py-2 inline-flex items-center gap-2">
     ⏳ Guru sedang memeriksa jawaban kertas kamu. Nilai akan muncul setelah penilaian selesai.
    </p>
    @endif

   @else
    {{-- Belum upload --}}
    <div class="text-center py-6">
     <p class="text-3xl mb-2">📷</p>
     <p class="text-sm font-semibold text-slate-700 mb-1">Kamu belum mengirim jawaban kertas</p>
     <p class="text-xs text-slate-400 mb-4">Upload foto atau scan jawaban kamu agar guru bisa menilai.</p>
     @if($uploadLimitReached)
     <p class="text-xs text-[#B8A080] bg-[#F5EEE5] rounded-xl px-3 py-2 inline-flex items-center gap-2">
      ⏳ Batas upload ({{ $uploadCount }}×) tercapai. Hubungi guru untuk mendapatkan izin upload ulang.
     </p>
     @else
     <a href="{{ route('student.assignments.show', $assignment->id) }}"
        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white font-semibold text-sm shadow-md hover:shadow-lg transition"
        style="background:var(--grad-oak-walnut)">
      📤 Upload Jawaban Sekarang
     </a>
     @endif
    </div>
   @endif
  </div>
 </div>
 @endif

 {{-- ============ JAWABAN SOAL DIGITAL ============ --}}
 @if($hasDigital && $submission->relationLoaded('answers') && $submission->answers->isNotEmpty())
 @php $answers = $submission->answers; @endphp
 <div class="space-y-4">
  @foreach($questions as $idx => $q)
  @php
   $ans = $answers->firstWhere('question_id', $q->id);
   if (!$ans) continue;
   $isObj = in_array($q->type, ['multiple_choice','true_false','matching']);
   $opts = collect($q->options ?? []);
   $correctIds = $opts->where('is_correct', true)->pluck('id');
   $pickedIds = collect($ans->selected_option_ids ?? []);
   $isRight = $isObj ? ($pickedIds->diff($correctIds)->isEmpty() && $correctIds->diff($pickedIds)->isEmpty()) : null;
  @endphp
  <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 overflow-hidden">
   {{-- Header --}}
   <div class="flex items-center justify-between gap-3 px-5 py-3 bg-slate-50/80 border-b border-slate-100">
    <div class="flex items-center gap-3">
     <span class="w-7 h-7 rounded-full grid place-items-center text-xs font-extrabold" style="background:var(--grad-oak-walnut);color:#fff">{{ $idx + 1 }}</span>
     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold
      {{ $q->type === 'multiple_choice' ? 'bg-[#F0EAE4] text-[#7A6548]' : '' }}
      {{ $q->type === 'true_false' ? 'bg-[#EDE6DC] text-[#6B5B4A]' : '' }}
      {{ $q->type === 'short_answer' ? 'bg-[#F5EEE5] text-[#B8A080]' : '' }}
      {{ $q->type === 'essay' ? 'bg-[#F5EEE5] text-[#B08050]' : '' }}
      {{ $q->type === 'file_upload' ? 'bg-[#EDE6DC] text-[#7A6548]' : '' }}
      {{ $q->type === 'matching' ? 'bg-[#F0EAE4] text-[#7A6548]' : '' }}">
      {{ ['multiple_choice'=>'PG','true_false'=>'B/S','short_answer'=>'Singkat','essay'=>'Esai','file_upload'=>'File','matching'=>'Jodohkan'][$q->type] ?? $q->type }}
     </span>
     <span class="text-xs text-slate-400">{{ $q->points }} poin</span>
    </div>
    @if($isObj)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold
     {{ $isRight ? 'bg-[#EDE6DC] text-[#6B5B4A]' : ($isRight === false ? 'bg-[#F5EEE5] text-[#B08050]' : 'bg-[#F5EEE5] text-[#B8A080]') }}">
     {{ $isRight ? '✔ Benar' : ($isRight === false ? '✖ Salah' : '—') }}
    </span>
    @endif
   </div>
   {{-- Body --}}
   <div class="p-5">
    <p class="text-sm text-slate-800 leading-relaxed font-medium">{!! nl2br(e($q->prompt)) !!}</p>
    <div class="mt-3 pt-3 border-t border-slate-100">
     <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Jawaban Kamu</h4>

     @if($isObj && $opts->isNotEmpty())
      <div class="space-y-1.5">
       @foreach($opts as $opt)
        @php $picked = $pickedIds->contains($opt->id); @endphp
        <div class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm
         {{ $opt->is_correct ? 'bg-[#EDE6DC] border border-[#D4C4B0]' : '' }}
         {{ $picked && !$opt->is_correct ? 'bg-[#F5EEE5] border border-rose-100' : '' }}">
         <span class="shrink-0">
          @if($opt->is_correct) <span class="text-[#6B8A6B] font-bold">✔</span>
          @elseif($picked) <span class="text-[#C49A72] font-bold">✖</span>
          @else <span class="w-3 h-3 rounded-full border-2 border-slate-300 inline-block"></span>
          @endif
         </span>
         <span class="{{ $opt->is_correct ? 'font-semibold text-[#5A7A5A]' : 'text-slate-700' }}">{{ $opt->text }}</span>
        </div>
       @endforeach
      </div>
     @elseif($q->type === 'file_upload')
      @if(!empty($ans->answer_file_path))
       @php $exists = Storage::disk('public')->exists($ans->answer_file_path); @endphp
       <a href="{{ $exists ? Storage::disk('public')->url($ans->answer_file_path) : '#' }}" target="_blank" rel="noopener"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#EDE6DC] text-[#6B5B4A] text-sm font-semibold border border-[#D4C4B0] hover:bg-[#EDE6DC] transition">
        📎 Unduh Berkas Jawaban
       </a>
       @unless($exists) <p class="mt-2 text-xs text-[#B8A080]">⚠ Berkas tidak ditemukan.</p> @endunless
      @else
       <p class="text-sm text-slate-400 italic">Tidak ada file diupload untuk soal ini.</p>
      @endif
     @else
      <div class="bg-slate-50 rounded-2xl p-4 text-sm text-slate-800 whitespace-pre-wrap leading-relaxed">
       {{ $ans->answer_text ?: '—' }}
      </div>
     @endif
    </div>
   </div>
  </div>
  @endforeach
 </div>
 @endif

 {{-- ============ FEEDBACK ============ --}}
 @if(!empty($submission->feedback))
 <div class="card-soft" variant="cool" density="soft" position="bottom-left">
  <h3 class="text-sm font-bold text-slate-800 mb-2 flex items-center gap-2">💬 Feedback Guru</h3>
  <div class="text-sm text-slate-700 leading-relaxed">
   {!! nl2br(e($submission->feedback)) !!}
  </div>
 </div>
 @endif

 {{-- ============ LAMPIRAN HASIL ============ --}}
 @if(!empty($submission->result_file_path))
 <div class="card-soft" variant="default" density="soft" position="top-left">
  <h3 class="text-sm font-semibold mb-2">📎 Lampiran Hasil</h3>
  <a class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-sm font-semibold bg-white border border-slate-200 hover:bg-slate-50 transition"
   href="{{ Storage::disk('public')->url($submission->result_file_path) }}" target="_blank" rel="noopener">
   📥 Unduh Lampiran
  </a>
 </div>
 @endif

 {{-- ============ RIWAYAT ============ --}}
 @if($history->count() > 1)
 <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 p-5">
  <h3 class="font-bold text-slate-800 flex items-center gap-2 mb-3 text-sm">📋 Riwayat Pengerjaan ({{ $history->count() }}×)</h3>
  <div class="space-y-2">
   @foreach($history as $h)
   <div class="flex items-center gap-3 p-3 rounded-2xl {{ $h->id === $submission->id ? 'bg-[#F8F3EC] border border-[#EDE6DC]' : 'bg-slate-50' }}">
    <span class="text-lg shrink-0">{{ $h->id === $submission->id ? '📌' : '📝' }}</span>
    <div class="flex-1 min-w-0">
     <div class="text-sm font-bold text-slate-700 truncate">
      {{ $h->submitted_at ? \Carbon\Carbon::parse($h->submitted_at)->format('d M Y, H:i') : '—' }}
      @if($h->id === $submission->id) <span class="text-xs text-[#8B7355] font-semibold">(terbaru)</span> @endif
     </div>
     <div class="text-xs text-slate-400">
      Skor: {{ is_numeric($h->score) ? number_format((float)$h->score, 1) : '—' }}
      @if($hasDigital) · {{ $h->answers_count }}/{{ $totalQuestions }} soal @endif
     </div>
    </div>
   </div>
   @endforeach
  </div>
 </div>
 @endif

 {{-- ============ SOAL BARU ============ --}}
 @if($hasNewQ)
 <div class="rounded-3xl border-2 border-[#E8DFD0] bg-[#F5F0EA] p-5">
  <p class="text-sm text-[#7A6548] font-semibold mb-3">
   ✏️ Guru telah menambahkan <strong>{{ $currentIds->diff($answeredIds)->count() }}</strong> soal baru! Kamu bisa mengerjakannya.
  </p>
  <a href="{{ route('student.assignments.show', $assignment) }}"
     class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#BEA58A] text-white font-semibold text-sm hover:bg-[#A88B6A] shadow-sm transition">
   ✏️ Kerjakan Soal Baru
  </a>
 </div>
 @endif

 {{-- ============ ACTIONS ============ --}}
 <div class="flex flex-wrap gap-3 pt-1">
  <a href="{{ route('student.assignments.index') }}"
     class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 shadow-sm transition">
   ← Kembali ke Daftar Tugas
  </a>
  @if($hasNewQ)
  <a href="{{ route('student.assignments.show', $assignment) }}"
     class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#BEA58A] text-white font-semibold text-sm shadow-sm hover:bg-[#A88B6A] transition">
   ✏️ Kerjakan Soal Baru
  </a>
  @elseif($hasPaper && !$hasAnswer && !$uploadLimitReached)
  <a href="{{ route('student.assignments.show', $assignment) }}"
     class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white font-semibold text-sm shadow-md hover:shadow-lg transition"
     style="background:var(--grad-oak-walnut)">
   📤 Upload Jawaban Kertas
  </a>
  @elseif($hasPaper && $hasAnswer && !$uploadLimitReached)
  <a href="{{ route('student.assignments.show', $assignment) }}"
     class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
   🔄 Ganti Upload
  </a>
  @endif
 </div>

</div>
@endsection
