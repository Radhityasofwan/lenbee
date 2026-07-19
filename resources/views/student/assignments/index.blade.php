@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
@php
 $q  = trim($q ?? request('q', ''));
 $assignments = $assignments ?? collect();
 $submissions = $submissions ?? [];

 // Metrik ringkas
 $total = method_exists($assignments, 'total') ? $assignments->total()
   : (method_exists($assignments, 'count') ? $assignments->count() : (is_iterable($assignments) ? count($assignments) : 0));
 $pageCount = method_exists($assignments, 'count') ? $assignments->count() : (is_iterable($assignments) ? count($assignments) : 0);

 $pageSubmitted = 0;
 $pageOverdue = 0;
 foreach ($assignments as $a) {
 $sub = $submissions[$a->id] ?? null;
 $isSubmitted = ($sub?->status === 'submitted' || $sub?->status === 'graded' || !empty($sub?->submitted_at));
 if ($isSubmitted) $pageSubmitted++;
 elseif (!empty($a->due_date) && $a->due_date->isPast()) $pageOverdue++;
 }
@endphp

<div class="space-y-8">

 {{-- ==================== HERO COLORFUL ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Daftar Tugas Anda"
 :subtitle="$q === '' ? 'Berikut adalah semua tugas yang ditugaskan kepada Anda.' : 'Hasil pencarian untuk “' . $q . '”.'"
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
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($pageSubmitted) }}</div>
  <div class="text-xs text-slate-500 ">Terkirim (hal.)</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($pageOverdue) }}</div>
  <div class="text-xs text-slate-500 ">Terlambat (hal.)</div>
  </div>
 </div>

 <x-slot:actions>
  @if ($q !== '')
  <a href="{{ route('student.assignments.index') }}"
  class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition">
  Hapus Filter
  </a>
  @endif
 </x-slot:actions>
 </div>

 {{-- ==================== FILTER & TABEL ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right">
 {{-- Pencarian --}}
 <form method="get" class="mb-4">
  <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
  <div class="flex-1">
   <label for="q" class="block text-xs font-semibold text-slate-500 mb-1">Cari tugas</label>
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
    placeholder="Ketik judul tugas…"
    class="pl-10 pr-3 py-2 w-full rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 placeholder-slate-400500"
   />
   </div>
  </div>
  <div class="flex gap-2">
   <button type="submit"
    class="px-4 py-2 rounded-2xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
   Cari
   </button>
   @if ($q !== '')
   <a href="{{ route('student.assignments.index') }}"
    class="px-4 py-2 rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors transition">
    Reset
   </a>
   @endif
  </div>
  </div>
 </form>

 {{-- Tabel --}}
 <div class="overflow-x-auto">
  <table class="table-clean bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden w-full text-sm">
  <thead>
   <tr class="text-left">
   <th class="px-3 py-2 font-semibold text-slate-600 ">Judul</th>
   <th class="px-3 py-2 font-semibold text-slate-600 ">Program</th>
   <th class="px-3 py-2 font-semibold text-slate-600 ">Jatuh Tempo</th>
   <th class="px-3 py-2 font-semibold text-slate-600 ">Status</th>
   <th class="px-3 py-2 font-semibold text-slate-600 w-40">Aksi</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-slate-200/70 ">
   @forelse($assignments as $a)
   @php
    $sub = $submissions[$a->id] ?? null;
    $dueText = optional($a->due_date)->format('d M Y') ?? '—';
    $isSubmitted = ($sub?->status === 'submitted' || $sub?->status === 'graded' || !empty($sub?->submitted_at));
    $isOverdue = (!$isSubmitted && !empty($a->due_date) && $a->due_date->isPast());

    $badge = $isSubmitted
    ? ['bg' => 'bg-emerald-100 text-emerald-700500/20 ', 'text' => 'Terkirim']
    : ($isOverdue
     ? ['bg' => 'bg-rose-100 text-rose-700500/20300', 'text' => 'Terlambat']
     : ['bg' => 'bg-slate-100 text-slate-700 ', 'text' => 'Belum Dikerjakan']);
   @endphp
   <tr class="hover:bg-slate-100 transition-colors transition">
    <td class="px-3 py-3 font-semibold text-slate-800 ">
    {{ $a->title }}
    </td>
    <td class="px-3 py-3 text-slate-600 ">
    {{ $a->program->title ?? '—' }}
    </td>
    <td class="px-3 py-3 text-slate-600 ">
    {{ $dueText }}
    </td>
    <td class="px-3 py-3">
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge['bg'] }}">{{ $badge['text'] }}</span>
    </td>
    <td class="px-3 py-3">
    @php
     $answeredCount = $sub ? ($sub->answers()->count() ?? 0) : 0;
     $totalQuestions = $a->questions()->count() ?? 0;
     $hasNewQuestions = $isSubmitted && ($totalQuestions > $answeredCount);
    @endphp
    @if($hasNewQuestions)
     <a href="{{ route('student.assignments.show', $a->id) }}"
     class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-violet-500 text-white text-xs font-semibold hover:bg-violet-600 shadow-sm transition">
     ✏️ Soal Baru! Lanjutkan
     </a>
    @elseif($isSubmitted)
     <a href="{{ route('student.assignments.result', $a->id) }}"
     class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-white border-2 border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 shadow-sm transition">
     📊 Lihat Hasil
     </a>
    @else
     <a href="{{ route('student.assignments.show', $a->id) }}"
     class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-emerald-500 text-white text-xs font-semibold hover:bg-emerald-600 shadow-sm transition">
     {{ $sub ? '📝 Lanjutkan' : '▶ Kerjakan' }}
     </a>
    @endif
    </td>
   </tr>
   @empty
   <tr>
    <td colspan="5" class="px-3 py-6 text-center text-slate-500 ">Tidak ada tugas yang ditugaskan untuk Anda.</td>
   </tr>
   @endforelse
  </tbody>
  </table>
 </div>

 {{-- Paginasi --}}
 @if (method_exists($assignments, 'hasPages') && $assignments->hasPages())
  <div class="mt-6">
  {{ $assignments->withQueryString()->links() }}
  </div>
 @endif
 </div>
</div>
@endsection
