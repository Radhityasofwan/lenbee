{{-- resources/views/student/invoices/index.blade.php --}}
@extends('layouts.app')

@section('content')
@php
 $q = $q ?? request('q');
 $status = $status ?? request('status');
 $from = $from ?? request('from');
 $to = $to ?? request('to');

 $routePrefix = $routePrefix ?? 'student';
 $heading = $heading ?? 'Tagihan Saya';
 $subtitle = $subtitle ?? 'Kelola dan pantau status pembayaran Anda.';

 $fmt = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');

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
@endphp

@section('title', $heading)

<div class="space-y-6">

 {{-- ===== HERO COLORFUL (stat ringan) ===== --}}
 <div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" class="rounded-3xl">
 <h1 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 ">
  {{ $heading }}
 </h1>
 <p class="text-sm text-slate-600 ">{{ $subtitle }}</p>

 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
  <div class="text-xs text-slate-500 ">Jumlah Tagihan</div>
  <div class="text-lg font-bold text-slate-900 ">{{ number_format($stats['count'] ?? 0) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
  <div class="text-xs text-slate-500 ">Total Nominal</div>
  <div class="text-lg font-bold">{{ $fmt($stats['total_nominal'] ?? 0) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
  <div class="text-xs text-slate-500 ">Sudah Dibayar</div>
  <div class="text-lg font-bold text-emerald-600 ">{{ $fmt($stats['total_paid'] ?? 0) }}</div>
  </div>
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] p-3 text-center">
  <div class="text-xs text-slate-500 ">Sisa Tagihan</div>
  <div class="text-lg font-bold {{ ($stats['total_due'] ?? 0) > 0 ? 'text-rose-600300' : '' }}">
   {{ $fmt($stats['total_due'] ?? 0) }}
  </div>
  </div>
 </div>

 <x-slot:actions>
  {{-- Filter bar --}}
  <form method="GET" class="flex flex-wrap items-end gap-2">
  <div>
   <label for="q" class="block text-xs font-semibold text-slate-600 ">Cari</label>
   <input id="q" name="q" value="{{ $q }}" placeholder="Nomor / deskripsi"
    class="rounded-2xl border-slate-200700 bg-white 
     px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400 focus:outline-none"/>
  </div>
  <div>
   <label for="status" class="block text-xs font-semibold text-slate-600 ">Status</label>
   <select id="status" name="status"
    class="rounded-2xl border-slate-200700 bg-white 
     px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400">
   <option value="">Semua</option>
   <option value="pending" @selected($status==='pending')>Pending</option>
   <option value="paid" @selected($status==='paid')>Lunas</option>
   <option value="defaulted" @selected($status==='defaulted')>Gagal Bayar</option>
   <option value="void" @selected($status==='void')>Dibatalkan</option>
   </select>
  </div>
  <div>
   <label for="from" class="block text-xs font-semibold text-slate-600 ">Dari</label>
   <input type="date" id="from" name="from" value="{{ $from }}"
    class="rounded-2xl border-slate-200700 bg-white 
     px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400"/>
  </div>
  <div>
   <label for="to" class="block text-xs font-semibold text-slate-600 ">Sampai</label>
   <input type="date" id="to" name="to" value="{{ $to }}"
    class="rounded-2xl border-slate-200700 bg-white 
     px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400"/>
  </div>
  <div class="mb-0.5">
   <button class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
   Terapkan
   </button>
  </div>
  </form>
 </x-slot:actions>
 </div>

 {{-- ===== TABEL LIST ===== --}}
 <div class="bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl ring-1 ring-slate-900/5 shadow-[0_2px_12px_rgba(0,0,0,.04)]">
 <div class="overflow-x-auto">
  <table class="table-clean bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden w-full text-sm">
  <thead class="text-left sticky top-0 bg-white/70 backdrop-blur border-b border-slate-200/70700/60">
   <tr>
   <th class="py-3 px-4 font-semibold text-slate-600 ">Invoice #</th>
   <th class="px-4 font-semibold text-slate-600 whitespace-nowrap">Tanggal</th>
   <th class="px-4 font-semibold text-slate-600 ">Kategori</th>
   <th class="px-4 font-semibold text-slate-600 ">Total</th>
   <th class="px-4 font-semibold text-slate-600 ">Status</th>
   <th class="px-4"></th>
   </tr>
  </thead>
  <tbody class="divide-y divide-slate-200/70 ">
  @forelse($invoices as $inv)
   <tr class="hover:bg-slate-100 transition-colors transition-colors">
   <td class="py-3 px-4 font-semibold text-slate-800 ">
    {{ $inv->invoice_number ?? ('INV-'.$inv->id) }}
   </td>
   <td class="px-4 text-slate-600 whitespace-nowrap">
    {{ optional($inv->issue_date ?? $inv->created_at)->format('d M Y') ?? '—' }}
   </td>
   <td class="px-4 text-slate-600 ">
    {{ $inv->category ?? '—' }}
   </td>
   <td class="px-4 text-slate-800 font-semibold whitespace-nowrap">
    {{ $fmt($inv->total_amount ?? $inv->amount ?? 0) }}
   </td>
   <td class="px-4">
    <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $statusBadge($inv->status) }}">
    {{ $statusLabel($inv->status ?? '-') }}
    </span>
   </td>
   <td class="px-4 text-right whitespace-nowrap">
    <a href="{{ route($routePrefix . '.invoices.show', $inv->id) }}"
    class="inline-flex items-center gap-1 rounded-xl border border-slate-200700
     bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 
     hover:bg-slate-50 hover:translate-x-1 transition-all duration-200:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-400">
    Detail
    </a>
   </td>
   </tr>
  @empty
   <tr>
   <td colspan="6" class="py-10">
    <div class="text-center text-slate-500 ">
    Tidak ada invoice.
    </div>
   </td>
   </tr>
  @endforelse
  </tbody>
  </table>
 </div>
 </div>

 {{-- Pagination --}}
 <div class="flex justify-between items-center gap-3">
 <p class="text-xs text-slate-500 ">
  Menampilkan {{ $invoices->firstItem() ?? 0 }}–{{ $invoices->lastItem() ?? 0 }}
  dari {{ $invoices->total() }} data
 </p>
 <div class="shrink-0">
  {{ $invoices->withQueryString()->links() }}
 </div>
 </div>
</div>
@endsection
