{{-- Teacher Schedules --}}
@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('content')
@php
 $totalAll = method_exists($schedules, 'total') ? (int)$schedules->total() : count($schedules);
 $currentSort = request('sort', 'asc');
 $activeStudentId = request('student_id');
 // Helper: build chip URL (toggle student filter, reset to page 1)
 $chipUrl = function(int $sid) use ($activeStudentId): string {
  $params = request()->except(['student_id', 'page']);
  if ((string)$activeStudentId !== (string)$sid) {
   $params['student_id'] = $sid;
  }
  return url()->current() . '?' . http_build_query($params);
 };

 // Per-student color palette — vivid, clearly distinguishable per student
 $palette = [
  '#3B82F6' => ['border'=>'#3B82F6','bg'=>'#EFF6FF','badgeBg'=>'#DBEAFE','badgeText'=>'#1E3A8A','dot'=>'#3B82F6'],
  '#EF4444' => ['border'=>'#EF4444','bg'=>'#FEF2F2','badgeBg'=>'#FEE2E2','badgeText'=>'#7F1D1D','dot'=>'#EF4444'],
  '#22C55E' => ['border'=>'#22C55E','bg'=>'#F0FDF4','badgeBg'=>'#DCFCE7','badgeText'=>'#14532D','dot'=>'#22C55E'],
  '#F59E0B' => ['border'=>'#F59E0B','bg'=>'#FFFBEB','badgeBg'=>'#FEF3C7','badgeText'=>'#78350F','dot'=>'#F59E0B'],
  '#8B5CF6' => ['border'=>'#8B5CF6','bg'=>'#F5F3FF','badgeBg'=>'#EDE9FE','badgeText'=>'#4C1D95','dot'=>'#8B5CF6'],
  '#F43F5E' => ['border'=>'#F43F5E','bg'=>'#FFF1F2','badgeBg'=>'#FFE4E6','badgeText'=>'#881337','dot'=>'#F43F5E'],
  '#06B6D4' => ['border'=>'#06B6D4','bg'=>'#ECFEFF','badgeBg'=>'#CFFAFE','badgeText'=>'#164E63','dot'=>'#06B6D4'],
  '#F97316' => ['border'=>'#F97316','bg'=>'#FFF7ED','badgeBg'=>'#FFEDD5','badgeText'=>'#7C2D12','dot'=>'#F97316'],
 ];
 $paletteList = array_values($palette);
 $studentColors = $studentColors ?? [];
 // Collect unique student IDs on this page, sorted so fallback color is stable
 $uniqueStudentIds = $schedules->getCollection()->pluck('student_id')->filter()->unique()->sort()->values();
 $studentColorMap = [];
 foreach ($uniqueStudentIds as $i => $sid) {
  $hex = $studentColors[$sid] ?? null;
  $studentColorMap[$sid] = ($hex && isset($palette[$hex])) ? $palette[$hex] : $paletteList[$i % count($paletteList)];
 }
 // Legend: student name → color
 $studentNames = $schedules->getCollection()->mapWithKeys(fn($s) => [$s->student_id => $s->student->name ?? '—'])
  ->filter(fn($n, $id) => $id);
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
   <a href="{{ route('teacher.settings.student-colors.index') }}" class="btn btn-neutral btn-icon" title="Atur Warna Siswa">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
   </a>
   <a href="{{ route('teacher.schedules.calendar') }}" class="btn btn-secondary">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Kalender
   </a>
   <a href="{{ route('teacher.schedules.create') }}" class="btn btn-primary">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Jadwal Baru
   </a>
  </div>
 </div>

 {{-- FILTERS --}}
 <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4">
  <form method="get" class="grid grid-cols-2 sm:grid-cols-6 gap-3 items-end">
   <input type="hidden" name="sort" value="{{ $currentSort }}">
   @if($activeStudentId)<input type="hidden" name="student_id" value="{{ $activeStudentId }}">@endif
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
   <div class="flex gap-2 col-span-2">
    <button class="btn btn-primary btn-sm">Filter</button>
    <a href="{{ route('teacher.schedules.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    {{-- Sort toggle --}}
    <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}"
     class="btn btn-neutral btn-sm whitespace-nowrap"
     title="{{ $currentSort === 'asc' ? 'Terlama ke Terbaru' : 'Terbaru ke Terlama' }}">
     @if($currentSort === 'asc')
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
      Terlama → Terbaru
     @else
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
      Terbaru → Terlama
     @endif
    </a>
   </div>
  </form>
 </div>

 {{-- STUDENT FILTER CHIPS --}}
 @if($studentColorMap)
 <div class="flex flex-wrap gap-2 items-center">
  <span class="text-xs font-semibold text-slate-400 mr-1">Filter siswa:</span>
  @foreach($studentColorMap as $sid => $c)
  @php $isActive = (string)$activeStudentId === (string)$sid; @endphp
  <a href="{{ $chipUrl($sid) }}"
   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition-all hover:opacity-90 select-none"
   style="
    background-color:{{ $c['badgeBg'] }};
    color:{{ $c['badgeText'] }};
    {{ $isActive ? 'outline:2.5px solid '.$c['border'].';outline-offset:1px;box-shadow:0 0 0 4px '.$c['badgeBg'].'80' : '' }}
   ">
   <span class="w-2.5 h-2.5 rounded-full inline-block shrink-0" style="background-color:{{ $c['dot'] }}"></span>
   {{ $studentNames[$sid] ?? '—' }}
   @if($isActive)
   <svg class="w-3.5 h-3.5 ml-0.5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
   @endif
  </a>
  @endforeach
  @if($activeStudentId)
  <a href="{{ url()->current() . '?' . http_build_query(request()->except(['student_id','page'])) }}"
   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-500 bg-slate-100 hover:bg-slate-200 transition-colors">
   Lihat Semua
  </a>
  @endif
 </div>
 @endif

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
   $sc = $studentColorMap[$s->student_id] ?? $palette[0];
  @endphp

  <div class="rounded-2xl p-4 sm:p-5 hover:shadow-md transition-all"
   style="background-color:{{ $sc['bg'] }};border-left:6px solid {{ $sc['border'] }};box-shadow:0 1px 4px rgba(0,0,0,.07)">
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
       {{ $s->type === 'online' ? 'bg-[#EDE6DC] text-[#6B5B4A]' : 'bg-[#F5EEE5] text-[#B8A080]' }}">
       @if($s->type === 'online')
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 10l4.55-2.73a1 1 0 011.06.04 1 1 0 01.4.78v7.82a1 1 0 01-1.46.86L15 14"/></svg>
       @else
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
       @endif
       {{ $s->type === 'online' ? 'Online' : 'Offline' }}
      </span>
      {{-- Status --}}
      @if($isDone)
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EDE6DC] text-[#6B8A6B]">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Selesai
       </span>
      @elseif($isToday)
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EDE6DC] text-[#6B5B4A]">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        Hari Ini
       </span>
      @else
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isPast ? 'bg-[#F5EEE5] text-[#B8A080]' : 'bg-[#EDE6DC] text-[#8B7355]' }}">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        {{ $isPast ? 'Menunggu' : 'Terjadwal' }}
       </span>
      @endif
      {{-- Paid indicator --}}
      @if($hasInvoice)
       <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isPaid ? 'bg-[#EDE6DC] text-[#6B8A6B]' : 'bg-[#F5EEE5] text-[#C49A72]' }}">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
         @if($isPaid)<polyline points="20 6 9 17 4 12"/>@else<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>@endif
        </svg>
        {{ $isPaid ? 'Lunas' : 'Belum Bayar' }}
       </span>
      @endif
     </div>
     <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5 flex-wrap">
      <span class="inline-flex items-center gap-1 font-bold px-2 py-0.5 rounded-lg text-xs"
       style="background-color:{{ $sc['badgeBg'] }};color:{{ $sc['badgeText'] }}">
       <span class="w-2 h-2 rounded-full inline-block" style="background-color:{{ $sc['dot'] }}"></span>
       {{ $studentName }}
      </span>
      @if($s->hourly_rate > 0) · <span class="text-[#6B8A6B] font-bold">Rp {{ number_format($s->hourly_rate,0,',','.') }}/jam</span> @endif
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

     {{-- Tombol Salin --}}
     <div x-data="{ open: false, newDate: '{{ now()->addDay()->format('Y-m-d') }}' }" class="relative">
      <button @click="open = true" type="button"
       class="px-3 py-2 rounded-xl text-xs font-bold bg-white text-[#6B5B4A] border-2 border-[#D4C4B0] hover:bg-[#EDE6DC] transition-colors"
       title="Salin jadwal ke tanggal lain">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
      </button>

      {{-- Modal --}}
      <div x-show="open" x-cloak @keydown.escape.window="open = false"
       class="fixed inset-0 z-50 flex items-center justify-center p-4"
       style="background:rgba(0,0,0,0.4)">
       <div @click.outside="open = false"
        class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-6 space-y-4">
        <div class="flex items-center justify-between">
         <h3 class="text-base font-extrabold text-slate-800">Salin Jadwal</h3>
         <button @click="open = false" class="text-slate-400 hover:text-slate-600">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
         </button>
        </div>

        <div class="rounded-2xl p-3 text-xs space-y-1 font-medium"
          style="background-color:{{ $sc['badgeBg'] }};color:{{ $sc['badgeText'] }}">
         <p><span class="font-semibold">Siswa:</span> {{ $s->student->name ?? '—' }}</p>
         <p><span class="font-semibold">Jam:</span> {{ $s->start_time?->format('H:i') ?? '—' }} – {{ $s->end_time?->format('H:i') ?? '—' }}</p>
         @if($s->hourly_rate > 0)
         <p><span class="font-semibold">Tarif:</span> Rp {{ number_format($s->hourly_rate, 0, ',', '.') }}/jam</p>
         @endif
        </div>

        <form method="POST" action="{{ route('teacher.schedules.copy', $s) }}">
         @csrf
         <div class="space-y-3">
          <div>
           <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Baru</label>
           <input type="date" name="new_date" x-model="newDate"
            min="{{ now()->format('Y-m-d') }}"
            class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#C4A882]" required>
          </div>
          <button type="submit" class="btn btn-info btn-full">
           Salin Jadwal
          </button>
         </div>
        </form>
       </div>
      </div>
     </div>

     @if(!$isDone)
      <a href="{{ route('teacher.schedules.show', $s) }}" class="btn btn-success btn-xs">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
       <span class="hidden sm:inline">Selesai</span>
      </a>
     @endif

     @if($isDone && $hasInvoice)
      <a href="{{ route('teacher.invoices.show', $invoice->id) }}" class="btn btn-neutral btn-icon-sm" title="Lihat Invoice">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </a>
     @endif

     {{-- Delete / Reset --}}
     @if(!$isDone)
     <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
      onsubmit="return confirm('Hapus jadwal ini? Invoice terkait juga akan ikut dihapus atau diupdate.')">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger btn-xs" title="Hapus Jadwal">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
       <span class="hidden sm:inline">Hapus</span>
      </button>
     </form>
     @else
     <form method="POST" action="{{ route('teacher.schedules.reset', $s) }}" class="inline"
      onsubmit="return confirm('Reset jadwal ini? Invoice terkait akan ikut dihapus/diupdate.')">
      @csrf
      <button type="submit" class="btn btn-warning btn-xs" title="Reset Jadwal">
       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 12"/></svg>
       <span class="hidden sm:inline">Reset</span>
      </button>
     </form>

     <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
      onsubmit="return confirm('Hapus jadwal yang sudah selesai? Invoice terkait juga akan ikut dihapus atau diupdate.')">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger btn-xs" title="Hapus Jadwal">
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
