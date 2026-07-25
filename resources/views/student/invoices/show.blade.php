{{-- resources/views/student/invoices/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Invoice #'.($invoice->invoice_number ?? $invoice->id))

@section('content')
@php
 $fmt = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');
 $routePrefix = $routePrefix ?? 'student';

 $statusBadge = function ($s) {
 $s = \Illuminate\Support\Str::of((string)$s)->lower()->value();
 return match ($s) {
  'paid', 'lunas' => 'bg-[#EDE6DC] text-[#6B8A6B] ',
  'pending', 'menunggu' => 'bg-[#F5EEE5] text-[#B8A080] ',
  'defaulted', 'overdue','gagal bayar','terlambat'
     => 'bg-[#F5EEE5] text-[#C49A72]',
  'void', 'dibatalkan' => 'bg-slate-100 text-slate-700 ',
  default  => 'bg-slate-100 text-slate-700 ',
 };
 };

 $statusLabel = function ($s) {
 $s = \Illuminate\Support\Str::of((string)$s)->lower()->value();
 return match ($s) {
  'paid' => 'Lunas',
  'pending' => 'Menunggu',
  'defaulted' => 'Gagal Bayar',
  'void' => 'Dibatalkan',
  default => \Illuminate\Support\Str::title($s),
 };
 };

 $total = (float) ($invoice->total_amount ?? $invoice->amount ?? 0);
 $paid = (float) ($invoice->total_paid ?? 0);
 $balance = max($total - $paid, 0);
@endphp

<div class="space-y-6">

 {{-- ===== HERO COLORFUL ===== --}}
 <div class="card-gamify overflow-hidden" variant="default" density="soft" position="top-right" class="rounded-3xl">
 <div class="flex items-start justify-between gap-3">
  <div>
  <h1 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 ">
   Invoice #{{ $invoice->invoice_number ?? $invoice->id }}
  </h1>
  <p class="text-sm text-slate-600 ">
   Diterbitkan: {{ optional($invoice->issue_date ?? $invoice->created_at)->format('d M Y') ?? '—' }}
   @if($invoice->due_date)
   • Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}
   @endif
  </p>
  </div>
  <div class="flex items-center gap-2">
  <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusBadge($invoice->status) }}">
   {{ $statusLabel($invoice->status ?? '-') }}
  </span>
  @if (Route::has($routePrefix . '.invoices.index'))
   <a href="{{ route($routePrefix . '.invoices.index') }}"
   class="inline-flex items-center rounded-xl border border-slate-200700
    bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 
    hover:bg-slate-50 hover:translate-x-1 transition-all duration-200:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-400">
   Kembali
   </a>
  @endif
  </div>
 </div>

 <x-slot:actions>
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
   <div class="text-xs text-slate-500 ">Total</div>
   <div class="text-lg font-bold text-slate-900 ">{{ $fmt($total) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
   <div class="text-xs text-slate-500 ">Terbayar</div>
   <div class="text-lg font-bold text-[#6B8A6B] ">{{ $fmt($paid) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
   <div class="text-xs text-slate-500 ">Sisa</div>
   <div class="text-lg font-bold {{ $balance>0 ? 'text-[#C49A72]' : '' }}">{{ $fmt($balance) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
   <div class="text-xs text-slate-500 ">Kategori</div>
   <div class="text-lg font-bold">{{ $invoice->category ?? '—' }}</div>
  </div>
  </div>
 </x-slot:actions>
 </div>

 {{-- ===== JADWAL TERKAIT ===== --}}
 @if($invoice->relationLoaded('schedules') && $invoice->schedules->isNotEmpty())
 @php
  $schedules = $invoice->schedules->sortBy('start_time');
  $totalDuration = $schedules->sum(fn($s) => $s->duration ?? 0);
  $earliestDate  = $schedules->first()?->start_time?->format('d M Y');
  $latestDate    = $schedules->last()?->start_time?->format('d M Y');
 @endphp
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4 sm:p-6">
  <div class="flex items-center justify-between mb-4">
   <h3 class="font-semibold text-slate-800">
    Rincian Jadwal Les
    <span class="ml-2 text-xs font-normal text-slate-400">({{ $schedules->count() }} sesi · {{ $totalDuration }} jam)</span>
   </h3>
   @if($earliestDate && $latestDate && $earliestDate !== $latestDate)
   <span class="text-xs text-slate-400">{{ $earliestDate }} – {{ $latestDate }}</span>
   @endif
  </div>
  <div class="space-y-2">
   @foreach($schedules as $s)
   @php
    $fee = $s->total_fee ?? 0;
    $rate = (float)($s->hourly_rate ?? 0);
    $dur  = $s->duration ?? 0;
   @endphp
   <div class="flex items-start justify-between gap-4 p-3 rounded-2xl bg-slate-50">
    <div class="flex items-start gap-3 min-w-0">
     <div class="shrink-0 w-10 text-center pt-0.5">
      <div class="text-sm font-extrabold text-slate-700">{{ $s->start_time?->format('d') ?? '—' }}</div>
      <div class="text-[10px] text-slate-400 uppercase">{{ $s->start_time?->format('M') ?? '' }}</div>
     </div>
     <div class="min-w-0">
      <p class="text-sm font-semibold text-slate-800 truncate">{{ $s->title }}</p>
      <p class="text-xs text-slate-500 mt-0.5">
       {{ $s->start_time?->format('H:i') ?? '—' }}
       @if($s->end_time) – {{ $s->end_time->format('H:i') }} @endif
       @if($dur > 0) · {{ $dur }} jam @endif
       @if($s->teacher) · {{ $s->teacher->name }} @endif
      </p>
      @if($rate > 0)
      <p class="text-xs text-slate-400 mt-0.5">{{ $fmt($rate) }}/jam</p>
      @endif
     </div>
    </div>
    <div class="shrink-0 text-right">
     @if($fee > 0)
      <p class="text-sm font-bold text-slate-800">{{ $fmt($fee) }}</p>
     @else
      <p class="text-xs text-slate-400">—</p>
     @endif
     @php $attStatus = $s->attendances?->first()?->status ?? null; @endphp
     @if($attStatus)
      <span class="text-[10px] px-1.5 py-0.5 rounded-full font-semibold
       {{ $attStatus === 'present' ? 'bg-[#EDE6DC] text-[#6B8A6B]' : ($attStatus === 'late' ? 'bg-[#F5EEE5] text-[#B8A080]' : 'bg-[#F5EEE5] text-[#C49A72]') }}">
       {{ match($attStatus) { 'present' => 'Hadir', 'late' => 'Terlambat', 'absent' => 'Tidak Hadir', default => $attStatus } }}
      </span>
     @endif
    </div>
   </div>
   @endforeach
  </div>

  {{-- Subtotal rincian --}}
  @php $subTotal = $schedules->sum(fn($s) => $s->total_fee ?? 0); @endphp
  @if($subTotal > 0)
  <div class="mt-3 pt-3 border-t border-slate-100 flex justify-between items-center">
   <span class="text-xs text-slate-500">Total {{ $schedules->count() }} sesi</span>
   <span class="text-sm font-extrabold text-slate-800">{{ $fmt($subTotal) }}</span>
  </div>
  @endif
 </div>
 @else
 {{-- Fallback: tampilkan deskripsi saja --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4 sm:p-6">
  <h3 class="font-semibold text-slate-800 mb-1">Deskripsi</h3>
  <p class="text-sm text-slate-600">{{ $invoice->description ?: '—' }}</p>
 </div>
 @endif

 {{-- ===== PEMBAYARAN ===== --}}
 <div class="bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl ring-1 ring-slate-900/5 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4 sm:p-6">
 <h3 class="font-semibold text-slate-800 mb-3">Pembayaran</h3>
 @forelse($invoice->transactions as $t)
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 py-2 border-b last:border-0 border-slate-200/70700/60 text-sm">
  <div class="text-slate-600 ">
   {{ optional($t->created_at)->format('d M Y H:i') ?? '—' }}
  </div>
  <div class="text-slate-600 uppercase">
   {{ $t->method ?? ($t->channel ?? '-') }}
  </div>
  <div class="font-semibold text-[#6B8A6B] sm:text-right">
   {{ $fmt($t->amount ?? 0) }}
  </div>
  </div>
 @empty
  <div class="text-sm text-slate-500 ">Belum ada pembayaran.</div>
 @endforelse
 </div>
</div>
@endsection
