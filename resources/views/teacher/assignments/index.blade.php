{{-- resources/views/teacher/assignments/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Tugas')

@section('content')
@include('teacher.partials._context-filter', [
 'showSearch' => true,
 'searchPlaceholder' => 'Cari tugas...',
 'showClassroom' => true,
 'classrooms' => $classrooms ?? collect(),
 'showProgram' => true,
 'programs' => $programs ?? collect(),
 'showStatus' => true,
 'statuses' => ['today'=>'📅 Hari Ini','tomorrow'=>'📅 Besok','upcoming'=>'📅 Akan Datang','overdue'=>'⚠️ Terlewat'],
 'filters' => request()->only(['q','classroom_id','program_id','status','date']),
])

@php
 $q  = trim(request('q',''));
 $pid = (int) request('program_id', 0);
 $programs = $programs ?? [];
 $assignments = $assignments ?? collect();

 $total = method_exists($assignments, 'total') ? $assignments->total()
   : (method_exists($assignments, 'count') ? $assignments->count()
   : (is_iterable($assignments) ? count($assignments) : 0));

 $pageCount = method_exists($assignments, 'count') ? $assignments->count()
   : (is_iterable($assignments) ? count($assignments) : 0);

 $dueSoonCount = 0;
 foreach ($assignments as $a) {
 if (!empty($a->due_date)) {
  $due = $a->due_date instanceof \DateTimeInterface
  ? \Illuminate\Support\Carbon::instance($a->due_date)
  : (is_string($a->due_date) ? \Illuminate\Support\Carbon::parse($a->due_date) : null);
  if ($due && $due->isFuture() && $due->lte(now()->addHours(48))) $dueSoonCount++;
 }
 }

 $hasFilter = ($q !== '') || ($pid !== 0);

 $byClass = [];
 foreach ($assignments as $a) {
 $prog = $a->program ?? null;
 $classroom = $prog->classroom ?? null;
 $className = $classroom->name ?? '— Tanpa Kelas —';
 $level = strtolower((string) ($prog->level ?? ''));
 if (!in_array($level, ['basic','intermediate','advance'], true)) $level = 'none';
 $byClass[$className][$level][] = $a;
 }
 ksort($byClass);
@endphp

<div class="space-y-8">

 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Kelola Tugas"
 :subtitle="$hasFilter
  ? ('Hasil dengan filter' . ($q !== '' ? ' — kata kunci: “'.$q.'”' : '') . ($pid !== 0 ? (' — program: '.($programs[$pid] ?? '—')) : '') . '.')
  : 'Atur semua tugas untuk program yang Anda ajar.'"
 class="rounded-3xl"
 >
 <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
  <div>
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($total) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Total</div>
  </div>
  <div>
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($dueSoonCount) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Jatuh Tempo ≤48j</div>
  </div>
  <div>
  @if (Route::has('teacher.assignments.create'))
   <a href="{{ route('teacher.assignments.create') }}"
   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition text-sm sm:text-base">
   <x-icon name="plus" class="w-4 h-4" /> Tugas Baru
   </a>
  @endif
  </div>
 </div>
 </div>

 @forelse ($byClass as $className => $levels)
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
  <h3 class="text-lg sm:text-xl font-semibold text-slate-900 mb-4">Kelas: {{ $className }}</h3>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  @php $order = ['basic'=>'Basic','intermediate'=>'Intermediate','advance'=>'Advance','none'=>'Tanpa Level']; @endphp
  @foreach ($order as $key=>$label)
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-4">
   <div class="mb-3 flex items-center justify-between">
    <h4 class="font-semibold">{{ $label }}</h4>
    <span class="text-xs text-slate-500">{{ isset($levels[$key]) ? count($levels[$key]) : 0 }} item</span>
   </div>
   @if (!empty($levels[$key]))
    <ul class="space-y-2">
    @foreach ($levels[$key] as $a)
     @php
     $due = null;
     if ($a->due_date instanceof \DateTimeInterface) {
      $due = \Illuminate\Support\Carbon::instance($a->due_date);
     } elseif (is_string($a->due_date)) {
      try { $due = \Illuminate\Support\Carbon::parse($a->due_date); } catch (\Throwable $e) {}
     }
     $statusText='—'; $statusClass='bg-slate-100 text-slate-700';
     if ($due) {
      if ($due->isPast()) { $statusText='Terlambat'; $statusClass='bg-rose-100 text-rose-700'; }
      elseif ($due->lte(now()->addHours(48))) { $statusText='Segera (≤48j)'; $statusClass='bg-amber-100 text-amber-700'; }
      else { $statusText='Terjadwal'; $statusClass='bg-emerald-100 text-emerald-700'; }
     }
     @endphp
     <li class="rounded-lg p-3 bg-white/70 ">
     <div class="flex items-start justify-between gap-3">
      <div class="min-w-0">
      <div class="font-semibold text-slate-900 truncate">{{ $a->title }}</div>
      <div class="text-xs text-slate-500 ">Program: {{ $a->program->title ?? '—' }}</div>
      <div class="text-xs text-slate-500 ">Tenggat: {{ $due? $due->format('d M Y, H:i'):'—' }}</div>
      </div>
      <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $statusClass }}">{{ $statusText }}</span>
     </div>
     <div class="mt-2 flex flex-wrap gap-2 text-xs">
      @if (Route::has('teacher.assignments.edit'))
      <a href="{{ route('teacher.assignments.edit', $a->id) }}" class="px-2 py-1 rounded-md bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors">Edit</a>
      @endif
      @if (Route::has('teacher.assignments.builder'))
      <a href="{{ route('teacher.assignments.builder', $a->id) }}" class="px-2 py-1 rounded-md bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors">Build</a>
      @endif
      @if (Route::has('teacher.assignments.submissions'))
      <a href="{{ route('teacher.assignments.submissions', $a->id) }}" class="px-2 py-1 rounded-md bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors">Submissions</a>
      @endif
      {{-- NEW: Audiens --}}
      @if (Route::has('teacher.assignments.audience.edit'))
      <a href="{{ route('teacher.assignments.audience.edit', $a->id) }}" class="px-2 py-1 rounded-md bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors">Audiens</a>
      @endif
      @if (Route::has('teacher.assignments.destroy'))
      <form method="post" action="{{ route('teacher.assignments.destroy', $a->id) }}" onsubmit="return confirm('Yakin hapus?')" class="inline">
       @csrf @method('DELETE')
       <button type="submit" class="px-2 py-1 rounded-md bg-rose-500 text-white">Hapus</button>
      </form>
      @endif
     </div>
     </li>
    @endforeach
    </ul>
   @else
    <p class="text-sm text-slate-500">Belum ada tugas pada level ini.</p>
   @endif
   </div>
  @endforeach
  </div>
 </div>
 @empty
 <div class="card-soft" variant="default" density="soft" position="top-right">
  <p class="text-center text-slate-500">Tidak ada data tugas ditemukan.</p>
 </div>
 @endforelse

 @if (method_exists($assignments, 'hasPages') && $assignments->hasPages())
 <div>{{ $assignments->withQueryString()->links() }}</div>
 @endif
</div>
@endsection
