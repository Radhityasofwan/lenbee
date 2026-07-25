@extends('layouts.app')

@section('title', 'Sertifikat')

@section('content')
@php
 $certificates = $certificates ?? collect();
 $search = trim((string) request('search', ''));
 $programId = (string) request('program_id', '');
 $dateFrom = (string) request('date_from', '');
 $dateTo = (string) request('date_to', '');

 $total = method_exists($certificates, 'total') ? $certificates->total()
   : (method_exists($certificates, 'count') ? $certificates->count() : (is_iterable($certificates) ? count($certificates) : 0));
 $pageCount = method_exists($certificates, 'count') ? $certificates->count()
   : (is_iterable($certificates) ? count($certificates) : 0);

 $hasFilter = $search !== '' || $programId !== '' || $dateFrom !== '' || $dateTo !== '';

 $programOptions = $programOptions ?? $certificates->pluck('program.title', 'program_id')->filter()->unique();
@endphp

<div class="space-y-8">
 <x-hero.conic
  variant="cool"
  density="soft"
  position="top-left"
  layout="split"
  title="Sertifikat"
  :subtitle="$hasFilter ? 'Daftar sertifikat sesuai filter.' : 'Kelola sertifikat untuk siswa di tenant Anda.'"
  class="rounded-3xl"
 >
  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
   <div>
    <div class="text-lg sm:text-2xl font-bold text-slate-900">{{ number_format($total) }}</div>
    <div class="text-[11px] sm:text-xs text-slate-500">Total</div>
   </div>
   <div>
    <div class="text-lg sm:text-2xl font-bold text-slate-900">{{ number_format($pageCount) }}</div>
    <div class="text-[11px] sm:text-xs text-slate-500">Halaman Ini</div>
   </div>
   <div>
    @if (Route::has('certificates.create'))
     <a href="{{ route('certificates.create') }}"
      class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition text-sm sm:text-base">
      <x-icon name="plus" class="w-4 h-4" /> Buat Sertifikat
     </a>
    @endif
   </div>
  </div>
 </x-hero.conic>

 <x-section.conic variant="default" density="soft" position="top-right">
  <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
   <div class="sm:col-span-2 lg:col-span-2">
    <label for="search" class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Cari</label>
    <input id="search" name="search" value="{{ $search }}" placeholder="No sertifikat / kode / nama siswa..."
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm sm:text-base text-slate-700" />
   </div>
   <div>
    <label for="program_id" class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Program</label>
    <select id="program_id" name="program_id"
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm sm:text-base text-slate-700">
     <option value="">Semua Program</option>
     @foreach($programOptions as $id => $name)
      <option value="{{ $id }}" @selected($programId === (string) $id)>{{ $name }}</option>
     @endforeach
    </select>
   </div>
   <div>
    <label for="date_from" class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Dari</label>
    <input id="date_from" name="date_from" type="date" value="{{ $dateFrom }}"
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm sm:text-base text-slate-700" />
   </div>
   <div>
    <label for="date_to" class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Sampai</label>
    <input id="date_to" name="date_to" type="date" value="{{ $dateTo }}"
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm sm:text-base text-slate-700" />
   </div>
   <div class="flex items-end gap-2 lg:col-span-1">
    <button class="px-4 py-2.5 rounded-2xl bg-brand-500 text-white text-sm sm:text-base font-semibold hover:bg-brand-600 focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">Terapkan</button>
    @if($hasFilter)
     <a href="{{ route('certificates.index') }}" class="text-sm font-semibold text-slate-600 underline-offset-2 hover:underline">Reset</a>
    @endif
   </div>
  </form>
 </x-section.conic>

 <x-section.conic variant="cool" density="soft" position="bottom-left" class="p-0">
  @if ($total === 0)
   <p class="p-6 text-sm text-center text-slate-500">Belum ada sertifikat.</p>
  @else
   <ul class="divide-y divide-slate-200/70">
    @foreach ($certificates as $c)
     @php
      $date = $c->issue_date ?? $c->issued_date ?? $c->created_at ?? null;
      $score = $c->final_score ?? $c->score ?? null;
      $status = $c->status ?? (is_null($score) ? '—' : ((float)$score >= 60 ? 'Lulus' : 'Tidak Lulus'));
     @endphp
     <li class="p-4 sm:p-5">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
       <div class="min-w-0">
        <div class="flex items-center gap-2">
         <h3 class="font-semibold text-slate-800 truncate">
          {{ $c->custom_title ?? optional($c->program)->title ?? 'Sertifikat' }}
         </h3>
         <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-700">
          {{ $status }}
         </span>
        </div>
        <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-4 gap-y-1">
         <span>Siswa:
          <span class="font-semibold text-slate-700">{{ optional($c->student)->name ?? '—' }}</span>
         </span>
         <span>Program:
          <span class="font-semibold text-slate-700">{{ optional($c->program)->title ?? '—' }}</span>
         </span>
         <span>Terbit:
          <span class="font-semibold text-slate-700">{{ $date ? \Illuminate\Support\Carbon::parse($date)->format('d M Y') : '—' }}</span>
         </span>
         <span>Nilai:
          <span class="font-semibold text-slate-700">{{ is_null($score) ? '—' : number_format((float)$score, 2) }}</span>
         </span>
        </div>
       </div>

       <div class="flex flex-wrap items-center gap-2 shrink-0">
        @can('view', $c)
         <a href="{{ route('certificates.show', $c) }}"
          class="px-3 py-2 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors transition">
          Detail
         </a>
        @endcan
        @can('download', $c)
         <a href="{{ route('certificates.download', $c) }}"
          class="px-3 py-2 rounded-2xl bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
          Unduh
         </a>
        @endcan
        @can('regenerate', $c)
         <form method="post" action="{{ route('certificates.regenerate', $c) }}">
          @csrf
          <button type="submit" class="px-3 py-2 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] text-sm hover:bg-slate-100 transition-colors">Regenerate</button>
         </form>
        @endcan
        @can('delete', $c)
         <form method="post" action="{{ route('certificates.destroy', $c) }}" onsubmit="return confirm('Hapus sertifikat ini?')">
          @csrf @method('DELETE')
          <button type="submit" class="px-3 py-2 rounded-2xl bg-[#C49A72] text-white text-sm hover:bg-[#B08050]">Hapus</button>
         </form>
        @endcan
       </div>
      </div>
     </li>
    @endforeach
   </ul>

   @if (method_exists($certificates, 'hasPages') && $certificates->hasPages())
    <div class="px-4 py-3">
     {{ $certificates->withQueryString()->links() }}
    </div>
   @endif
  @endif
 </x-section.conic>
</div>
@endsection
