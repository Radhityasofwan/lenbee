{{-- Teacher contextual filter — simple, per-page, auto-submit --}}
@props([
 'showSearch' => true,
 'searchPlaceholder' => 'Cari...',
 'showClassroom' => false,
 'classrooms' => collect(),
 'showProgram' => false,
 'programs' => collect(),
 'showDate' => false,
 'showStatus' => false,
 'statuses' => [],
 'showScope' => false,
 'scopes' => [],
 'filters' => [],
])
@php
 $q      = (string)($filters['q']      ?? request('q', ''));
 $cid    = (string)($filters['classroom_id'] ?? request('classroom_id', ''));
 $pid    = (string)($filters['program_id']   ?? request('program_id', ''));
 $date   = (string)($filters['date']    ?? request('date', ''));
 $status = (string)($filters['status']  ?? request('status', ''));
 $scope  = (string)($filters['scope_type'] ?? request('scope_type', ''));
 $hasAny = $q!=='' || $cid!=='' || $pid!=='' || $date!=='' || $status!=='' || $scope!=='';
@endphp

<form method="GET" class="flex flex-wrap items-center gap-2.5 mb-5">
 @if($showSearch)
 <div class="relative flex-1 min-w-[160px] max-w-xs">
  <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">🔍</span>
  <input name="q" value="{{ $q }}" placeholder="{{ $searchPlaceholder }}"
   class="pl-9 pr-3 py-2.5 w-full rounded-2xl border-2 border-[#f0ece6] bg-white text-sm font-semibold outline-none focus:border-violet-300 text-slate-700">
 </div>
 @endif

 @if($showClassroom && $classrooms->isNotEmpty())
 <select name="classroom_id" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violet-300 text-slate-600 min-w-[140px]">
  <option value="">🏫 Semua Kelas</option>
  @foreach($classrooms as $c)
  <option value="{{ $c->id }}" @selected($cid==(string)$c->id)>{{ $c->name }}</option>
  @endforeach
 </select>
 @endif

 @if($showProgram && $programs->isNotEmpty())
 <select name="program_id" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violet-300 text-slate-600 min-w-[150px]">
  <option value="">📚 Semua Program</option>
  @foreach($programs as $id => $title)
  <option value="{{ $id }}" @selected($pid==(string)$id)>{{ $title }}</option>
  @endforeach
 </select>
 @endif

 @if($showDate)
 <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violet-300 text-slate-600">
 @endif

 @if($showStatus && !empty($statuses))
 <select name="status" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violet-300 text-slate-600 min-w-[130px]">
  <option value="">📋 Semua</option>
  @foreach($statuses as $val => $label)
  <option value="{{ $val }}" @selected($status===$val)>{{ $label }}</option>
  @endforeach
 </select>
 @endif

 @if($showScope && !empty($scopes))
 <select name="scope_type" onchange="this.form.submit()"
  class="rounded-2xl border-2 border-[#f0ece6] bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violet-300 text-slate-600 min-w-[130px]">
  <option value="">🎯 Semua Scope</option>
  @foreach($scopes as $val => $label)
  <option value="{{ $val }}" @selected($scope===$val)>{{ $label }}</option>
  @endforeach
 </select>
 @endif

 @if($hasAny)
 <a href="{{ request()->url() }}" class="inline-flex items-center px-3 py-2.5 rounded-2xl text-sm font-bold text-slate-400 hover:text-slate-600 hover:bg-slate-50 transition-colors">
  ✕ Reset
 </a>
 @endif
</form>
