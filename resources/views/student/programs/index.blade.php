@extends('layouts.app')

@section('title', 'Daftar Program')

@section('content')
@php
 $q  = trim($q ?? request('q', ''));
 $programs = $programs ?? collect(); // kalau bukan paginator, tetap iterable
 $total = method_exists($programs, 'total') ? $programs->total() : $programs->count();
@endphp

<div class="space-y-8">

 {{-- ==================== HERO COLORFUL ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Program Belajar"
 :subtitle="$q === '' ? 'Jelajahi semua program yang tersedia untuk Anda.'
    : 'Menampilkan hasil untuk pencarian: “' . $q . '”'"
 class="rounded-3xl"
 >
 {{-- Ringkasan kecil dalam hero --}}
 <div class="grid grid-cols-3 gap-3 text-center">
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($total) }}
  </div>
  <div class="text-xs text-slate-500 ">Total Program</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ $q === '' ? '—' : Str::limit($q, 12) }}
  </div>
  <div class="text-xs text-slate-500 ">Filter</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format( max(0, min(9999, is_iterable($programs) ? (method_exists($programs,'count') ? $programs->count() : count($programs)) : 0)) ) }}
  </div>
  <div class="text-xs text-slate-500 ">Ditampilkan</div>
  </div>
 </div>

 <x-slot:actions>
  <div class="flex flex-wrap gap-2">
  @if ($q !== '')
   <a href="{{ route('student.programs.index') }}"
   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition">
   Hapus Filter
   </a>
  @endif
  </div>
 </x-slot:actions>
 </div>

 {{-- ==================== KONTEN & FILTER ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right">

 @include('student.partials._filter-bar', [
  'showSearch' => true,
  'searchPlaceholder' => 'Cari program...',
  'showClassroom' => true,
  'classrooms' => $classrooms ?? collect(),
  'filters' => request()->only(['q','classroom_id']),
 ])

 {{-- Daftar Program --}}
 @php
  $isEmpty = (is_iterable($programs) ? (method_exists($programs,'count') ? $programs->count() : count($programs)) : 0) === 0;
 @endphp

 @if (!$isEmpty)
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @foreach ($programs as $p)
   @php
   $id = $p->id ?? null;
   $title = $p->title ?? 'Program Tanpa Judul';
   $desc = $p->description ?? null;
   $thumb = $p->thumbnail_url ?? null; // opsional kalau ada
   @endphp

   <x-program.card
   :id="$id"
   :title="$title"
   :desc="$desc"
   :thumbnail="$thumb"
   :route="route('student.programs.show', $id)"
   :is_locked="$p->is_locked ?? false"
   :level="$p->level ?? null"
   />
  @endforeach
  </div>

  {{-- Pagination (jika paginator) --}}
  @if (method_exists($programs, 'hasPages') && $programs->hasPages())
  <div class="mt-6">
   {{ $programs->withQueryString()->links() }}
  </div>
  @endif
 @else
  {{-- Empty state --}}
  <div class="bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl p-10 text-center">
  @if ($q === '')
   <p class="text-sm text-slate-500 ">Tidak ada program yang tersedia saat ini.</p>
  @else
   <p class="text-sm text-slate-500 ">
   Tidak ada program yang cocok dengan pencarian
   <span class="font-semibold text-slate-700 ">“{{ $q }}”</span>.
   </p>
   <a href="{{ route('student.programs.index') }}"
   class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
   Hapus filter
   </a>
  @endif
  </div>
 @endif
 </div>
</div>
@endsection
