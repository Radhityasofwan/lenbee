{{-- Teacher Invoices — List + Ready + Manual Create --}}
@extends('layouts.app')

@section('title', 'Invoice')

@section('content')
@php $students = $students ?? []; @endphp
<div class="space-y-8">

 <div class="flex flex-wrap items-center justify-between gap-3">
  <h1 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
   <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
   Invoice
  </h1>
  <div class="flex items-center gap-2">
   <button onclick="document.getElementById('exportForm').classList.toggle('hidden')"
    class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50">
    <svg class="w-4 h-4 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
    Export PDF
   </button>
   <button onclick="document.getElementById('manualForm').classList.toggle('hidden')"
    class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50">
    + Invoice Manual
   </button>
  </div>
 </div>

 {{-- EXPORT PDF FORM --}}
 <div id="exportForm" class="hidden bg-white rounded-3xl ring-1 ring-slate-900/10 p-6">
  <h3 class="text-base font-bold text-slate-800 mb-1">Export Invoice PDF</h3>
  <p class="text-xs text-slate-500 mb-4">Filter jadwal by tanggal & siswa, lalu preview sebelum download.</p>
  <form id="exportPdfForm" method="POST" action="{{ route('teacher.schedules.export-invoices') }}" class="space-y-3">
   @csrf
   <div class="flex flex-wrap items-end gap-3">
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Dari</label>
     <input type="date" name="from" id="expFrom" required class="rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm">
    </div>
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Sampai</label>
     <input type="date" name="to" id="expTo" required class="rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm">
    </div>
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Siswa</label>
     <select name="student_id" id="expStudent" class="rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm">
      <option value="">Semua Siswa</option>
      @foreach($students as $id => $name)
      <option value="{{ $id }}">{{ $name }}</option>
      @endforeach
     </select>
    </div>
   </div>
   <div class="flex items-center gap-2 pt-2">
    <a href="#" id="previewBtn" onclick="previewExport(); return false;" target="_blank"
     class="px-5 py-2.5 rounded-xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50 transition-colors">
     <svg class="w-4 h-4 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
     Preview
    </a>
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-500">
     <svg class="w-4 h-4 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
     Download PDF
    </button>
   </div>
  </form>
 </div>

 <script>
 function previewExport() {
  var f = document.getElementById('expFrom').value;
  var t = document.getElementById('expTo').value;
  var s = document.getElementById('expStudent').value;
  var url = '{{ route('teacher.schedules.export-invoices-preview') }}?from='+f+'&to='+t;
  if(s) url += '&student_id='+s;
  window.open(url, '_blank');
 }
 </script>
  </form>
 </div>

 {{-- ===== FORM MANUAL CREATE ===== --}}
 <div id="manualForm" class="hidden bg-white rounded-3xl ring-1 ring-slate-900/10 p-6">
  <h3 class="text-base font-bold text-slate-800 mb-4">📝 Buat Invoice Manual</h3>
  <form method="POST" action="{{ route('teacher.invoices.store') }}" class="space-y-4">
   @csrf
   <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Siswa</label>
     <select name="student_id" required class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm">
      <option value="">Pilih siswa</option>
      @foreach($students as $id => $name)
      <option value="{{ $id }}">{{ $name }}</option>
      @endforeach
     </select>
    </div>
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Jumlah (Rp)</label>
     <input type="number" name="amount" required min="1000" step="1000" placeholder="100000"
      class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm">
    </div>
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi</label>
     <input type="text" name="description" placeholder="Biaya les..." maxlength="500"
      class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm">
    </div>
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Jatuh Tempo</label>
     <input type="date" name="due_date" value="{{ now()->addDays(7)->format('Y-m-d') }}"
      class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm">
    </div>
   </div>
   <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-500">Buat Invoice</button>
  </form>
 </div>

 {{-- ===== SIAP DI-INVOICE ===== --}}
 @if($readyToInvoice->isNotEmpty())
 <div class="card-soft rounded-3xl" variant="default" density="soft">
  <h3 class="text-base font-bold text-slate-800 mb-4">📋 Siap Dibuat Invoice ({{ $readyToInvoice->count() }})</h3>
  <div class="space-y-2">
   @foreach($readyToInvoice as $s)
   <div class="flex items-center justify-between p-4 rounded-2xl bg-white ring-1 ring-slate-900/10">
    <div>
     <p class="text-sm font-bold text-slate-800">{{ $s->title }}</p>
     <p class="text-xs text-slate-500">
      {{ $s->student->name ?? '—' }} · {{ $s->start_time?->format('d M Y H:i') ?? '—' }} · {{ $s->duration }} jam
     </p>
    </div>
    <div class="flex items-center gap-3">
     <span class="text-sm font-bold text-emerald-700">Rp {{ number_format($s->total_fee, 0, ',', '.') }}</span>
     <form method="POST" action="{{ route('teacher.schedules.invoice', $s) }}">
      @csrf
      <input type="hidden" name="mode" value="single">
      <button class="px-3 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-500">Buat Invoice</button>
     </form>
    </div>
   </div>
   @endforeach
  </div>
  @if($readyToInvoice->count() > 1)
  <form method="POST" action="{{ route('teacher.schedules.invoice', $readyToInvoice->first()) }}" class="mt-4">
   @csrf
   <input type="hidden" name="mode" value="monthly">
   <button class="px-5 py-2.5 rounded-xl border-2 border-indigo-200 text-sm font-bold text-indigo-700 hover:bg-indigo-50">📅 Gabung Semua Jadi Invoice Bulanan</button>
  </form>
  @endif
 </div>
 @endif

 {{-- ===== DAFTAR INVOICE ===== --}}
 <div class="card-soft rounded-3xl" variant="cool" density="soft">
  <h3 class="text-base font-bold text-slate-800 mb-4">📄 Invoice Terkirim</h3>
  @forelse($invoices as $inv)
  <div class="flex items-center justify-between p-4 rounded-2xl bg-white ring-1 ring-slate-900/10 mb-2">
   <a href="{{ route('teacher.invoices.show', $inv) }}" class="flex-1 min-w-0 hover:bg-slate-50 -m-2 p-2 rounded-xl transition-colors">
    <p class="text-sm font-bold text-slate-800 truncate">{{ $inv->invoice_number }}</p>
    <p class="text-xs text-slate-500">{{ $inv->student->name ?? '—' }} · {{ $inv->description }}</p>
   </a>
   <div class="shrink-0 flex items-center gap-3 ml-3">
    <span class="text-sm font-bold text-slate-800">{{ $inv->formatted_amount }}</span>
    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold
     {{ $inv->isPaid() ? 'bg-emerald-100 text-emerald-700' : ($inv->isOverdue() ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
     {{ $inv->status_display_name }}
    </span>
    {{-- Quick actions --}}
    @if(!$inv->isPaid() && !$inv->isVoid())
    <form method="POST" action="{{ route('teacher.invoices.update', $inv) }}" class="inline">
     @csrf @method('PATCH')
     <input type="hidden" name="status" value="paid">
     <button class="px-2.5 py-1.5 rounded-lg bg-emerald-100 text-emerald-700 text-[11px] font-bold hover:bg-emerald-200" title="Tandai Lunas">✅</button>
    </form>
    @endif
    @if(!$inv->isPaid())
    <form method="POST" action="{{ route('teacher.invoices.destroy', $inv) }}" class="inline"
     onsubmit="return confirm('Hapus invoice ini?')">
     @csrf @method('DELETE')
     <button class="px-2.5 py-1.5 rounded-lg bg-rose-100 text-rose-600 text-[11px] font-bold hover:bg-rose-200" title="Hapus">🗑</button>
    </form>
    @endif
   </div>
  </div>
  @empty
  <div class="text-center py-10">
   <p class="text-4xl mb-3">🧾</p>
   <p class="text-sm text-slate-500 font-bold">Belum ada invoice</p>
   <p class="text-xs text-slate-400 mt-1">Selesaikan jadwal dengan tarif → Generate Invoice → Muncul di sini</p>
  </div>
  @endforelse
  @if($invoices->hasPages())
  <div class="mt-4">{{ $invoices->links() }}</div>
  @endif
 </div>

</div>
@endsection
