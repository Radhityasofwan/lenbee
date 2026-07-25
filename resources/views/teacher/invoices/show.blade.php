{{-- Teacher Invoice Detail --}}
@extends('layouts.app')

@section('title', 'Invoice: ' . $invoice->invoice_number)

@section('content')
@php $inv = $invoice; @endphp

<div class="max-w-2xl mx-auto space-y-6">

 <div class="flex flex-wrap items-start justify-between gap-3">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">🧾 {{ $inv->invoice_number }}</h1>
   <p class="text-sm text-slate-500">{{ $inv->student->name ?? '—' }} · {{ $inv->issue_date?->format('d M Y') ?? $inv->created_at->format('d M Y') }}</p>
  </div>
  <div class="flex items-center gap-2">
   <a href="{{ route('teacher.invoices.pdf', $inv) }}"
    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white text-sm font-bold shadow-sm transition-colors" style="background:var(--grad-oak-walnut)">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
    Download PDF
   </a>
   <a href="{{ route('teacher.invoices.index') }}" class="px-4 py-2.5 rounded-2xl bg-[#FEFCFA] border-2 border-[var(--wood-border)] text-sm font-bold text-[#4A3728] hover:bg-[#F7F2EC]">← Kembali</a>
  </div>
 </div>

 {{-- Status --}}
 <div class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6">
  <div class="flex items-center justify-between mb-4">
   <h3 class="text-base font-extrabold text-slate-800">Status</h3>
   <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold
    {{ $inv->isPaid() ? 'bg-[#EDE6DC] text-[#6B8A6B]' : ($inv->isOverdue() ? 'bg-[#F5EEE5] text-[#C49A72]' : 'bg-[#F5EEE5] text-[#B8A080]') }}">
    {{ $inv->status_display_name }}
   </span>
  </div>

  <div class="grid grid-cols-2 gap-4 text-sm">
   <div>
    <span class="text-slate-500">Total</span>
    <p class="text-xl font-extrabold text-slate-800">{{ $inv->formatted_amount }}</p>
   </div>
   <div>
    <span class="text-slate-500">Jatuh Tempo</span>
    <p class="font-bold text-slate-800">{{ $inv->due_date?->format('d M Y') ?? '—' }}</p>
   </div>
   <div>
    <span class="text-slate-500">Tanggal Terbit</span>
    <p class="text-slate-700">{{ $inv->issue_date?->format('d M Y') ?? '—' }}</p>
   </div>
   <div>
    <span class="text-slate-500">Kategori</span>
    <p class="text-slate-700">{{ $inv->category ?? '—' }}</p>
   </div>
  </div>

  @if($inv->description)
  <div class="mt-4 p-4 rounded-2xl bg-slate-50">
   <p class="text-sm text-slate-600">{{ $inv->description }}</p>
  </div>
  @endif
 </div>

 {{-- Jadwal terkait --}}
 @if($inv->schedules->isNotEmpty())
 <div class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6">
  <h3 class="text-base font-extrabold text-slate-800 mb-3">📅 Jadwal Terkait ({{ $inv->schedules->count() }})</h3>
  <div class="space-y-2">
   @foreach($inv->schedules as $s)
   <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50">
    <div>
     <p class="text-sm font-bold text-slate-800">{{ $s->title }}</p>
     <p class="text-xs text-slate-500">{{ $s->student->name ?? '—' }} · {{ $s->start_time?->format('d M Y H:i') ?? '—' }} · {{ $s->duration }} jam</p>
    </div>
    <span class="text-sm font-bold text-slate-700">Rp {{ number_format($s->total_fee, 0, ',', '.') }}</span>
   </div>
   @endforeach
  </div>
 </div>
 @endif

</div>
@endsection
