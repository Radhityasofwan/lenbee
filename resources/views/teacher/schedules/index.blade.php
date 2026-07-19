{{-- Teacher Schedules --}}
@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('content')
@php
 $totalAll = method_exists($schedules, 'total') ? (int)$schedules->total() : count($schedules);
@endphp

<div class="space-y-6">

 {{-- HEADER --}}
 <div class="flex flex-wrap items-center justify-between gap-3">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Kelola Jadwal
   </h1>
   <p class="text-sm text-slate-500 mt-1">{{ number_format($totalAll) }} jadwal</p>
  </div>
  <div class="flex gap-2">
   <a href="{{ route('teacher.schedules.calendar') }}"
    class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
    style="background:linear-gradient(135deg,#F59E0B,#FBBF24)">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Kalender
   </a>
   <a href="{{ route('teacher.schedules.create') }}"
    class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
    style="background:linear-gradient(135deg,#6366F1,#8B5CF6)">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Jadwal Baru
   </a>
  </div>
 </div>

 {{-- FILTERS --}}
 <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4">
  <form method="get" class="grid grid-cols-2 sm:grid-cols-5 gap-3 items-end">
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Dari Tanggal</label>
    <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Sampai Tanggal</label>
    <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Status Bayar</label>
    <select name="paid" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
     <option value="">Semua</option>
     <option value="1" @selected(request('paid')==='1')>Sudah Dibayar</option>
     <option value="0" @selected(request('paid')==='0')>Belum Dibayar</option>
    </select>
   </div>
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Cari</label>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul/siswa..." class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
   <div class="flex gap-2">
    <button class="px-4 py-2 rounded-xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 transition">Filter</button>
    <a href="{{ route('teacher.schedules.index') }}" class="px-4 py-2 rounded-xl border-2 border-[#f0ece6] text-sm font-semibold hover:bg-slate-50 transition">Reset</a>
   </div>
  </form>
 </div>

 {{-- SCHEDULE LIST --}}
 <div class="space-y-3">
  @forelse($schedules as $s)
  @php
   $start = $s->start_time;
   $end   = $s->end_time;
   $isDone = $s->isCompleted();
   $isToday = $start?->isToday() ?? false;
   $isPast = $start?->isPast() ?? false;
   $studentName = $s->student->name ?? '—';
   $attendance = $s->attendances->firstWhere('student_id', $s->student_id);
   $attStatus = $attendance->status ?? null;
   $duration = $s->duration;
   $totalFee = $s->total_fee;
   $hasInvoice = $s->invoices->isNotEmpty();
   $invoice = $hasInvoice ? $s->invoices->first() : null;
   $isPaid = $invoice && $invoice->isPaid();
  @endphp

  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 sm:p-5 hover:ring-slate-900/20 transition-all
   {{ $isDone ? 'border-l-4 ' . ($isPaid ? 'border-l-emerald-400' : 'border-l-amber-400') : '' }}">
   <div class="flex flex-col sm:flex-row sm:items-center gap-4">

    {{-- Date --}}
    <div class="shrink-0 sm:w-32 text-center sm:text-left">
     <div class="text-lg font-extrabold text-slate-800">{{ $start?->format('d') ?? '—' }}</div>
     <div class="text-xs font-bold text-slate-400 uppercase">{{ $start?->translatedFormat('M Y') ?? '—' }}</div>
     <div class="text-[11px] text-slate-500 mt-1">{{ $start?->format('H:i') ?? '—' }} – {{ $end?->format('H:i') ?? '—' }}</div>
     @if($duration > 0)
     <div class="text-[10px] text-slate-400 mt-0.5">{{ $duration }} jam</div>
     @endif
    </div>

    {{-- Info --}}
    <div class="flex-1 min-w-0">
     <div class="flex items-center gap-2 flex-wrap">
      <p class="font-bold text-slate-800 truncate">{{ $s->title }}</p>
      {{-- Type badge --}}
      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold
       {{ $s->type === 'online' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700' }}">
       @if($s->type === 'online')
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 10l4.55-2.73a1 1 0 011.06.04 1 1 0 01.4.78v7.82a1 1 0 01-1.46.86L15 14"/></svg>
       @else
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
       @endif
       {{ $s->type === 'online' ? 'Online' : 'Offline' }}
      </span>
      {{-- Status --}}
      @if($isDone)
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Selesai
       </span>
      @else
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isPast ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        {{ $isPast ? 'Menunggu' : 'Terjadwal' }}
       </span>
      @endif
      {{-- Paid indicator --}}
      @if($hasInvoice)
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isPaid ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
         @if($isPaid)<polyline points="20 6 9 17 4 12"/>@else<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>@endif
        </svg>
        {{ $isPaid ? 'Lunas' : 'Belum Bayar' }}
       </span>
      @endif
     </div>
     <p class="text-xs text-slate-500 mt-1">
      Siswa: <strong>{{ $studentName }}</strong>
      @if($s->hourly_rate > 0) · <span class="text-emerald-600 font-bold">Rp {{ number_format($s->hourly_rate,0,',','.') }}/jam</span> @endif
      @if($totalFee > 0) · Total: <strong>Rp {{ number_format($totalFee,0,',','.') }}</strong> @endif
     </p>
     @if($isDone && $s->session_report)
      <p class="text-xs text-slate-400 mt-1 truncate">
       <svg class="w-3 h-3 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
       {{ Str::limit($s->session_report, 100) }}
      </p>
     @endif
    </div>

    {{-- Actions --}}
    <div class="shrink-0 flex items-center gap-2">
     <a href="{{ route('teacher.schedules.show', $s) }}"
      class="px-3 py-2 rounded-xl text-xs font-bold bg-white border-2 border-[#f0ece6] hover:bg-slate-50 transition-colors">
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
     </a>

     @if(!$isDone)
      <a href="{{ route('teacher.schedules.show', $s) }}"
       class="px-4 py-2 rounded-xl text-xs font-bold text-white shadow-md hover:shadow-lg transition-all"
       style="background:linear-gradient(135deg,#10B981,#34D399)">
       <svg class="w-4 h-4 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
       Selesai
      </a>
     @endif

     @if($isDone && $hasInvoice)
      <a href="{{ route('teacher.invoices.show', $invoice->id) }}"
       class="px-3 py-2 rounded-xl text-xs font-bold bg-violet-50 text-violet-700 hover:bg-violet-100 transition-colors">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </a>
     @endif

     {{-- Delete / Reset --}}
     @if(!$isDone)
     {{-- Jadwal belum selesai: Tampilkan tombol delete --}}
     <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
      onsubmit="return confirm('Hapus jadwal ini? Invoice terkait juga akan ikut dihapus atau diupdate.')">
      @csrf @method('DELETE')
      <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl text-xs font-bold bg-red-500 text-white hover:bg-red-600 transition-colors" title="Hapus Jadwal">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
       <span class="hidden sm:inline">Hapus</span>
      </button>
     </form>
     @else
     {{-- Jadwal sudah selesai: Tampilkan tombol reset + delete --}}
     <form method="POST" action="{{ route('teacher.schedules.reset', $s) }}" class="inline"
      onsubmit="return confirm('Reset jadwal ini? Invoice terkait akan ikut dihapus/diupdate. Ketika diselesaikan lagi, invoice baru akan auto-generate.')">
      @csrf
      <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl text-xs font-bold bg-amber-500 text-white hover:bg-amber-600 transition-colors" title="Reset Jadwal">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 12"/></svg>
       <span class="hidden sm:inline">Reset</span>
      </button>
     </form>

     <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
      onsubmit="return confirm('Hapus jadwal yang sudah selesai? Invoice terkait juga akan ikut dihapus atau diupdate.')">
      @csrf @method('DELETE')
      <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl text-xs font-bold bg-red-500 text-white hover:bg-red-600 transition-colors ml-1" title="Hapus Jadwal">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
       <span class="hidden sm:inline">Hapus</span>
      </button>
     </form>
     @endif
    </div>
   </div>
  </div>
  @empty
  <div class="text-center py-16 bg-white rounded-2xl ring-1 ring-slate-900/10">
   <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
   <p class="text-slate-500 font-bold">Belum ada jadwal</p>
   <p class="text-sm text-slate-400 mt-1">Buat jadwal pertama untuk siswa Anda</p>
  </div>
  @endforelse
 </div>

 @if(method_exists($schedules, 'hasPages') && $schedules->hasPages())
 <div class="mt-4">{{ $schedules->withQueryString()->links() }}</div>
 @endif

</div>
@endsection
