@extends('layouts.app')

@section('title','Materials')

@section('content')
@php
 $q  = trim(request('q', ''));
 $programId = (string) request('program_id', '');
 $classroomId = (string) request('classroom_id', '');
 $materials = $materials ?? collect();
 $total = method_exists($materials, 'total') ? $materials->total() : count($materials);
 $hasFilter = $q !== '' || $programId !== '' || $classroomId !== '';
@endphp

<div class="space-y-6">

 {{-- ==================== HEADER ==================== --}}
 <div class="flex flex-wrap items-center justify-between gap-3">
  <h1 class="text-2xl font-extrabold text-slate-800">📖 Materi</h1>
  <span class="text-sm font-bold text-slate-400">{{ number_format($total) }} materi</span>
 </div>

 {{-- ==================== CONTEXTUAL FILTER ==================== --}}
 @include('student.partials._filter-bar', [
  'showSearch' => true,
  'searchPlaceholder' => 'Cari materi...',
  'showClassroom' => true,
  'classrooms' => $classrooms ?? collect(),
  'showProgram' => true,
  'programs' => $programs ?? collect(),
  'filters' => request()->only(['q','classroom_id','program_id']),
 ])

 {{-- ==================== LIST ==================== --}}
 <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm overflow-hidden">

 @if($total === 0)
  <div class="text-center py-12">
   <p class="text-slate-400 font-semibold">Belum ada materi.</p>
  </div>
 @else
  <div class="divide-y divide-slate-100">
  @foreach($materials as $m)
   <a href="{{ route('student.materials.show', $m->id) }}"
    class="flex items-center gap-4 p-4 hover:bg-sky-50/50 transition-colors group">
    {{-- Icon --}}
    <div class="w-10 h-10 rounded-xl grid place-items-center shrink-0" style="background:#D4F8F4">
     <span class="text-lg">📄</span>
    </div>
    {{-- Info --}}
    <div class="flex-1 min-w-0">
     <p class="font-bold text-slate-800 text-sm truncate group-hover:text-sky-700 transition-colors">
      {{ $m->title ?? 'Materi' }}
     </p>
     <p class="text-xs text-slate-400">
      {{ $m->program->title ?? '—' }}
      @if($m->level)<span class="ml-2 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-600">{{ ucfirst($m->level) }}</span>@endif
     </p>
    </div>
    {{-- Arrow --}}
    <span class="text-slate-300 group-hover:text-sky-500 transition-colors">→</span>
   </a>
  @endforeach
  </div>

  @if(method_exists($materials, 'hasPages') && $materials->hasPages())
  <div class="mt-4">{{ $materials->withQueryString()->links() }}</div>
  @endif
 @endif
</div>

</div>
@endsection
