{{-- resources/views/teacher/assignments/show_submission.blade.php --}}
@php
 use Illuminate\Support\Facades\Storage;

 $questions = collect($assignment->questions ?? []);
 $answers  = collect($submission->answers ?? []);
 $objectiveTypes = ['multiple_choice','true_false','matching'];
 $objectiveQs = $questions->filter(fn($q) => in_array($q->type, $objectiveTypes, true));

 $calcCorrect = function($q) use ($answers) {
  $ans = $answers->firstWhere('question_id', $q->id);
  $picked = collect($ans?->selected_option_ids ?? []);
  $correct = collect($q->options ?? [])->where('is_correct', true)->pluck('id');
  return $picked->diff($correct)->isEmpty() && $correct->diff($picked)->isEmpty();
 };

 $correctCount  = $objectiveQs->reduce(fn($c,$q) => $c + ($calcCorrect($q) ? 1 : 0), 0);
 $objectiveCount = $objectiveQs->count();
 $totalCount     = $questions->count();
 $submittedAt    = $submission->submitted_at ? \Illuminate\Support\Carbon::parse($submission->submitted_at) : null;
 $isGraded       = filled($submission->grade ?? null);
 $hasEssay       = $questions->contains(fn($q) => !in_array($q->type, $objectiveTypes) && $q->type !== 'file_upload');
 $ctx            = request()->only(['classroom_id','student_id','program_id']);
@endphp

@extends('layouts.app')

@section('title', 'Review: ' . ($submission->student->name ?? 'Siswa'))

@section('hero')
<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 title="Review Jawaban" subtitle="{{ $assignment->title }}" class="rounded-3xl">
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
  <div><div class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ $submission->student->name ?? '—' }}</div><div class="text-xs text-slate-500">Siswa</div></div>
  <div><div class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ number_format($totalCount) }}</div><div class="text-xs text-slate-500">Total Soal</div></div>
  <div><div class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ number_format($correctCount) }}/{{ $objectiveCount }}</div><div class="text-xs text-slate-500">Benar (Objektif)</div></div>
  <div>
   <div class="text-xl sm:text-2xl font-extrabold {{ $isGraded ? 'text-[#6B8A6B]' : 'text-[#B8A080]' }}">
    {{ $isGraded ? $submission->grade : '—' }}
   </div>
   <div class="text-xs text-slate-500">{{ $isGraded ? 'Nilai' : 'Belum Dinilai' }}</div>
  </div>
 </div>

 @section('actions')
 <div class="flex flex-wrap items-center gap-2">
  @if(Route::has('teacher.assignments.submissions'))
  <a href="{{ route('teacher.assignments.submissions', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 shadow-sm transition">
   <x-icon name="arrow-left" class="w-5 h-5"/> Kembali ke Submissions
  </a>
  @endif
  @if($hasEssay && !$isGraded)
  <button type="button" onclick="aiGradeSubmission()"
   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-bold text-white shadow-md hover:shadow-lg transition disabled:opacity-50"
   style="background:var(--grad-oak-walnut)">
   <span id="aiGradeIcon">🤖</span> Nilai AI
  </button>
  @endif
 </div>
 @endsection
</div>
@endsection

@section('content')
<div class="space-y-6">

 {{-- AI Result --}}
 <div id="aiGradeResult" class="hidden p-4 bg-white rounded-2xl border-2 border-[#D4C4B0] text-sm space-y-2"></div>

 {{-- Summary Cards --}}
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <div class="bg-white rounded-2xl border-2 border-slate-100 p-4">
   <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Program</h4>
   <p class="mt-1 text-sm font-bold text-slate-800">{{ $assignment->program->title ?? '—' }}</p>
  </div>
  <div class="bg-white rounded-2xl border-2 border-slate-100 p-4">
   <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Dikumpulkan</h4>
   <p class="mt-1 text-sm font-bold text-slate-800">{{ $submittedAt ? $submittedAt->format('d M Y, H:i') : '—' }}</p>
  </div>
  <div class="bg-white rounded-2xl border-2 border-slate-100 p-4">
   <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Tenggat</h4>
   <p class="mt-1 text-sm font-bold text-slate-800">{{ $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('d M Y, H:i') : '—' }}</p>
  </div>
 </div>

 {{-- ===== JAWABAN KERTAS ===== --}}
 @if(!empty($submission->answer_file_path))
 @php
  $ansPath = $submission->answer_file_path;
  $ansExt  = strtolower(pathinfo($ansPath, PATHINFO_EXTENSION));
  $ansUrl  = Storage::disk('public')->exists($ansPath) ? Storage::url($ansPath) : null;
  $isImage = in_array($ansExt, ['jpg','jpeg','png','webp','heic']);
  $uploadCount = (int) ($submission->answer_upload_count ?? 0);
  $uploadLimitHit = $uploadCount >= 3 && !$submission->override_upload_limit;
 @endphp
 <div class="bg-white rounded-2xl border-2 border-[#D4C4B0] overflow-hidden">
  <div class="flex items-center gap-3 px-5 py-3 bg-[#F5EEE5] border-b border-[#D4C4B0]">
   <span class="text-xl">📄</span>
   <div>
    <h3 class="text-sm font-bold text-[#6B5B4A]">Jawaban Kertas</h3>
    <p class="text-xs text-[#B8A080]">Siswa mengupload jawaban dalam format {{ strtoupper($ansExt) }}</p>
    <p class="text-xs text-[#C4A882] mt-0.5">Upload ke-{{ $uploadCount }}/3</p>
   </div>
   @if($ansUrl)
   <a href="{{ $ansUrl }}" target="_blank" download
    class="ml-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F5EEE5] text-[#6B5B4A] text-xs font-bold hover:bg-[#E8DFD0] transition-colors">
    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
    Download
   </a>
   @endif
  </div>
  @if($uploadLimitHit)
  <div class="flex items-center gap-2 px-5 py-2 bg-[#F5EEE5]/50 border-b border-[#D4C4B0]">
   <span class="text-xs text-[#7A6548]">⚠ Siswa telah mencapai batas upload ({{ $uploadCount }}×).</span>
   <form method="post" action="{{ route('teacher.assignments.allow-reupload', ['assignment' => $assignment->id] + $ctx) }}" class="ml-auto">
    @csrf
    <input type="hidden" name="submission_id" value="{{ $submission->id }}">
    <button class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-[#B8A080] text-white text-xs font-bold hover:bg-[#A88B6A] transition-colors">
     🔄 Izinkan Upload Ulang
    </button>
   </form>
  </div>
  @endif
  <div class="p-5">
   @if(!$ansUrl)
    <p class="text-sm text-[#B8A080]">⚠ File tidak ditemukan di storage.</p>
   @elseif($isImage)
    <a href="{{ $ansUrl }}" target="_blank" rel="noopener">
     <img src="{{ $ansUrl }}" alt="Jawaban kertas {{ $submission->student->name ?? '' }}"
      class="w-full max-h-[70vh] object-contain rounded-xl border border-slate-100 hover:shadow-lg transition-shadow cursor-zoom-in">
    </a>
    <p class="text-xs text-slate-400 mt-2 text-center">Klik gambar untuk membuka ukuran penuh</p>
   @elseif($ansExt === 'pdf')
    <div class="w-full rounded-xl overflow-hidden border border-slate-200" style="height:65vh">
     <iframe src="{{ $ansUrl }}" class="w-full h-full" title="Jawaban PDF"></iframe>
    </div>
   @else
    <a href="{{ $ansUrl }}" target="_blank"
     class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
     📎 Buka File Jawaban
    </a>
   @endif
  </div>
 </div>
 @endif

 {{-- ===== SOAL KERTAS (hanya info kalau ada di tugas) ===== --}}
 @if(!empty($assignment->paper_file_path) && empty($submission->answer_file_path))
 <div class="bg-[#F5EEE5] rounded-2xl border border-[#D4C4B0] px-5 py-4">
  <p class="text-sm text-[#7A6548] font-semibold">⏳ Tugas ini memiliki soal kertas, tapi siswa belum mengupload jawaban.</p>
 </div>
 @endif

 {{-- Questions & Answers --}}
 <div class="space-y-4">
  @forelse($questions as $idx => $q)
  @php
   $ans = $answers->firstWhere('question_id', $q->id);
   $pickedIds = collect($ans?->selected_option_ids ?? []);
   $opts = collect($q->options ?? []);
   $correctIds = $opts->where('is_correct', true)->pluck('id');
   $isObj  = in_array($q->type, $objectiveTypes, true);
   $isRight = $isObj ? ($pickedIds->diff($correctIds)->isEmpty() && $correctIds->diff($pickedIds)->isEmpty()) : null;
  @endphp

  <div class="bg-white rounded-2xl border-2 border-slate-100 overflow-hidden">
   {{-- Question header --}}
   <div class="flex items-center justify-between gap-3 px-5 py-3 bg-slate-50/80 border-b border-slate-100">
    <div class="flex items-center gap-3">
     <span class="w-7 h-7 rounded-full grid place-items-center text-xs font-extrabold bg-slate-200 text-slate-700">{{ $idx + 1 }}</span>
     <span class="text-sm font-semibold text-slate-800">{{ ucwords(str_replace('_',' ',$q->type)) }}</span>
     <span class="text-xs text-slate-400">{{ $q->points }} poin</span>
    </div>
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold
     {{ $isObj ? ($isRight ? 'bg-[#EDE6DC] text-[#6B8A6B]' : ($isRight === false ? 'bg-[#F5EEE5] text-[#C49A72]' : 'bg-[#F5EEE5] text-[#B8A080]')) : 'bg-[#EDE6DC] text-[#6B5B4A]' }}">
     {{ $isObj ? ($isRight ? '✔ Benar' : ($isRight === false ? '✖ Salah' : '—')) : 'Esai' }}
    </span>
   </div>

   {{-- Question body --}}
   <div class="p-5">
    <p class="text-sm text-slate-800 leading-relaxed">{!! nl2br(e($q->prompt)) !!}</p>

    {{-- Answer section --}}
    <div class="mt-4 pt-4 border-t border-slate-100">
     <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Jawaban Siswa</h4>

     @if($isObj)
      <div class="space-y-1.5">
       @foreach($opts as $opt)
        @php $picked = $pickedIds->contains($opt->id); @endphp
        <div class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm
         {{ $opt->is_correct ? 'bg-[#EDE6DC] border border-[#D4C4B0]' : '' }}
         {{ $picked && !$opt->is_correct ? 'bg-[#F5EEE5] border border-rose-100' : '' }}">
         <span class="w-5 text-center shrink-0">
          @if($opt->is_correct) <span class="text-[#6B8A6B] font-bold">✔</span>
          @elseif($picked) <span class="text-[#C49A72] font-bold">✖</span>
          @else <span class="w-3 h-3 rounded-full border-2 border-slate-300 inline-block"></span>
          @endif
         </span>
         <span class="{{ $opt->is_correct ? 'font-semibold text-[#5A7A5A]' : 'text-slate-700' }}">{{ $opt->text }}</span>
         @if($picked) <span class="text-[10px] text-slate-400 ml-auto">dipilih</span> @endif
         @if($opt->is_correct) <span class="text-[10px] text-[#6B8A6B] ml-auto font-semibold">jawaban benar</span> @endif
        </div>
       @endforeach
      </div>
     @elseif($q->type === 'file_upload')
      @if(!empty($ans?->answer_file_path))
       @php $exists = Storage::disk('public')->exists($ans->answer_file_path); @endphp
       <a href="{{ $exists ? Storage::url($ans->answer_file_path) : '#' }}" target="_blank" rel="noopener"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
        📎 Lihat Berkas Jawaban
       </a>
       @unless($exists) <p class="mt-2 text-xs text-[#B8A080]">Berkas tidak ditemukan.</p> @endunless
      @else
       <p class="text-sm text-slate-400">Siswa tidak mengunggah berkas.</p>
      @endif
     @else
      <div class="bg-slate-50 rounded-xl p-4 text-sm text-slate-800 whitespace-pre-wrap leading-relaxed">
       {{ $ans?->answer_text ?: '—' }}
      </div>
     @endif
    </div>
   </div>
  </div>
  @empty
  <p class="p-8 text-center text-sm text-slate-500">Tidak ada pertanyaan pada tugas ini.</p>
  @endforelse
 </div>

 {{-- Back --}}
 <div class="text-center pt-2">
  @if(Route::has('teacher.assignments.submissions'))
  <a href="{{ route('teacher.assignments.submissions', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-slate-100 text-sm font-semibold text-slate-600 hover:bg-slate-200 transition">
   ← Kembali ke Daftar Submission
  </a>
  @endif
 </div>

</div>
@endsection

@push('scripts')
<script>
async function aiGradeSubmission(){
 var b=document.getElementById('aiGradeBtn'),i=document.getElementById('aiGradeIcon'),r=document.getElementById('aiGradeResult');
 b.disabled=true;i.textContent='⏳';
 r.className='p-4 bg-[#EDE6DC] rounded-2xl border-2 border-[#D4C4B0] text-sm space-y-2';
 r.innerHTML='<div class="flex items-center gap-3"><div class="animate-spin w-4 h-4 border-2 border-[#C4A882] border-t-transparent rounded-full"></div><span class="text-[#6B5B4A] font-semibold">AI sedang menilai jawaban essay...</span></div>';
 r.scrollIntoView({behavior:'smooth'});

 try{
  var resp=await fetch('{{ route("teacher.ai.grade.submission", $submission->id) }}',{
   method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}
  });
  var d=await resp.json();
  if(d.success&&d.data){
   var g=d.data;
   i.textContent='✅';
   r.className='p-5 bg-white rounded-2xl border-2 border-[#D4C4B0] text-sm space-y-3';
   var h='<div class="flex items-center gap-3"><div class="text-3xl font-extrabold text-[#6B8A6B]">'+g.score+'<span class="text-base font-normal text-slate-400">/'+g.max_score+'</span></div><div class="text-xs text-slate-400">via '+d.model+'</div></div>';
   h+='<p class="text-slate-700">💬 '+g.feedback+'</p>';
   if(g.strengths&&g.strengths.length) h+='<div class="space-y-1"><div class="text-xs font-bold text-[#6B8A6B]">✅ Kelebihan</div><div class="text-xs text-[#6B8A6B]">'+g.strengths.join('<br>')+'</div></div>';
   if(g.areas_to_improve&&g.areas_to_improve.length) h+='<div class="space-y-1"><div class="text-xs font-bold text-[#B8A080]">📌 Perlu Ditingkatkan</div><div class="text-xs text-[#7A6548]">'+g.areas_to_improve.join('<br>')+'</div></div>';
   r.innerHTML=h;
  }else{
   i.textContent='❌';r.className='p-4 bg-[#F5EEE5] rounded-2xl border-2 border-[#E8DFD0] text-sm text-[#C49A72]';
   r.textContent='Gagal: '+(d.error||'Unknown');
  }
 }catch(e){
  i.textContent='❌';r.className='p-4 bg-[#F5EEE5] rounded-2xl border-2 border-[#E8DFD0] text-sm text-[#C49A72]';
  r.textContent='Error: '+e.message;
 }finally{b.disabled=false;}
}
</script>
@endpush
