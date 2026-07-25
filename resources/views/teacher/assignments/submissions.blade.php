@extends('layouts.app')

@section('title', 'Submissions untuk: ' . ($assignment->title ?? ''))

{{-- ==================== HERO ==================== --}}
@section('hero')
@php
 // Normalisasi metrik dari paginator/koleksi submissions
 $totalAll = method_exists($submissions, 'total') ? (int) $submissions->total()
  : (method_exists($submissions, 'count') ? (int) $submissions->count()
  : (is_iterable($submissions) ? count($submissions) : 0));

 $pageItems = method_exists($submissions, 'getCollection') ? $submissions->getCollection()
  : (is_iterable($submissions) ? collect($submissions) : collect());

 $gradedCount = $pageItems->filter(fn($s) => filled($s->grade))->count();
 $ungradedCount = max(0, $pageItems->count() - $gradedCount);

 // KONTEKS FILTER GLOBAL (dibawa dari toolbar)
 $ctx = request()->only(['classroom_id','student_id','program_id']);
@endphp

<div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Pengumpulan Tugas (Submissions)"
 subtitle="Tugas: {{ $assignment->title }}"
 class="rounded-3xl"
>
 <div class="grid grid-cols-3 gap-2 sm:gap-3 text-center">
 <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($totalAll) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Total Submissions</div>
 </div>
 <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($gradedCount) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Sudah Dinilai (hal.)</div>
 </div>
 <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($ungradedCount) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Belum Dinilai (hal.)</div>
 </div>
 </div>

 @section('actions')
 <div class="flex flex-wrap items-center gap-2 sm:gap-3">
  {{-- Kelola Audiens --}}
  @if (Route::has('teacher.assignments.audience.edit'))
  <a href="{{ route('teacher.assignments.audience.edit', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
  class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)">
  Kelola Audiens
  </a>
  @endif

  {{-- Builder Soal --}}
  @if (Route::has('teacher.assignments.builder'))
  <a href="{{ route('teacher.assignments.builder', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
  class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-walnut-maple)">
  Builder Soal
  </a>
  @endif

  {{-- Edit Tugas --}}
  @if (Route::has('teacher.assignments.edit'))
  <a href="{{ route('teacher.assignments.edit', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
  class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors">
  Edit Tugas
  </a>
  @endif

  {{-- Kembali ke daftar tugas --}}
  @if (Route::has('teacher.assignments.index'))
  <a href="{{ route('teacher.assignments.index', $ctx) }}"
  class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
   text-slate-800 font-semibold hover:bg-slate-100 transition-colors 
   focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
  <x-icon name="arrow-left" class="w-5 h-5" />
  <span>Kembali ke Daftar Tugas</span>
  </a>
  @endif
 </div>
 @endsection
</div>
@endsection

@section('content')
@php
 // Simpan query aktif agar ikut ke semua link (termasuk pagination)
 $withQuery = request()->query();
@endphp

<div class="space-y-6">

 {{-- ==================== NOTIFIKASI ==================== --}}
 @if (session('success'))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl px-4 py-3 text-sm text-[#6B8A6B] " role="status" aria-live="polite">
  {{ session('success') }}
 </div>
 @endif
 @if ($errors->any())
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl px-4 py-3 text-sm text-[#C49A72]">
  <ul class="list-disc pl-5 space-y-1">
  @foreach ($errors->all() as $e)
   <li>{{ $e }}</li>
  @endforeach
  </ul>
 </div>
 @endif

 {{-- ==================== FILTER ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="!p-0">
 <div class="p-4 sm:p-6">
  <form method="get" action="{{ route('teacher.assignments.submissions', $assignment->id) }}"
   class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
  {{-- Simpan konteks global sebagai hidden --}}
  @foreach($ctx as $k=>$v)
   @if($v !== null && $v !== '') <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
  @endforeach

  {{-- Cari nama siswa --}}
  <label class="block lg:col-span-3">
   <span class="sr-only">Cari nama siswa</span>
   <div class="relative">
   <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/>
    </svg>
   </span>
   <input type="text" name="student_name" value="{{ request('student_name') }}"
    placeholder="Cari nama siswa…"
    class="pl-10 pr-3 py-2 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     bg-white/70 text-sm text-slate-700 
     placeholder-slate-400500
     focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
  </label>

  {{-- Status --}}
  @php $statusFilter = request('status'); @endphp
  <label class="block lg:col-span-2">
   <span class="sr-only">Status</span>
   <select name="status"
    class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     bg-white/70 text-sm text-slate-700 
     focus:outline-none focus:ring-2 focus:ring-brand-400">
   <option value="">Semua Status</option>
   <option value="graded" @selected($statusFilter === 'graded')>Sudah Dinilai</option>
   <option value="submitted" @selected($statusFilter === 'submitted')>Belum Dinilai</option>
   </select>
  </label>

  {{-- Tombol --}}
  <div class="flex items-center gap-2">
   <button
   class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)">
   Filter
   </button>
   @if(request()->hasAny(['student_name','status']))
   <a href="{{ route('teacher.assignments.submissions', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
    class="text-sm font-semibold text-slate-600 underline-offset-2 hover:underline">
    Reset
   </a>
   @endif
  </div>
  </form>
 </div>
 </div>

 {{-- ==================== LIST: TABLE ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="bottom-right" class="!p-0">
 <div class="overflow-x-auto rounded-2xl ring-1 ring-slate-900/10 ">
  <table class="table-clean bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden min-w-full text-sm">
  <thead class="bg-slate-50/80 ">
   <tr class="text-left text-slate-600 ">
   <th class="py-2.5 px-3">Siswa</th>
   <th class="py-2.5 px-3">Dikumpulkan Pada</th>
   <th class="py-2.5 px-3">Tipe</th>
   <th class="py-2.5 px-3">Nilai</th>
   <th class="py-2.5 px-3 w-[360px] text-right">Aksi</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-slate-200/70 text-slate-800 bg-white">
   @forelse ($submissions as $s)
   @php
    $submittedAt = $s->submitted_at ? \Illuminate\Support\Carbon::parse($s->submitted_at) : null;
    $isGraded = filled($s->grade);
    $badgeClass = $isGraded
    ? 'bg-[#EDE6DC] text-[#6B8A6B]500/20 '
    : 'bg-[#F5EEE5] text-[#B8A080]500/20 ';
   @endphp
   @php $hasPaperAnswer = !empty($s->answer_file_path); @endphp
   <tr class="hover:bg-slate-100 transition-colors transition">
    <td class="py-2.5 px-3">
    <a href="{{ route('teacher.assignments.submissions.show', array_merge(['assignment' => $assignment->id, 'submission' => $s->id], $ctx)) }}"
     class="font-semibold text-brand-700300 hover:underline">
     {{ $s->student->name ?? '—' }}
    </a>
    </td>
    <td class="py-2.5 px-3">
    {{ $submittedAt ? $submittedAt->format('d M Y, H:i') : '—' }}
    </td>
    <td class="py-2.5 px-3">
    @if($hasPaperAnswer)
     <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] bg-[#F5EEE5] text-[#B8A080] font-semibold">
      📄 Kertas
     </span>
    @else
     <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] bg-[#EDE6DC] text-[#8B7355] font-semibold">
      💻 Digital
     </span>
    @endif
    </td>
    <td class="py-2.5 px-3">
    @if($isGraded)
     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] {{ $badgeClass }}">
     {{ $s->grade }}
     </span>
    @else
     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] {{ $badgeClass }}">
     Belum dinilai
     </span>
    @endif
    </td>
    <td class="py-2.5 px-3">
    <div class="flex items-center justify-end gap-2">
     <a href="{{ route('teacher.assignments.submissions.show', array_merge(['assignment' => $assignment->id, 'submission' => $s->id], $ctx)) }}"
      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#F0EAE4] text-[#7A6548] hover:bg-[#EDE6DC] transition-colors">
      📋 Review
     </a>
     <form method="post" action="{{ route('teacher.assignments.grade', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
      class="flex items-center gap-1.5">
      @csrf
      <input type="hidden" name="submission_id" value="{{ $s->id }}">
      <input type="number" name="grade" min="0" max="100" step="1"
       value="{{ old('grade', $s->grade) }}"
       class="w-20 rounded-lg border border-slate-200 bg-white text-sm text-slate-800 focus:border-violet-400 focus:ring-1 focus:ring-violet-200 px-2 py-1"
       placeholder="Nilai">
      <button class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-[#EDE6DC] text-[#6B8A6B] hover:bg-[#EDE6DC] transition-colors">
      Simpan
      </button>
     </form>
    </div>
    </td>
   </tr>
   @empty
   <tr>
    <td colspan="4" class="py-7 text-center text-slate-500 ">
    Belum ada tugas yang dikumpulkan.
    </td>
   </tr>
   @endforelse
  </tbody>
  </table>
 </div>

 @if (method_exists($submissions, 'hasPages') && $submissions->hasPages())
  <div class="p-4 sm:p-6">
  {{ $submissions->appends($withQuery)->onEachSide(1)->links() }}
  </div>
 @endif
 </div>

</div>

{{-- AI Bulk Grade Essay --}}
<div class="mt-6 p-4 sm:p-5 bg-gradient-to-r from-[#F0EAE4] to-[#F0EAE4] rounded-2xl border-2 border-[#D4C4B0]">
 <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
  <div>
   <h3 class="text-sm font-bold text-[#7A6548] flex items-center gap-3">🤖 AI Nilai Massal <x-ai-usage-indicator role="teacher" /></h3>
   <p class="text-xs text-[#C4A882]">AI akan menilai SEMUA submission — semua tipe soal (PG, essay, benar/salah, menjodohkan). Termasuk yang sudah dinilai. Objektif & menyeluruh.</p>
  </div>
  <button type="button" id="aiBulkGradeBtn" onclick="aiBulkGrade()"
   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all disabled:opacity-50"
   style="background:var(--grad-maple-cherry)">
   <span id="aiBulkGradeIcon">🚀</span> Nilai Semua Essay dengan AI
  </button>
 </div>
 <div id="aiBulkGradeResult" class="hidden mt-3 p-3 bg-white rounded-xl border border-[#D4C4B0] text-sm max-h-80 overflow-y-auto"></div>
</div>

<script>
async function aiBulkGrade(){
 var b=document.getElementById('aiBulkGradeBtn'),i=document.getElementById('aiBulkGradeIcon'),r=document.getElementById('aiBulkGradeResult');
 if(!confirm('AI akan menilai SEMUA submission (semua tipe soal). Termasuk yang sudah dinilai. Lanjutkan?')) return;
 b.disabled=true;i.textContent='⏳';
 r.className='mt-3 p-3 bg-[#EDE6DC] rounded-xl border border-[#D4C4B0] text-sm max-h-80 overflow-y-auto';
 r.innerHTML='<div class="text-center py-2">AI sedang menilai submission... Mohon tunggu (beberapa detik per siswa).</div>';
 r.classList.remove('hidden');
 try{
  var resp=await fetch('{{ route("teacher.ai.grade.bulk", $assignment->id) }}',{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}});
  var d=await resp.json();
  if(d.success){
   i.textContent='✅';
   r.className='mt-3 p-4 bg-[#EDE6DC] rounded-xl border border-[#D4C4B0] text-sm max-h-80 overflow-y-auto space-y-2';
   var html='<div class="font-bold text-[#6B8A6B]">✅ Selesai! '+d.message+'</div>';
   if(d.data&&d.data.length){d.data.forEach(function(f){html+='<div class="p-2 bg-white rounded-lg"><span class="font-bold text-xs">'+f.student+'</span> — Skor: <span class="font-bold text-[#6B8A6B]">'+f.score+'</span><br><span class="text-xs text-slate-500">💬 '+(f.feedback||'')+'</span></div>';})}
   r.innerHTML=html;
   setTimeout(function(){location.reload()},2000);
  }else{
   i.textContent='❌';r.className='mt-3 p-3 bg-[#F5EEE5] rounded-xl border border-[#E8DFD0] text-sm';
   r.textContent='Gagal: '+(d.error||d.message||'Unknown error');
  }
 }catch(e){i.textContent='❌';r.className='mt-3 p-3 bg-[#F5EEE5] rounded-xl border border-[#E8DFD0] text-sm';r.textContent='Error: '+e.message;}
 finally{b.disabled=false;r.classList.remove('hidden');}
}
</script>

{{-- AI Feedback Massal --}}
<div class="mt-6 p-4 sm:p-5 bg-gradient-to-r from-[#F5EEE5] to-[#F5EEE5] rounded-2xl border-2 border-[#D4C4B0]">
 <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
  <div>
   <h3 class="text-sm font-bold text-[#6B5B4A] flex items-center gap-2">📢 AI Feedback Massal</h3>
   <p class="text-xs text-[#B8A080]">Generate feedback personal untuk SEMUA siswa dalam satu klik.</p>
  </div>
  <button type="button" id="aiFeedbackBtn" onclick="aiMassFeedback()"
   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all disabled:opacity-50"
   style="background:var(--grad-teak-elm)">
   <span id="aiFeedbackIcon">⚡</span> Generate Feedback
  </button>
 </div>
 <div id="aiFeedbackResult" class="hidden mt-3 p-3 bg-white rounded-xl border border-[#D4C4B0] text-sm max-h-80 overflow-y-auto"></div>
</div>

<script>
async function aiMassFeedback(){
 var b=document.getElementById('aiFeedbackBtn'),i=document.getElementById('aiFeedbackIcon'),r=document.getElementById('aiFeedbackResult');
 if(!confirm('Generate feedback personal untuk semua submission? Ini akan memanggil AI untuk setiap siswa.')) return;
 b.disabled=true;i.textContent='⏳';
 r.className='mt-3 p-3 bg-[#EDE6DC] rounded-xl border border-[#D4C4B0] text-sm max-h-80 overflow-y-auto';
 r.innerHTML='<div class="text-center py-2">AI sedang membuat feedback untuk setiap siswa... Mohon tunggu.</div>';
 r.classList.remove('hidden');

 try{
  var resp=await fetch('{{ route("teacher.ai.feedback-mass", $assignment->id) }}',{
   method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}
  });
  var d=await resp.json();
  if(d.success&&d.data){
   i.textContent='✅';
   r.className='mt-3 p-4 bg-[#EDE6DC] rounded-xl border border-[#D4C4B0] text-sm max-h-80 overflow-y-auto space-y-2';
   var html='<div class="font-bold text-[#6B8A6B]">✅ Feedback untuk '+d.data.length+' siswa:</div>';
   d.data.forEach(function(f){
    html+='<div class="p-2 bg-white rounded-lg"><span class="font-bold text-xs">'+f.name+'</span><br><span class="text-xs text-slate-600">💬 '+f.feedback+'</span></div>';
   });
   r.innerHTML=html;
  }else{
   i.textContent='❌';r.className='mt-3 p-3 bg-[#F5EEE5] rounded-xl border border-[#E8DFD0] text-sm';
   r.textContent='Gagal: '+(d.error||'Unknown');
  }
 }catch(e){
  i.textContent='❌';r.className='mt-3 p-3 bg-[#F5EEE5] rounded-xl border border-[#E8DFD0] text-sm';
  r.textContent='Error: '+e.message;
 }finally{b.disabled=false;r.classList.remove('hidden');}
}
</script>
@endsection
