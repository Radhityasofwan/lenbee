@extends('layouts.app')

@section('title', 'Assignment Detail — ' . ($assignment->title ?? ''))

{{-- ==================== HERO (brand) ==================== --}}
@section('hero')
@php
 // Normalisasi metrik dari paginator/koleksi submissions
 $totalAll = method_exists($subs, 'total') ? (int) $subs->total()
  : (method_exists($subs, 'count') ? (int) $subs->count()
  : (is_iterable($subs) ? count($subs) : 0));

 $pageItems = method_exists($subs, 'getCollection') ? $subs->getCollection()
  : (is_iterable($subs) ? collect($subs) : collect());

 $gradedCount = $pageItems->filter(fn($s) => filled($s->grade))->count();
 $ungradedCount = max(0, $pageItems->count() - $gradedCount);

 // KONTEKS FILTER GLOBAL
 $ctx = request()->only(['classroom_id','student_id','program_id']);
@endphp

<div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Assignment Detail"
 subtitle="{{ $assignment->title }}"
 class="rounded-3xl"
>
 <div class="grid grid-cols-3 gap-3 text-center">
 <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($totalAll) }}</div>
  <div class="text-xs text-slate-500 ">Total Submissions</div>
 </div>
 <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($gradedCount) }}</div>
  <div class="text-xs text-slate-500 ">Sudah Dinilai (hal.)</div>
 </div>
 <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($ungradedCount) }}</div>
  <div class="text-xs text-slate-500 ">Belum Dinilai (hal.)</div>
 </div>
 </div>

 @section('actions')
 <div class="flex flex-wrap items-center gap-2 sm:gap-3">
  {{-- Kelola Audiens --}}
  @if (Route::has('teacher.assignments.audience.edit'))
  <a href="{{ route('teacher.assignments.audience.edit', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
  class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-indigo-600 text-white font-semibold hover:bg-indigo-500 focus-ring">
  Kelola Audiens
  </a>
  @endif

  {{-- Builder Soal --}}
  @if (Route::has('teacher.assignments.builder'))
  <a href="{{ route('teacher.assignments.builder', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
  class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-900 text-white font-semibold hover:bg-slate-800 :bg-white focus-ring">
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

  {{-- Kembali --}}
  @if (Route::has('teacher.assignments.index'))
  <a href="{{ route('teacher.assignments.index', $ctx) }}"
  class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
   text-slate-800 font-semibold hover:bg-slate-100 transition-colors 
   focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition"
  aria-label="Kembali ke daftar tugas">
  <x-icon name="arrow-left" class="w-5 h-5" />
  <span>Kembali</span>
  </a>
  @endif
 </div>
 @endsection
</div>
@endsection

@section('content')
<div class="space-y-6">

 {{-- ==================== FLASH MESSAGES ==================== --}}
 @if (session('success'))
 <div class="rounded-lg border border-green-300 bg-green-100 p-4 text-sm text-green-800 shadow-[0_2px_12px_rgba(0,0,0,.04)]
   900/30600200" role="status" aria-live="polite">
  {{ session('success') }}
 </div>
 @endif
 @if ($errors->any())
 <div class="rounded-lg border border-rose-300 bg-rose-100 p-4 text-sm text-rose-800 shadow-[0_2px_12px_rgba(0,0,0,.04)]
   900/30600200">
  <ul class="list-disc pl-5 space-y-1">
  @foreach ($errors->all() as $e)
   <li>{{ $e }}</li>
  @endforeach
  </ul>
 </div>
 @endif

 {{-- ==================== DETAIL ASSIGNMENT ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="!p-0">
 <div class="p-4 sm:p-6">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
  <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl p-4">
   <h3 class="text-sm font-semibold text-slate-600 ">Program</h3>
   <p class="mt-1 text-slate-900 ">{{ $assignment->program->title ?? '—' }}</p>
  </div>
  <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl p-4">
   <h3 class="text-sm font-semibold text-slate-600 ">Tenggat</h3>
   <p class="mt-1 text-slate-900 ">
   {{ $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('d M Y, H:i') : '—' }}
   </p>
  </div>
  <div class="md:col-span-2 bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl p-4">
   <h3 class="text-sm font-semibold text-slate-600 ">Instruksi / Deskripsi</h3>
   <div class="prose max-w-none mt-1 text-slate-800 ">
   {!! nl2br(e($assignment->description ?? $assignment->instructions ?? '—')) !!}
   </div>
  </div>
  </div>
 </div>
 </div>

 {{-- ==================== FILTER BAR ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-left" class="!p-0">
 <div class="p-4 sm:p-6">
  <form method="get" action="{{ route('teacher.assignments.show', $assignment->id) }}"
   class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
  {{-- bawa konteks --}}
  @foreach($ctx as $k=>$v)
   @if($v !== null && $v !== '') <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
  @endforeach

  {{-- Cari siswa --}}
  <label class="block lg:col-span-3">
   <span class="sr-only">Cari siswa</span>
   <div class="relative">
   <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
   </span>
   <input type="text" name="student_name" value="{{ request('student_name') }}"
    placeholder="Cari siswa…"
    class="pl-10 pr-3 py-2 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     bg-white/70 text-sm text-slate-700 
     placeholder-slate-400500
     focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
  </label>

  {{-- Status penilaian --}}
  @php $gradedFilter = request('graded'); @endphp
  <label class="block lg:col-span-2">
   <span class="sr-only">Status nilai</span>
   <select name="graded"
    class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     bg-white/70 text-sm text-slate-700 
     focus:outline-none focus:ring-2 focus:ring-brand-400">
   <option value="">Semua</option>
   <option value="1" @selected($gradedFilter==='1')>Sudah dinilai</option>
   <option value="0" @selected($gradedFilter==='0')>Belum dinilai</option>
   </select>
  </label>

  {{-- Tombol --}}
  <div class="flex items-center gap-2">
   <button
   class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-brand-500 text-white font-semibold
    hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
   Filter
   </button>
   @if(request()->hasAny(['student_name','graded']))
   <a href="{{ route('teacher.assignments.show', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
    class="text-sm font-semibold text-slate-600 underline-offset-2 hover:underline">
    Reset
   </a>
   @endif
  </div>
  </form>
 </div>
 </div>

 {{-- ==================== SUBMISSIONS: MOBILE (CARD) ==================== --}}
 <div class="card-soft" variant="cool" density="soft" position="bottom-left" class="md:hidden !p-0">
 <header class="px-4 sm:px-6 pt-4">
  <h3 class="font-semibold text-slate-900 ">Submissions</h3>
  <p class="text-xs text-slate-500 mt-1">Mode kartu untuk layar kecil</p>
 </header>

 @forelse ($subs as $s)
  @php
  $submittedAt = $s->submitted_at ? \Illuminate\Support\Carbon::parse($s->submitted_at) : null;
  $isGraded = filled($s->grade);
  $badgeClass = $isGraded
   ? 'bg-emerald-100 text-emerald-700500/20 '
   : 'bg-amber-100 text-amber-700500/20 ';
  @endphp

  <div class="p-4 sm:p-5 transition hover:bg-slate-100 transition-colors ">
  <div class="flex items-start justify-between gap-3">
   <div class="min-w-0">
   <p class="font-semibold text-slate-800 truncate">
    {{ $s->student->name ?? '—' }}
   </p>
   <p class="text-xs text-slate-500 mt-0.5">
    {{ $submittedAt ? $submittedAt->format('d M Y, H:i') : 'Belum mengumpulkan' }}
   </p>
   </div>
   <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
   {{ $isGraded ? 'Sudah dinilai' : 'Belum dinilai' }}
   </span>
  </div>

  <div class="mt-3">
   <form method="post" action="{{ route('teacher.assignments.grade', array_merge(['assignment'=>$assignment->id], $ctx)) }}" class="flex items-center gap-2">
   @csrf
   <input type="hidden" name="submission_id" value="{{ $s->id }}">
   <input type="number" name="grade" min="0" max="100" step="1" value="{{ $s->grade }}"
    class="w-28 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     bg-white/70 text-sm text-slate-800 
     focus:outline-none focus:ring-2 focus:ring-brand-400"
    placeholder="Nilai">
   <button class="inline-flex items-center px-3 py-2 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     font-semibold hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
    Simpan
   </button>
   </form>
  </div>
  </div>

  <hr class="border-slate-200/70700/50 last:hidden">
 @empty
  <p class="p-8 text-center text-sm text-slate-500 ">No submissions found.</p>
 @endforelse

 @if (method_exists($subs, 'hasPages') && $subs->hasPages())
  <div class="px-4 py-3">
  {{ $subs->withQueryString()->onEachSide(1)->links() }}
  </div>
 @endif
 </div>

 {{-- ==================== SUBMISSIONS: DESKTOP (TABLE) ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="bottom-right" class="hidden md:block !p-0">
 <header class="px-4 sm:px-6 pt-4 mb-2">
  <h3 class="font-semibold text-slate-900 ">Submissions</h3>
  <p class="text-xs text-slate-500 mt-1">Kelola penilaian dengan cepat</p>
 </header>

 <div class="overflow-x-auto rounded-2xl ring-1 ring-slate-900/10 ">
  <table class="table-clean bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden min-w-full text-sm">
  <thead class="bg-slate-50/80 ">
   <tr class="text-left text-slate-600 ">
   <th class="py-2.5 px-3">Siswa</th>
   <th class="py-2.5 px-3">Submitted</th>
   <th class="py-2.5 px-3">Nilai</th>
   <th class="py-2.5 px-3 w-[280px] text-right">Aksi</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-slate-200/70 text-slate-800 bg-white">
   @forelse ($subs as $s)
   @php
    $submittedAt = $s->submitted_at ? \Illuminate\Support\Carbon::parse($s->submitted_at) : null;
    $isGraded = filled($s->grade);
    $badgeClass = $isGraded
    ? 'bg-emerald-100 text-emerald-700500/20 '
    : 'bg-amber-100 text-amber-700500/20 ';
   @endphp
   <tr class="hover:bg-slate-100 transition-colors transition">
    <td class="py-2.5 px-3">
    <div class="font-semibold">{{ $s->student->name ?? '—' }}</div>
    </td>
    <td class="py-2.5 px-3">
    <div>{{ $submittedAt ? $submittedAt->format('d M Y, H:i') : 'Belum mengumpulkan' }}</div>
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
    <form method="post" action="{{ route('teacher.assignments.grade', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
     class="flex items-center justify-end gap-2">
     @csrf
     <input type="hidden" name="submission_id" value="{{ $s->id }}">
     <input type="number" name="grade" min="0" max="100" step="1" value="{{ $s->grade }}"
      class="w-28 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
       bg-white/70 text-sm text-slate-800 
       focus:outline-none focus:ring-2 focus:ring-brand-400"
      placeholder="Nilai">
     <button class="inline-flex items-center px-3 py-2 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
       font-semibold hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
     Simpan
     </button>
    </form>
    </td>
   </tr>
   @empty
   <tr>
    <td colspan="4" class="py-7 text-center text-slate-500 ">
    No submissions found.
    </td>
   </tr>
   @endforelse
  </tbody>
  </table>
 </div>

 @if (method_exists($subs, 'hasPages') && $subs->hasPages())
  <div class="p-4 sm:p-6">
  {{ $subs->withQueryString()->onEachSide(1)->links() }}
  </div>
 @endif
 </div>

</div>
@endsection
