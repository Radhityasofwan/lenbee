@extends('layouts.app')

@section('title', 'Sertifikat Saya')

@section('content')
@php
 $filters = $filters ?? [];
 $q  = trim($filters['q'] ?? request('q', ''));
 $programId = (string)($filters['program_id'] ?? request('program_id', ''));
 $programOptions = $programOptions ?? [];
 $certificates = $certificates ?? collect();

 $total = method_exists($certificates, 'total') ? $certificates->total()
  : (method_exists($certificates, 'count') ? $certificates->count() : (is_iterable($certificates) ? count($certificates) : 0));
 $pageCount = method_exists($certificates, 'count') ? $certificates->count() : (is_iterable($certificates) ? count($certificates) : 0);
 $avgScore = isset($avgScore) ? (float) $avgScore : 0;
 $passRate = isset($passRate) ? (float) $passRate : 0;

 $hasFilter = filled($q) || filled($programId);

 $queryStr = http_build_query(array_filter([
 'q'  => $q ?: null,
 'program_id' => $programId ?: null,
 ]));
@endphp

<div class="space-y-8">

 {{-- ==================== HERO COLORFUL ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Sertifikat Saya"
 :subtitle="$hasFilter ? 'Unduh dan kelola sertifikat sesuai filter yang dipilih.'
    : 'Unduh dan kelola sertifikat yang sudah Anda peroleh.'"
 class="rounded-3xl"
 >
 {{-- Ringkasan kecil dalam hero --}}
 <div class="grid grid-cols-4 gap-3 text-center">
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($total) }}
  </div>
  <div class="text-xs text-slate-500 ">Total</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($avgScore, 2) }}
  </div>
  <div class="text-xs text-slate-500 ">Rata-rata Nilai</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($passRate, 2) }}%
  </div>
  <div class="text-xs text-slate-500 ">Kelulusan</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($pageCount) }}
  </div>
  <div class="text-xs text-slate-500 ">Halaman Ini</div>
  </div>
 </div>

 <x-slot:actions>
  <div class="flex flex-wrap gap-2">
  @if ($hasFilter && Route::has('student.certificates.index'))
   <a href="{{ route('student.certificates.index') }}"
   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition">
   Hapus Filter
   </a>
  @endif>
  </div>
 </x-slot:actions>
 </div>

 {{-- ==================== RINGKASAN KPI (opsional, jika ingin pakai x-stat-card) ==================== --}}
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
 <x-stat-card label="Total Sertifikat" :value="number_format($total)" />
 <x-stat-card label="Rata-rata Nilai" :value="number_format($avgScore, 2)" />
 <x-stat-card label="Tingkat Kelulusan" :value="number_format($passRate, 2) . '%'" />
 <x-stat-card label="Halaman Ini" :value="number_format($pageCount)" />
 </div>

 {{-- ==================== FILTER ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right">
 <form method="get" class="grid grid-cols-1 md:grid-cols-3 gap-3">
  {{-- Cari --}}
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
   value="{{ $q }}"
   placeholder="No sertifikat / kode validasi / judul program…"
   class="pl-10 pr-3 py-2 w-full rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 placeholder-slate-400500"
   />
  </div>
  </div>

  {{-- Program --}}
  <div>
  <label for="program_id" class="block text-xs font-semibold text-slate-500 mb-1">Program</label>
  <select
   id="program_id"
   name="program_id"
   class="w-full rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 "
  >
   <option value="">Semua program</option>
   @foreach($programOptions as $pid => $ptitle)
   <option value="{{ $pid }}" @selected((string)$programId === (string)$pid)>{{ $ptitle }}</option>
   @endforeach
  </select>
  </div>

  {{-- Actions --}}
  <div class="flex items-end gap-2">
  <button type="submit"
   class="px-4 py-2 rounded-2xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
   Terapkan
  </button>
  @if (Route::has('student.certificates.index'))
   <a href="{{ route('student.certificates.index') }}"
   class="px-3 py-2 rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors transition">
   Reset
   </a>
  @endif
  </div>
 </form>
 </div>

 {{-- ==================== DAFTAR SERTIFIKAT ==================== --}}
 <div class="card-soft" variant="cool" density="soft" position="bottom-left" class="p-0">
 @if ($total === 0)
  <p class="p-6 text-sm text-center text-slate-500 ">Belum ada sertifikat.</p>
 @else
  <ul class="divide-y divide-slate-200/70 ">
  @foreach ($certificates as $c)
   @php
   $date = $c->issue_date ?? $c->issued_date ?? $c->created_at ?? null;
   $score = $c->final_score ?? $c->score ?? null;
   $passed = is_numeric($score) ? ($score >= 60) : null; // ambang kelulusan 60
   $statusText = is_null($passed) ? '—' : ($passed ? 'Lulus' : 'Tidak Lulus');

   $badgeClassLight = is_null($passed) ? 'bg-slate-100 text-slate-700'
      : ($passed ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700');
   $badgeClassDark = is_null($passed) ? ' '
      : ($passed ? 'bg-emerald-100 text-emerald-700 ' : 'bg-rose-100 text-rose-700');

   $downloadable = ($c->certificate_path ?? $c->file_path ?? null);
   $downloadUrl = $downloadable ? URL::signedRoute('student.certificates.download', $c) : null;
   @endphp

   <li class="p-4 sm:p-5">
   <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="min-w-0">
    <div class="flex items-center gap-2">
     <h3 class="font-semibold text-slate-800 truncate">
     {{ $c->custom_title ?? optional($c->program)->title ?? 'Sertifikat' }}
     </h3>
     <span class="text-[11px] px-2 py-0.5 rounded {{ $badgeClassLight }} {{ $badgeClassDark }}">
     {{ $statusText }}
     </span>
    </div>
    <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-4 gap-y-1">
     <span>No:
     <span class="font-semibold text-slate-700 ">
      {{ $c->certificate_number ?? '—' }}
     </span>
     </span>
     <span>Kode:
     <span class="font-semibold text-slate-700 ">
      {{ $c->validation_code ?? '—' }}
     </span>
     </span>
     <span>Terbit:
     <span class="font-semibold text-slate-700 ">
      {{ $date ? \Illuminate\Support\Carbon::parse($date)->format('d M Y') : '—' }}
     </span>
     </span>
     <span>Nilai:
     <span class="font-semibold text-slate-700 ">
      {{ is_null($score) ? '—' : number_format((float)$score, 2) }}
     </span>
     </span>
    </div>
    </div>

    <div class="flex items-center gap-2 shrink-0">
    @if($downloadUrl)
     <a href="{{ $downloadUrl }}"
     class="inline-flex items-center gap-2 px-3 py-2 rounded-2xl bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
     Unduh
     </a>
    @else
     <span class="inline-flex items-center gap-2 px-3 py-2 rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm text-slate-500 ">
     File belum tersedia
     </span>
    @endif
    </div>
   </div>

   @if(!empty($c->custom_description))
    <p class="mt-2 text-sm text-slate-600 whitespace-pre-wrap">
    {{ $c->custom_description }}
    </p>
   @endif
   </li>
  @endforeach
  </ul>

  @if (method_exists($certificates, 'hasPages') && $certificates->hasPages())
  <div class="px-4 py-3">
   {{ $certificates->withQueryString()->links() }}
  </div>
  @endif
 @endif
 </div>

</div>
@endsection
