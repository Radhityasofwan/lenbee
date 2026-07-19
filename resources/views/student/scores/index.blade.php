{{-- resources/views/student/scores/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Nilai')

@section('content')
@php
 // Normalisasi input & koleksi
 $filters = $filters ?? [];
 $q  = trim($filters['q'] ?? request('q', ''));
 $programId = (string)($filters['program_id'] ?? request('program_id', ''));
 $scores = $scores ?? collect();
 $avgScore = isset($avgScore) ? (float)$avgScore : 0.0;
 $passRate = isset($passRate) ? (string)$passRate : '0';

 // Metrik agregat & per-halaman
 $total = method_exists($scores, 'total') ? $scores->total()
   : (method_exists($scores, 'count') ? $scores->count() : (is_iterable($scores) ? count($scores) : 0));
 $pageCount = method_exists($scores, 'count') ? $scores->count() : (is_iterable($scores) ? count($scores) : 0);

 // Flag "ada filter?"
 $hasFilter = ($q !== '') || ($programId !== '');

 // Formatter aman
 $fmtAvg = number_format($avgScore, 2);
 $fmtPassRate = rtrim(rtrim(number_format((float)$passRate, 2, '.', ''), '0'), '.'); // 87.5 -> "87.5", 90.00 -> "90"
@endphp

<div class="space-y-8">

 {{-- ==================== HERO COLORFUL ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Nilai Saya"
 :subtitle="$hasFilter ? ('Hasil dengan filter aktif' . ($q !== '' ? ' — kata kunci: “' . $q . '”.' : '.')) : 'Lihat rekap nilai tugas Anda.'"
 class="rounded-3xl"
 >
 {{-- Ringkasan kecil dalam hero --}}
 <div class="grid grid-cols-4 gap-3 text-center">
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($total) }}</div>
  <div class="text-xs text-slate-500 ">Total</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($pageCount) }}</div>
  <div class="text-xs text-slate-500 ">Ditampilkan</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ $fmtAvg }}</div>
  <div class="text-xs text-slate-500 ">Rata-rata</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ $fmtPassRate }}%</div>
  <div class="text-xs text-slate-500 ">Kelulusan</div>
  </div>
 </div>

 <x-slot:actions>
  @if ($hasFilter && Route::has('student.scores.index'))
  <a href="{{ route('student.scores.index') }}"
   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition"
   aria-label="Hapus semua filter nilai">
   Hapus Filter
  </a>
  @endif
 </x-slot:actions>
 </div>

 {{-- ==================== FILTER & DAFTAR ==================== --}}
 ('student.partials._filter-bar', [
  'showSearch' => true,
  'searchPlaceholder' => 'Cari nilai...',
  'showClassroom' => true,
  'classrooms' => $classrooms ?? collect(),
  'showProgram' => true,
  'programs' => $programOptions ?? collect(),
  'filters' => request()->only(['q','classroom_id','program_id']),
])

<div class="card-soft" variant="default" density="soft" position="top-right">
 {{-- Filter --}}
 <form method="get" class="mb-4">
  <div class="grid grid-cols-1 md:grid-cols-[1fr_minmax(220px,280px)_auto] items-end gap-3">
  <div>
   <label for="q" class="block text-xs font-semibold text-slate-500 mb-1">Cari</label>
   <div class="relative">
   <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Zm-4 0C9.01 14 7 11.99 7 9.5S9.01 5 11.5 5 16 7.01 16 9.5 13.99 14 11.5 14Z"/>
    </svg>
   </span>
   <input
    id="q"
    name="q"
    type="text"
    value="{{ $q }}"
    placeholder="Judul tugas / catatan…"
    class="pl-10 pr-3 py-2 w-full rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 placeholder-slate-400500"
   />
   </div>
  </div>
  <div>
   <label for="program_id" class="block text-xs font-semibold text-slate-500 mb-1">Program</label>
   <select
   id="program_id"
   name="program_id"
   class="w-full px-3 py-2 rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 "
   >
   <option value="">Semua program</option>
   @foreach(($programOptions ?? []) as $pid => $ptitle)
    <option value="{{ $pid }}" @selected((string)$programId === (string)$pid)>{{ $ptitle }}</option>
   @endforeach
   </select>
  </div>
  <div class="flex gap-2">
   <button
   type="submit"
   class="px-4 py-2 rounded-2xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition"
   aria-label="Terapkan filter nilai"
   >
   Terapkan
   </button>
   @if ($hasFilter && Route::has('student.scores.index'))
   <a href="{{ route('student.scores.index') }}"
    class="px-4 py-2 rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors transition"
    aria-label="Reset filter nilai">
    Reset
   </a>
   @endif
  </div>
  </div>
 </form>

 {{-- Daftar Nilai --}}
 <div class="bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 rounded-2xl overflow-hidden">
  @if (method_exists($scores, 'isEmpty') ? $scores->isEmpty() : (empty($scores) || (is_iterable($scores) && count($scores) === 0)))
  <div class="p-6 text-sm text-center">
   <div class="mx-auto mb-2 grid h-10 w-10 place-items-center rounded-xl bg-sky-100 text-sky-600500/20300">
   <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M12 3a9 9 0 1 0 9 9h-2a7 7 0 1 1-7-7V3Z"/>
   </svg>
   </div>
   <p class="text-slate-600 ">Belum ada nilai.</p>
  </div>
  @else
  <ul class="divide-y divide-slate-200/70 ">
   @foreach ($scores as $sc)
   @php
    $date = $sc->created_at ?? null;
    $program = $sc->program->title ?? '—';
    $asg = $sc->assignment->title ?? 'Tugas';
    $scoreNum = (float) ($sc->score ?? 0);
    $status = $scoreNum >= 60 ? 'Lulus' : 'Tidak Lulus';
    $badgeCls = $scoreNum >= 60
    ? 'bg-emerald-100 text-emerald-700500/20 '
    : 'bg-rose-100 text-rose-700500/20300';
   @endphp
   <li class="p-4 sm:p-5 hover:bg-slate-100 transition-colors transition">
    <div class="flex items-start justify-between gap-3">
    <div class="min-w-0">
     <p class="font-semibold text-slate-800 truncate">{{ $asg }}</p>
     <p class="text-xs text-slate-500 mt-0.5">
     Program:
     <span class="font-semibold text-slate-700 ">{{ $program }}</span>
     <span class="mx-1">•</span>
     Tanggal:
     <span class="font-semibold text-slate-700 ">{{ optional($date)->format('d M Y') ?? '—' }}</span>
     </p>
     @if(!empty($sc->notes))
     <p class="text-sm text-slate-600 mt-1 whitespace-pre-wrap">{{ $sc->notes }}</p>
     @endif
    </div>
    <div class="shrink-0 text-right">
     <div class="text-xl font-bold text-slate-800 ">{{ number_format($scoreNum, 2) }}</div>
     <span class="inline-block mt-1 text-[11px] px-2 py-0.5 rounded {{ $badgeCls }}">{{ $status }}</span>
    </div>
    </div>
   </li>
   @endforeach
  </ul>

  @if (method_exists($scores, 'hasPages') && $scores->hasPages())
   <div class="px-4 py-3">
   {{ $scores->withQueryString()->links() }}
   </div>
  @endif
  @endif
 </div>
 </div>
</div>
@endsection
