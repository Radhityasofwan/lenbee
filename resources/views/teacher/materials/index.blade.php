{{-- resources/views/teacher/materials/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Materi')

@section('content')
@php
 // KONTEKS FILTER GLOBAL
 $ctx = request()->only(['classroom_id','student_id','program_id']);

 // Input / koleksi
 $q  = trim($q ?? request('q', ''));
 $pid = (int) ($pid ?? request('program_id', 0));
 $programs = $programs ?? [];
 $materials = $materials ?? collect();

 // KPI
 $total = method_exists($materials, 'total') ? $materials->total()
   : (method_exists($materials, 'count') ? $materials->count() : (is_iterable($materials) ? count($materials) : 0));
 $pageCount = method_exists($materials, 'count') ? $materials->count()
   : (is_iterable($materials) ? count($materials) : 0);
 $hasFilter = ($q !== '') || ($pid !== 0);

 $withFileOnPage = 0;
 foreach ($materials as $m) { if (!empty($m->file_path)) $withFileOnPage++; }

 // ====== GROUPING: per KELAS, dan di dalamnya per LEVEL (basic/intermediate/advance/none)
 // Struktur: $byClass[classroomName]['basic'|'intermediate'|'advance'|'none'][] = Material
 $byClass = [];
 foreach ($materials as $m) {
 $prog = $m->program ?? null;
 $classroom = $prog->classroom ?? null;
 $className = $classroom->name ?? '— Tanpa Kelas —';
 $level = strtolower((string) ($prog->level ?? ''));
 if (!in_array($level, ['basic','intermediate','advance'], true)) $level = 'none';
 $byClass[$className][$level][] = $m;
 }
 ksort($byClass); // urutkan nama kelas ASC
@endphp

<div class="space-y-8">

 {{-- ==================== HEADER ACTIONS ==================== --}}
 <div class="flex flex-wrap items-center justify-between gap-3">
  <h1 class="text-2xl font-extrabold text-slate-800">📝 Kelola Materi</h1>
  @if (Route::has('teacher.materials.create'))
  <a href="{{ route('teacher.materials.create', $ctx) }}"
   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
   style="background:linear-gradient(135deg,#4ECDC4,#0D9488)">
   <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
   Materi Baru
  </a>
  @endif
 </div>

 @include('teacher.partials._context-filter', [
  'showSearch' => true,
  'searchPlaceholder' => 'Cari materi...',
  'showClassroom' => true,
  'classrooms' => $classrooms ?? collect(),
  'showProgram' => true,
  'programs' => $programs ?? collect(),
  'filters' => request()->only(['q','classroom_id','program_id']),
 ])

 {{-- ==================== HERO ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Kelola Materi"
 :subtitle="$hasFilter
  ? ('Hasil dengan filter' . ($q !== '' ? ' — kata kunci: “'.$q.'”' : '') . ($pid !== 0 ? (' — program: '.($programs[$pid] ?? '—')) : '') . '.')
  : 'Atur semua materi pembelajaran untuk program yang Anda ajar.'"
 class="rounded-3xl"
 >
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 text-center">
  <div class="p-1.5 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($total) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Total</div>
  </div>
  <div class="p-1.5 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($pageCount) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Ditampilkan</div>
  </div>
  <div class="p-1.5 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($withFileOnPage) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Dengan File (hal.)</div>
  </div>
  <div class="p-1.5 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ $hasFilter ? 'Aktif' : '—' }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Filter</div>
  </div>
 </div>

 @section('actions')
  <div class="flex flex-wrap gap-2">
  @if ($hasFilter && Route::has('teacher.materials.index'))
   <a href="{{ route('teacher.materials.index') }}"
   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition text-sm"
   aria-label="Hapus filter materi">
   Hapus Filter
   </a>
  @endif
  </div>
 @endsection
 </div>

 {{-- ==================== GROUPED CARDS: PER KELAS (Basic / Intermediate / Advance) ==================== --}}
 @forelse ($byClass as $className => $levels)
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
  <div class="mb-4 sm:mb-6 flex items-center justify-between">
  <h3 class="text-lg sm:text-xl font-semibold text-slate-900 ">
   Kelas: {{ $className }}
  </h3>
  </div>

  {{-- 3 kolom level --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  @php
   $order = ['basic' => 'Basic', 'intermediate' => 'Intermediate', 'advance' => 'Advance', 'none' => 'Tanpa Level'];
  @endphp

  @foreach ($order as $key => $label)
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-4">
   <div class="mb-3 flex items-center justify-between">
    <h4 class="font-semibold text-slate-800 ">{{ $label }}</h4>
    <span class="text-xs text-slate-500 ">
    {{ isset($levels[$key]) ? count($levels[$key]) : 0 }} item
    </span>
   </div>

   @if (!empty($levels[$key]))
    <ul class="space-y-2">
    @foreach ($levels[$key] as $m)
     @php $fileUrl = !empty($m->file_path) ? Storage::url($m->file_path) : null; @endphp
     <li class="rounded-2xl p-3 bg-white/70 ring-1 ring-slate-900/10 ">
     <div class="flex items-start justify-between gap-3">
      <div class="min-w-0">
      <div class="font-semibold text-slate-900 truncate">{{ $m->title }}</div>
      <div class="text-[11px] text-slate-500 ">
       Program: <span class="font-semibold text-slate-700 ">{{ $m->program->title ?? '—' }}</span>
       @php $qCount = (int)($m->questions_count ?? 0); @endphp
       @if($qCount > 0)
       <span class="inline-flex items-center gap-1 ml-2 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-violet-50 text-violet-600">
        🎯 {{ $qCount }} soal kuis
       </span>
       @else
       <span class="inline-flex items-center gap-1 ml-2 px-1.5 py-0.5 rounded-full text-[10px] text-slate-400 bg-slate-50">
        📝 belum ada kuis
       </span>
       @endif
      </div>
      </div>
      <div class="shrink-0 flex items-center gap-1.5">
      @if (Route::has('teacher.materials.show'))
       <a href="{{ route('teacher.materials.show', $m->id) }}"
       class="px-2.5 py-1.5 rounded-lg bg-sky-50 text-sky-700 text-[12px] font-semibold hover:bg-sky-100 transition-colors">
       💬 Lihat
       </a>
      @endif
      @if (Route::has('teacher.materials.edit'))
       <a href="{{ route('teacher.materials.edit', array_merge($ctx, ['material' => $m->id])) }}"
       class="px-2.5 py-1.5 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 text-[12px] font-semibold hover:bg-slate-100 transition-colors focus-ring">
       Edit
       </a>
      @endif
      @if (Route::has('teacher.materials.destroy'))
       <form method="post" action="{{ route('teacher.materials.destroy', $m->id) }}"
        onsubmit="return confirm('Anda yakin ingin menghapus materi ini?')">
       @csrf @method('DELETE')
       <button class="px-2.5 py-1.5 rounded-lg bg-rose-500/90 text-white text-[12px] font-semibold hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400">
        Hapus
       </button>
       </form>
      @endif
      </div>
     </div>

     <div class="mt-2 text-[12px] text-slate-500 ">
      @if($fileUrl)
      <a href="{{ $fileUrl }}" target="_blank" rel="noopener"
       class="inline-flex items-center gap-1 font-semibold text-brand-600 hover:text-brand-700300 underline-offset-2 hover:underline">
       Lihat File
       <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42L17.59 5H14V3ZM5 5h7v2H7v10h10v-5h2v7H5V5Z"/></svg>
      </a>
      @else
      <span class="text-slate-400">—</span>
      @endif
     </div>
     </li>
    @endforeach
    </ul>
   @else
    <div class="text-sm text-slate-500 ">Belum ada materi pada level ini.</div>
   @endif
   </div>
  @endforeach
  </div>
 </div>
 @empty
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
  <p class="text-center text-slate-500 ">Tidak ada data materi ditemukan.</p>
 </div>
 @endforelse

 {{-- Paginasi --}}
 @if (method_exists($materials, 'hasPages') && $materials->hasPages())
 <div class="mt-6">
  {{ $materials->withQueryString()->links() }}
 </div>
 @endif
</div>
@endsection
