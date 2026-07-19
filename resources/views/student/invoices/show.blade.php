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
  'paid', 'lunas' => 'bg-emerald-100 text-emerald-700500/15 ',
  'pending', 'menunggu' => 'bg-amber-100 text-amber-700500/15 ',
  'defaulted', 'overdue','gagal bayar','terlambat'
     => 'bg-rose-100 text-rose-700500/15300',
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
   <div class="text-lg font-bold text-emerald-600 ">{{ $fmt($paid) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
   <div class="text-xs text-slate-500 ">Sisa</div>
   <div class="text-lg font-bold {{ $balance>0 ? 'text-rose-600300' : '' }}">{{ $fmt($balance) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
   <div class="text-xs text-slate-500 ">Kategori</div>
   <div class="text-lg font-bold">{{ $invoice->category ?? '—' }}</div>
  </div>
  </div>
 </x-slot:actions>
 </div>

 {{-- ===== DESKRIPSI / ITEM ===== --}}
 <div class="bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl ring-1 ring-slate-900/5 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4 sm:p-6">
 @php
  $hasLines = method_exists($invoice, 'lines') && ($invoice->lines?->count() ?? 0) > 0;
 @endphp
 @if($hasLines)
  <h3 class="font-semibold text-slate-800 mb-3">Item</h3>
  <div class="overflow-x-auto">
  <table class="table-clean bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden w-full text-sm">
   <thead class="text-left border-b border-slate-200/70700/60">
   <tr>
    <th class="py-2.5 pr-4 text-slate-600 ">Produk / Deskripsi</th>
    <th class="px-4 text-slate-600 ">Qty</th>
    <th class="px-4 text-slate-600 ">Harga</th>
    <th class="pl-4 text-slate-600 ">Subtotal</th>
   </tr>
   </thead>
   <tbody class="divide-y divide-slate-200/70 ">
   @foreach($invoice->lines as $ln)
    <tr class="hover:bg-slate-100 transition-colors transition-colors">
    <td class="py-2.5 pr-4 text-slate-800 ">
     {{ $ln->product->name ?? $ln->description ?? '—' }}
    </td>
    <td class="px-4 text-slate-600 whitespace-nowrap">{{ $ln->qty ?? 0 }}</td>
    <td class="px-4 text-slate-800 whitespace-nowrap">{{ $fmt($ln->price ?? 0) }}</td>
    <td class="pl-4 text-slate-800 font-semibold whitespace-nowrap">{{ $fmt($ln->subtotal ?? 0) }}</td>
    </tr>
   @endforeach
   </tbody>
  </table>
  </div>
 @else
  <h3 class="font-semibold text-slate-800 mb-1">Deskripsi</h3>
  <p class="text-sm text-slate-600 ">
  {{ $invoice->description ?: '—' }}
  </p>
 @endif
 </div>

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
  <div class="font-semibold text-emerald-600 sm:text-right">
   {{ $fmt($t->amount ?? 0) }}
  </div>
  </div>
 @empty
  <div class="text-sm text-slate-500 ">Belum ada pembayaran.</div>
 @endforelse
 </div>
</div>
@endsection
