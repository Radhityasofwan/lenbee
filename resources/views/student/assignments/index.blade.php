@extends('layouts.app')
@section('title', 'Tugas Saya')

@section('content')
@php
 $q           = trim($q ?? request('q', ''));
 $assignments = $assignments ?? collect();
 $submissions = $submissions ?? [];

 $total = method_exists($assignments, 'total') ? $assignments->total() : $assignments->count();

 $cntDone = 0; $cntOverdue = 0; $cntPending = 0;
 foreach ($assignments as $a) {
     $sub  = $submissions[$a->id] ?? null;
     $done = in_array($sub?->status, ['submitted','graded']) || !empty($sub?->answer_file_path);
     if ($done) $cntDone++;
     elseif (!empty($a->due_date) && $a->due_date->isPast()) $cntOverdue++;
     else $cntPending++;
 }
@endphp

<div class="space-y-6">

 {{-- ============ HERO ============ --}}
 <div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
  title="Tugas Saya"
  subtitle="{{ $q !== '' ? 'Hasil pencarian: &quot;'.$q.'&quot;' : 'Semua tugas yang ditugaskan kepada Anda' }}"
  class="rounded-3xl">
  <div class="grid grid-cols-4 gap-3 text-center">
   <div>
    <div class="text-2xl font-extrabold text-slate-900">{{ $total }}</div>
    <div class="text-xs text-slate-500">Total</div>
   </div>
   <div>
    <div class="text-2xl font-extrabold text-[#6B8A6B]">{{ $cntDone }}</div>
    <div class="text-xs text-slate-500">Selesai</div>
   </div>
   <div>
    <div class="text-2xl font-extrabold text-[#C4A882]">{{ $cntPending }}</div>
    <div class="text-xs text-slate-500">Perlu Dikerjakan</div>
   </div>
   <div>
    <div class="text-2xl font-extrabold text-[#C49A72]">{{ $cntOverdue }}</div>
    <div class="text-xs text-slate-500">Terlambat</div>
   </div>
  </div>
 </div>

 {{-- ============ SEARCH ============ --}}
 <div class="card-soft" variant="default" density="soft" position="top-right">
  <form method="get" class="flex flex-col sm:flex-row gap-3">
   <div class="flex-1 relative">
    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
    </span>
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul tugas…"
     class="w-full pl-9 pr-3 py-2.5 rounded-2xl border-2 border-[#f0ece6] bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
   </div>
   <div class="flex gap-2 shrink-0">
    <button type="submit"
     class="px-5 py-2.5 rounded-2xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 transition">
     Cari
    </button>
    @if($q !== '')
    <a href="{{ route('student.assignments.index') }}"
     class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-slate-600 font-semibold text-sm hover:bg-slate-50 transition">
     Reset
    </a>
    @endif
   </div>
  </form>
 </div>

 {{-- ============ CARDS ============ --}}
 @if($assignments->isEmpty())
  <div class="text-center py-16">
   <p class="text-4xl mb-3">📭</p>
   <p class="text-slate-500 font-semibold">Tidak ada tugas{{ $q !== '' ? ' yang cocok dengan pencarian' : '' }}.</p>
  </div>
 @else
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
   @foreach($assignments as $a)
   @php
    $sub        = $submissions[$a->id] ?? null;
    $isPaper    = !empty($a->paper_file_path);
    $isDigital  = ($a->questions_count ?? 0) > 0;
    $isLocked   = !empty($a->is_locked);

    $paperDone   = !empty($sub?->answer_file_path);
    $digitalDone = in_array($sub?->status, ['submitted','graded']);
    $isSubmitted = $paperDone || $digitalDone;
    $isOverdue   = !$isSubmitted && !empty($a->due_date) && $a->due_date->isPast();
    $isDueSoon   = !$isSubmitted && !$isOverdue && !empty($a->due_date) && $a->due_date->diffInHours(now()) <= 48 && $a->due_date->isFuture();

    $answeredCount = $sub?->answers_count ?? 0;
    $qTotal        = $a->questions_count ?? 0;
    $hasNewQ       = $isSubmitted && $isDigital && $qTotal > $answeredCount;

    // Border color (left accent)
    if ($isLocked)        $borderCol = '#94A3B8';
    elseif ($isSubmitted) $borderCol = '#6B8A6B';
    elseif ($isOverdue)   $borderCol = '#C49A72';
    elseif ($isDueSoon)   $borderCol = 'var(--oak)';
    elseif ($sub)         $borderCol = '#B09EB0';
    else                  $borderCol = '#CBD5E1';

    // Due date display
    $dueText  = $a->due_date?->format('d M Y, H:i') ?? null;
    if (!$dueText)                      { $dueClass = 'text-slate-400'; }
    elseif ($isSubmitted)               { $dueClass = 'text-[#6B8A6B]'; }
    elseif ($isOverdue)                 { $dueClass = 'text-[#C49A72] font-semibold'; }
    elseif ($isDueSoon)                 { $dueClass = 'text-[#B8A080] font-semibold'; }
    else                                { $dueClass = 'text-slate-500'; }
   @endphp

   <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 overflow-hidden flex flex-col transition-shadow hover:shadow-md"
        style="border-left: 4px solid {{ $borderCol }}">

    <div class="p-5 flex-1 space-y-3">

     {{-- Badges --}}
     <div class="flex items-start justify-between gap-2">
      <div class="flex flex-wrap gap-1.5">
       @if($isPaper)
        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#F5EEE5] text-[#B8A080]">📄 Kertas</span>
       @endif
       @if($isDigital)
        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EDE6DC] text-[#7A6548]">💻 Digital</span>
       @endif
       @if(!$isPaper && !$isDigital)
        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EDE6DC] text-[#8B7355]">— Tanpa Soal</span>
       @endif
      </div>
      @if($isLocked)
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EDE6DC] text-[#8B7355] shrink-0">🔒 Terkunci</span>
      @endif
     </div>

     {{-- Title --}}
     <h3 class="font-bold text-slate-800 text-[15px] leading-snug">{{ $a->title }}</h3>

     {{-- Program --}}
     <p class="text-xs text-slate-500 flex items-center gap-1.5">
      <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
      {{ $a->program->title ?? '—' }}
     </p>

     {{-- Digital progress bar --}}
     @if($isDigital && $qTotal > 0)
     @php $pct = $qTotal > 0 ? min(100, round($answeredCount / $qTotal * 100)) : 0; @endphp
     <div>
      <div class="flex justify-between text-[10px] text-slate-400 mb-1">
       <span>Soal digital</span>
       <span>{{ $answeredCount }}/{{ $qTotal }}</span>
      </div>
      <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
       <div class="h-full rounded-full transition-all duration-500"
            style="width:{{ $pct }}%; background:{{ $digitalDone ? '#6B8A6B' : '#B09EB0' }}"></div>
      </div>
     </div>
     @endif

     {{-- Paper status micro --}}
     @if($isPaper)
     <p class="text-[10px] flex items-center gap-1.5 {{ $paperDone ? 'text-[#6B8A6B] font-semibold' : 'text-slate-400' }}">
      @if($paperDone)
       <span class="w-3.5 h-3.5 rounded-full bg-[#D4C4B0] flex items-center justify-center shrink-0">
        <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
       </span>
       Jawaban kertas sudah dikirim
      @else
       <span class="w-3.5 h-3.5 rounded-full bg-slate-200 shrink-0"></span>
       Jawaban kertas belum dikirim
      @endif
     </p>
     @endif

     {{-- Due date --}}
     @if($dueText)
     <p class="text-xs {{ $dueClass }} flex items-center gap-1.5">
      <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      @if($isOverdue) Terlambat: @elseif($isDueSoon) ⚠ Segera: @else Tenggat: @endif
      {{ $dueText }}
     </p>
     @endif

    </div>{{-- /card body --}}

    {{-- Footer: status + action --}}
    <div class="px-5 pb-4 flex items-center justify-between gap-3">

     {{-- Status badge --}}
     @if($isLocked)
      <span class="text-[11px] font-semibold text-slate-400">Selesaikan prasyarat terlebih dahulu</span>
     @elseif($isSubmitted)
      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#EDE6DC] text-[#6B8A6B]">✓ Selesai</span>
     @elseif($isOverdue)
      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F5EEE5] text-[#C49A72]">⚠ Terlambat</span>
     @elseif($sub)
      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#EDE6DC] text-[#7A6548]">✏ Sedang Dikerjakan</span>
     @else
      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#EDE6DC] text-[#8B7355]">○ Belum Dikerjakan</span>
     @endif

     {{-- Action button --}}
     @if($isLocked)
      <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl text-xs font-semibold bg-slate-100 text-slate-400 cursor-not-allowed select-none">
       🔒 Terkunci
      </span>
     @elseif($hasNewQ)
      <a href="{{ route('student.assignments.show', $a->id) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-[#C4A882] text-white text-xs font-bold hover:bg-[#B08050] shadow-sm transition">
       ✏️ Soal Baru!
      </a>
     @elseif($isSubmitted)
      <a href="{{ route('student.assignments.result', $a->id) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 shadow-sm transition">
       📊 Lihat Hasil
      </a>
     @else
      <a href="{{ route('student.assignments.show', $a->id) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl text-white text-xs font-bold shadow-sm hover:shadow-md transition"
       style="background:var(--grad-oak-walnut)">
       {{ $sub ? '📝 Lanjutkan' : '▶ Kerjakan' }}
       <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </a>
     @endif

    </div>{{-- /card footer --}}
   </div>{{-- /card --}}

   @endforeach
  </div>
 @endif

 {{-- Pagination --}}
 @if(method_exists($assignments, 'hasPages') && $assignments->hasPages())
 <div class="mt-2">{{ $assignments->withQueryString()->links() }}</div>
 @endif

</div>
@endsection
