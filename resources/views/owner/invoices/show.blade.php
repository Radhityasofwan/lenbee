@extends('layouts.app')

@section('content')
@php
 $fmt = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
 $student = $invoice->student;
 $parent = $invoice->parent ?? $student?->parent;

 $total = (float) ($invoice->total_amount ?? $invoice->amount ?? 0);
 $paid = (float) ($invoice->total_paid ?? 0);
 $balance = max($total - $paid, 0);

 $statusBadge = function ($s) {
 $s = \Illuminate\Support\Str::of((string) $s)->lower()->value();
 return match ($s) {
  'paid', 'lunas' => 'bg-[#EDE6DC] text-[#6B8A6B]',
  'pending', 'menunggu' => 'bg-[#F5EEE5] text-[#B8A080]',
  'defaulted', 'overdue','gagal bayar','terlambat'
     => 'bg-[#F5EEE5] text-[#C49A72]',
  'void', 'dibatalkan' => 'bg-slate-100 text-slate-700',
  default  => 'bg-slate-100 text-slate-700',
 };
 };

 $statusLabel = function ($s) {
 $s = \Illuminate\Support\Str::of((string) $s)->lower()->value();
 return match ($s) {
  'paid' => 'Lunas',
  'pending' => 'Menunggu',
  'defaulted' => 'Gagal Bayar',
  'void' => 'Dibatalkan',
  default => \Illuminate\Support\Str::title($s),
 };
 };

 $hasWa = fn (?string $number) => preg_replace('/\D+/', '', (string) $number) !== '';
@endphp

<div class="mb-6 flex items-start justify-between gap-4">
 <div>
 <h1 class="text-2xl font-bold tracking-tight">Invoice #{{ $invoice->invoice_number ?? $invoice->id }}</h1>
 <p class="text-sm text-gray-500">
  Diterbitkan: {{ optional($invoice->issue_date ?? $invoice->created_at)->format('d M Y') ?? '—' }}
  @if ($invoice->due_date)
  • Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}
  @endif
 </p>
 </div>
 <div class="flex items-center gap-2">
 <span class="inline-flex items-center px-2.5 py-1 text-xs rounded-full {{ $statusBadge($invoice->status) }}">
  {{ $statusLabel($invoice->status ?? '-') }}
 </span>
 <a href="{{ route('owner.invoices.index') }}"
  class="inline-flex items-center h-9 px-3 rounded-lg border border-gray-300 hover:bg-gray-50">
  Kembali
 </a>
 </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <div class="lg:col-span-2 space-y-6">
 <div class="bg-white border border-gray-200 rounded-2xl p-6">
  <h3 class="font-semibold text-gray-900 mb-3">Ringkasan Tagihan</h3>
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
  <div class="rounded-2xl border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Total</div>
   <div class="text-lg font-semibold text-gray-900">{{ $fmt($total) }}</div>
  </div>
  <div class="rounded-2xl border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Terbayar</div>
   <div class="text-lg font-semibold text-[#6B8A6B]">{{ $fmt($paid) }}</div>
  </div>
  <div class="rounded-2xl border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Sisa</div>
   <div class="text-lg font-semibold {{ $balance > 0 ? 'text-[#C49A72]' : 'text-gray-900' }}">
   {{ $fmt($balance) }}
   </div>
  </div>
  <div class="rounded-2xl border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Kategori</div>
   <div class="text-lg font-semibold text-gray-900">{{ $invoice->category ?? '—' }}</div>
  </div>
  </div>
 </div>

 <div class="bg-white border border-gray-200 rounded-2xl p-6">
  <h3 class="font-semibold text-gray-900 mb-3">Rincian</h3>
  <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
  <div class="rounded-lg border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Nominal</div>
   <div class="font-semibold text-gray-900">{{ $fmt($invoice->amount ?? 0) }}</div>
  </div>
  <div class="rounded-lg border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Pajak / Tambahan</div>
   <div class="font-semibold text-gray-900">{{ $fmt($invoice->tax_amount ?? 0) }}</div>
  </div>
  </div>
  <div class="space-y-2 text-sm text-gray-700">
  <div>
   <div class="text-xs text-gray-500">Deskripsi</div>
   <div>{{ $invoice->description ?: '—' }}</div>
  </div>
  <div>
   <div class="text-xs text-gray-500">Catatan Internal</div>
   <div>{{ $invoice->notes ?: '—' }}</div>
  </div>
  </div>
 </div>

 <div class="bg-white border border-gray-200 rounded-2xl p-6">
  <h3 class="font-semibold text-gray-900 mb-3">Riwayat Pembayaran</h3>
  @forelse($invoice->transactions as $t)
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 py-2 border-b last:border-0 border-gray-200 text-sm">
   <div class="text-gray-600">
   {{ optional($t->created_at)->format('d M Y H:i') ?? '—' }}
   </div>
   <div class="text-gray-600 uppercase">
   {{ $t->method ?? ($t->channel ?? '-') }}
   </div>
   <div class="font-semibold text-[#6B8A6B] sm:text-right">
   {{ $fmt($t->amount ?? 0) }}
   </div>
  </div>
  @empty
  <div class="text-sm text-gray-500">Belum ada pembayaran.</div>
  @endforelse
 </div>
 </div>

 <div class="space-y-6">
 <div class="bg-white border border-gray-200 rounded-2xl p-6">
  <h3 class="font-semibold text-gray-900 mb-3">Penerima</h3>
  <div class="space-y-3 text-sm text-gray-700">
  <div>
   <div class="text-xs text-gray-500">Siswa</div>
   <div class="font-semibold text-gray-900">{{ $student?->name ?? '—' }}</div>
   <div class="text-xs text-gray-500">{{ $student?->email ?? '' }}</div>
   <div class="text-xs text-gray-500">WA: {{ $student?->whatsapp ?? 'Belum ada' }}</div>
  </div>
  <div class="pt-2 border-t border-gray-100">
   <div class="text-xs text-gray-500">Orang Tua</div>
   <div class="font-semibold text-gray-900">{{ $parent?->name ?? '—' }}</div>
   <div class="text-xs text-gray-500">{{ $parent?->email ?? '' }}</div>
   <div class="text-xs text-gray-500">WA: {{ $parent?->whatsapp ?? 'Belum ada' }}</div>
  </div>
  </div>

  <div class="mt-4 flex flex-wrap gap-2">
  @if ($hasWa($student?->whatsapp))
   <a href="{{ route('owner.invoices.remind', ['invoice' => $invoice->id, 'to' => 'student']) }}"
   target="_blank" rel="noopener"
   class="px-4 py-2.5 text-xs rounded-lg border border-[#D4C4B0] text-[#6B8A6B] hover:bg-[#EDE6DC]">
   WA Siswa
   </a>
  @else
   <span class="text-[11px] text-gray-400">WA siswa belum ada</span>
  @endif

  @if ($hasWa($parent?->whatsapp))
   <a href="{{ route('owner.invoices.remind', ['invoice' => $invoice->id, 'to' => 'parent']) }}"
   target="_blank" rel="noopener"
   class="px-4 py-2.5 text-xs rounded-lg border border-[#D4C4B0] text-[#6B5B4A] hover:bg-[#EDE6DC]">
   WA Ortu
   </a>
  @else
   <span class="text-[11px] text-gray-400">WA ortu belum ada</span>
  @endif
  </div>
 </div>

 <div class="bg-white border border-gray-200 rounded-2xl p-6">
  <h3 class="font-semibold text-gray-900 mb-3">Aksi</h3>
  <div class="flex flex-wrap gap-2">
  @if ($invoice->status === 'pending')
   <a href="{{ route('owner.invoices.edit', $invoice->id) }}"
   class="px-4 py-2.5 text-xs rounded-lg border border-gray-300 hover:bg-gray-50">
   Edit
   </a>
   <form method="POST" action="{{ route('owner.invoices.void', $invoice->id) }}"
    onsubmit="return confirm('Batalkan invoice ini?')">
   @csrf
   @method('PATCH')
   <button type="submit"
    class="px-4 py-2.5 text-xs rounded-lg border border-[#D4C4B0] text-[#C49A72] hover:bg-[#F5EEE5]">
    Batalkan
   </button>
   </form>
  @else
   <span class="text-xs text-gray-500">Invoice sudah final, tidak bisa diubah.</span>
  @endif
  </div>
 </div>
 </div>
</div>
@endsection
