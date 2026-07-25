@extends('layouts.app')

@section('content')
@php
 $q = $q ?? request('q', '');
 $status = $status ?? request('status', '');
 $category = $category ?? request('category', '');
 $from = $from ?? request('from', '');
 $to = $to ?? request('to', '');

 $fmt = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');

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
 $remindUrl = fn ($invoice, string $to) => route('owner.invoices.remind', ['invoice' => $invoice->id, 'to' => $to]);
@endphp

<div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight">Invoice</h1>
 <p class="text-sm text-gray-500">Buat, kelola, dan kirim pengingat tagihan.</p>
 </div>
 <a href="{{ route('owner.invoices.create') }}"
 class="inline-flex items-center h-10 px-4 rounded-2xl bg-gray-900 text-white hover:bg-black">
 + Buat Invoice
 </a>
</div>

<div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-6">
 <div class="bg-white rounded-2xl border border-gray-200 p-4">
 <div class="text-xs text-gray-500">Total Invoice</div>
 <div class="text-lg font-semibold">{{ number_format($stats['total'] ?? 0) }}</div>
 </div>
 <div class="bg-white rounded-2xl border border-gray-200 p-4">
 <div class="text-xs text-gray-500">Menunggu</div>
 <div class="text-lg font-semibold">{{ number_format($stats['pending'] ?? 0) }}</div>
 </div>
 <div class="bg-white rounded-2xl border border-gray-200 p-4">
 <div class="text-xs text-gray-500">Lunas</div>
 <div class="text-lg font-semibold">{{ number_format($stats['paid'] ?? 0) }}</div>
 </div>
 <div class="bg-white rounded-2xl border border-gray-200 p-4">
 <div class="text-xs text-gray-500">Terlambat</div>
 <div class="text-lg font-semibold">{{ number_format($stats['overdue'] ?? 0) }}</div>
 </div>
 <div class="bg-white rounded-2xl border border-gray-200 p-4">
 <div class="text-xs text-gray-500">Dibatalkan</div>
 <div class="text-lg font-semibold">{{ number_format($stats['void'] ?? 0) }}</div>
 </div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-4 mb-5">
 <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
 <div class="md:col-span-4">
  <label class="block text-xs font-semibold text-gray-600 mb-1">Cari</label>
  <input type="text" name="q" value="{{ $q }}" placeholder="Nomor invoice, siswa, atau deskripsi"
   class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
 </div>
 <div class="md:col-span-2">
  <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
  <select name="status" class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
  <option value="">Semua</option>
  <option value="pending" @selected($status==='pending')>Menunggu</option>
  <option value="paid" @selected($status==='paid')>Lunas</option>
  <option value="defaulted" @selected($status==='defaulted')>Gagal Bayar</option>
  <option value="void" @selected($status==='void')>Dibatalkan</option>
  </select>
 </div>
 <div class="md:col-span-2">
  <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
  <select name="category" class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
  <option value="">Semua</option>
  @foreach ($categories ?? [] as $cat)
   <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
  @endforeach
  </select>
 </div>
 <div class="md:col-span-2">
  <label class="block text-xs font-semibold text-gray-600 mb-1">Dari</label>
  <input type="date" name="from" value="{{ $from }}" class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
 </div>
 <div class="md:col-span-2">
  <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai</label>
  <input type="date" name="to" value="{{ $to }}" class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
 </div>
 <div class="md:col-span-2 flex items-end">
  <button type="submit"
   class="w-full h-10 inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white hover:bg-gray-50">
  Terapkan
  </button>
 </div>
 </form>
</div>

<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
 @if ($invoices->count() === 0)
 <div class="p-10 text-center">
  <div class="mx-auto mb-2 h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
  <svg class="h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h12v2H6V2ZM4 6h16v14H4V6Zm2 2v10h12V8H6Z"/></svg>
  </div>
  <p class="text-sm text-gray-600">Belum ada invoice yang cocok.</p>
  <div class="mt-4">
  <a href="{{ route('owner.invoices.create') }}"
   class="inline-flex items-center h-10 px-4 rounded-2xl bg-gray-900 text-white hover:bg-black">
   + Buat Invoice
  </a>
  </div>
 </div>
 @else
 <div class="overflow-x-auto">
  <table class="table-clean min-w-full text-sm">
  <thead class="bg-gray-50 border-b border-gray-200">
   <tr class="text-left text-gray-600">
   <th class="py-3 px-4 font-semibold">Invoice #</th>
   <th class="py-3 px-4 font-semibold">Siswa</th>
   <th class="py-3 px-4 font-semibold">Kategori</th>
   <th class="py-3 px-4 font-semibold">Total</th>
   <th class="py-3 px-4 font-semibold">Jatuh Tempo</th>
   <th class="py-3 px-4 font-semibold">Status</th>
   <th class="py-3 px-4 font-semibold w-64">Aksi</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-gray-100">
   @foreach ($invoices as $inv)
   @php
    $student = $inv->student;
    $parent = $inv->parent ?? $student?->parent;
    $waStudent = $hasWa($student?->whatsapp);
    $waParent = $hasWa($parent?->whatsapp);
   @endphp
   <tr class="hover:bg-gray-50">
    <td class="py-3 px-4 font-semibold text-gray-900">{{ $inv->invoice_number ?? ('INV-'.$inv->id) }}</td>
    <td class="py-3 px-4 text-gray-700">
    <div class="font-semibold text-gray-900">{{ $student?->name ?? '—' }}</div>
    <div class="text-xs text-gray-500">{{ $student?->email ?? '' }}</div>
    </td>
    <td class="py-3 px-4 text-gray-700">{{ $inv->category ?? '—' }}</td>
    <td class="py-3 px-4 font-semibold text-gray-900 whitespace-nowrap">
    {{ $fmt($inv->total_amount ?? $inv->amount ?? 0) }}
    </td>
    <td class="py-3 px-4 text-gray-600 whitespace-nowrap">
    {{ optional($inv->due_date)->format('d/m/Y') ?? '—' }}
    </td>
    <td class="py-3 px-4">
    <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full {{ $statusBadge($inv->status) }}">
     {{ $statusLabel($inv->status ?? '-') }}
    </span>
    </td>
    <td class="py-3 px-4">
    <div class="flex flex-wrap items-center gap-2">
     <a href="{{ route('owner.invoices.show', $inv->id) }}"
     class="px-4 py-2.5 text-xs rounded-lg border border-gray-300 hover:bg-gray-50">
     Detail
     </a>

     @if ($inv->status === 'pending')
     <form method="POST" action="{{ route('owner.invoices.void', $inv->id) }}"
      onsubmit="return confirm('Batalkan invoice ini?')">
      @csrf
      @method('PATCH')
      <button type="submit"
       class="px-4 py-2.5 text-xs rounded-lg border border-[#D4C4B0] text-[#C49A72] hover:bg-[#F5EEE5]">
      Batalkan
      </button>
     </form>
     @endif

     @if ($waStudent)
     <a href="{{ $remindUrl($inv, 'student') }}" target="_blank" rel="noopener"
      class="px-4 py-2.5 text-xs rounded-lg border border-[#D4C4B0] text-[#6B8A6B] hover:bg-[#EDE6DC]">
      WA Siswa
     </a>
     @else
     <span class="text-[11px] text-gray-400">WA siswa belum ada</span>
     @endif

     @if ($waParent)
     <a href="{{ $remindUrl($inv, 'parent') }}" target="_blank" rel="noopener"
      class="px-4 py-2.5 text-xs rounded-lg border border-[#D4C4B0] text-[#6B5B4A] hover:bg-[#EDE6DC]">
      WA Ortu
     </a>
     @else
     <span class="text-[11px] text-gray-400">WA ortu belum ada</span>
     @endif
    </div>
    </td>
   </tr>
   @endforeach
  </tbody>
  </table>
 </div>

 <div class="p-3 border-t border-gray-200">
  {{ $invoices->onEachSide(1)->links() }}
 </div>
 @endif
</div>
@endsection
