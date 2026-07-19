{{-- Student contextual filter bar — simple, per-page, auto-submit --}}
@props([
 'showSearch' => true,
 'searchPlaceholder' => 'Cari...',
 'showClassroom' => false,
 'classrooms' => collect(),
 'showProgram' => false,
 'programs' => collect(),
 'showLevel' => false,
 'levels' => ['basic'=>'⭐ Pemula','intermediate'=>'🌟 Menengah','advance'=>'💎 Mahir'],
 'showStatus' => false,
 'statuses' => [],
 'filters' => [],
])
@php
 $q = (string)($filters['q'] ?? request('q', ''));
 $classroomId = (string)($filters['classroom_id'] ?? request('classroom_id', ''));
 $programId   = (string)($filters['program_id'] ?? request('program_id', ''));
 $levelFilter = (string)($filters['level'] ?? request('level', ''));
 $statusFilter= (string)($filters['status'] ?? request('status', ''));
 $hasAnyFilter = $q !== '' || $classroomId !== '' || $programId !== '' || $levelFilter !== '' || $statusFilter !== '';
@endphp

<form method="GET" class="flex flex-wrap items-center gap-2.5 mb-5">
 {{-- Search --}}
 @if($showSearch)
 <div class="relative flex-1 min-w-[160px] max-w-xs">
  <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">🔍</span>
  <input name="q" value="{{ $q }}" placeholder="{{ $searchPlaceholder }}"
   class="pl-9 pr-3 py-2.5 w-full rounded-2xl border-2 border-[#f0ece6] bg-white text-sm font-semibold outline-none focus:border-amber-300 text-slate-700">
 </div>
 @endif

 {{-- Classroom --}}
 @if($showClassroom && $classrooms->isNotEmpty())
 <select name="classroom_id" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-amber-300 text-slate-600 min-w-[130px]">
  <option value="">🏫 Semua Kelas</option>
  @foreach($classrooms as $c)
  <option value="{{ $c->id }}" @selected($classroomId == (string)$c->id)>{{ $c->name }}</option>
  @endforeach
 </select>
 @endif

 {{-- Program --}}
 @if($showProgram && $programs->isNotEmpty())
 <select name="program_id" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-amber-300 text-slate-600 min-w-[140px]">
  <option value="">📚 Semua Program</option>
  @foreach($programs as $id => $title)
  <option value="{{ $id }}" @selected($programId == (string)$id)>{{ $title }}</option>
  @endforeach
 </select>
 @endif

 {{-- Level --}}
 @if($showLevel)
 <select name="level" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-amber-300 text-slate-600 min-w-[130px]">
  <option value="">🎯 Semua Level</option>
  @foreach($levels as $val => $label)
  <option value="{{ $val }}" @selected($levelFilter === $val)>{{ $label }}</option>
  @endforeach
 </select>
 @endif

 {{-- Status --}}
 @if($showStatus && !empty($statuses))
 <select name="status" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-amber-300 text-slate-600 min-w-[130px]">
  <option value="">📋 Semua Status</option>
  @foreach($statuses as $val => $label)
  <option value="{{ $val }}" @selected($statusFilter === $val)>{{ $label }}</option>
  @endforeach
 </select>
 @endif

 {{-- Clear --}}
 @if($hasAnyFilter)
 <a href="{{ request()->url() }}" class="inline-flex items-center px-3 py-2.5 rounded-2xl text-sm font-bold text-slate-400 hover:text-slate-600 hover:bg-slate-50 transition-colors">
  ✕ Reset
 </a>
 @endif
</form>
