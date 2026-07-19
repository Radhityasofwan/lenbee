{{-- Student Schedules — Clean, no booking, reports visible --}}
@extends('layouts.app')

@section('title', 'Jadwal Saya')

@section('content')
@php
 use Illuminate\Support\Carbon;

 $filters = $filters ?? [];
 $from  = $filters['from'] ?? request('from');
 $to    = $filters['to'] ?? request('to');
 $type  = $filters['type'] ?? request('type');
 $q     = trim($filters['q'] ?? request('q', ''));
 $hasFilter = filled($from) || filled($to) || filled($type) || filled($q);

 $total = method_exists($schedules, 'total') ? $schedules->total() : count($schedules);

 // Attendance status map
 $attMap = $attMap ?? [];
 $attendStatus = function($scheduleId) use ($attMap): ?string {
  return $attMap[$scheduleId] ?? null;
 };
@endphp

<div class="space-y-6">

 {{-- HEADER --}}
 <div class="flex flex-wrap items-center justify-between gap-3">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">📅 Jadwal Saya</h1>
   <p class="text-sm text-slate-500 mt-1">{{ number_format($total) }} jadwal</p>
  </div>
  <div class="flex gap-2">
   <a href="{{ route('student.schedules.calendar') }}"
    class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl text-white font-bold shadow-lg hover:shadow-xl transition-all text-sm"
    style="background:linear-gradient(135deg,#6366F1,#8B5CF6)">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
     <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
     <line x1="16" y1="2" x2="16" y2="6"/>
     <line x1="8" y1="2" x2="8" y2="6"/>
     <line x1="3" y1="10" x2="21" y2="10"/>
    </svg>
    Kalender
   </a>
  </div>
 </div>

 {{-- FILTER --}}
 <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4">
  <form method="get" class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Dari</label>
    <input type="date" name="from" value="{{ $from }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Sampai</label>
    <input type="date" name="to" value="{{ $to }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Tipe</label>
    <select name="type" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
     <option value="">Semua</option>
     <option value="online" @selected($type==='online')>💻 Online</option>
     <option value="offline" @selected($type==='offline')>🏫 Offline</option>
    </select>
   </div>
   <div>
    <label class="block text-xs font-semibold text-slate-500 mb-1">Cari</label>
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari jadwal..." class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
   <div class="flex gap-2">
    <button class="px-4 py-2 rounded-xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 transition">Filter</button>
    @if($hasFilter)
    <a href="{{ route('student.schedules.index') }}" class="px-4 py-2 rounded-xl border-2 border-[#f0ece6] text-sm font-semibold hover:bg-slate-50 transition">Reset</a>
    @endif
   </div>
  </form>
 </div>

 {{-- SCHEDULE LIST --}}
 <div class="space-y-3">
  @forelse($schedules as $s)
  @php
   $start = $s->start_time instanceof \DateTimeInterface ? Carbon::instance($s->start_time) : (is_string($s->start_time) ? Carbon::parse($s->start_time) : null);
   $end   = $s->end_time instanceof \DateTimeInterface ? Carbon::instance($s->end_time) : (is_string($s->end_time) ? Carbon::parse($s->end_time) : null);
   $isPast = $start?->isPast() ?? false;
   $teacherName = $s->teacher->name ?? '—';
   $myStatus = $attendStatus($s->id);
   $isCompleted = $s->status === 'completed';
   $isScheduled = $s->status === 'scheduled';
   $hasReport = !empty($s->session_report);
   $typeIcon = ($s->type === 'online')
    ? '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 10l4.55-2.73a1 1 0 011.06.04 1 1 0 01.4.78v7.82a1 1 0 01-1.46.86L15 14"/><path d="M9 14l-4.55 2.73A1 1 0 013.38 16.8V8.98a1 1 0 01.46-.86A1 1 0 014.4 8.1L9 10"/></svg>'
    : '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>';

   $statusBadge = match($myStatus) {
    'present','attended' => '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Hadir</span>',
    'late' => '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Terlambat</span>',
    'absent' => '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Absen</span>',
    default => $isCompleted
     ? '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Selesai</span>'
     : '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-700"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Terjadwal</span>',
   };
  @endphp

  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 sm:p-5 hover:ring-slate-900/20 transition-all
   {{ $isCompleted ? 'border-l-4 border-l-emerald-400' : '' }}">
   <div class="flex flex-col sm:flex-row sm:items-start gap-4">

    {{-- Date --}}
    <div class="shrink-0 sm:w-28 text-center sm:text-left">
     <div class="text-lg font-extrabold text-slate-800">{{ $start?->format('d') ?? '—' }}</div>
     <div class="text-xs font-bold text-slate-400 uppercase">{{ $start?->translatedFormat('M Y') ?? '—' }}</div>
     <div class="text-[11px] text-slate-500 mt-1">{{ $start?->format('H:i') ?? '—' }} – {{ $end?->format('H:i') ?? '—' }}</div>
    </div>

    {{-- Info --}}
    <div class="flex-1 min-w-0">
     <div class="flex items-center gap-2 flex-wrap mb-1">
      <p class="font-bold text-slate-800">{{ $s->title }}</p>
      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold
       {{ $s->type === 'online' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700' }}">
       {!! $typeIcon !!} {{ $s->type === 'online' ? 'Online' : 'Offline' }}
      </span>
      {!! $statusBadge !!}
     </div>
     <p class="text-xs text-slate-500">
      Guru: <strong>{{ $teacherName }}</strong>
      @if($s->location) · 📍 {{ $s->location }} @endif
     </p>

     {{-- Report — tampil jika jadwal sudah completed dan ada report --}}
     @if($isCompleted && $hasReport)
     <div class="mt-3 p-3 rounded-xl bg-emerald-50 border border-emerald-100">
      <div class="flex items-center gap-1.5 mb-1">
       <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
       <span class="text-xs font-extrabold text-emerald-700">Laporan Sesi</span>
      </div>
      <p class="text-sm text-emerald-800 leading-relaxed">{{ $s->session_report }}</p>
     </div>
     @endif

     {{-- Info tambahan untuk jadwal yang sudah selesai tanpa report --}}
     @if($isCompleted && !$hasReport)
     <p class="text-xs text-slate-400 mt-2">Sesi selesai. Guru belum menambahkan laporan.</p>
     @endif
    </div>

   </div>
  </div>
  @empty
  <div class="text-center py-16">
   <div class="text-5xl mb-4">📅</div>
   <p class="text-slate-500 font-bold">Belum ada jadwal</p>
   <p class="text-sm text-slate-400 mt-1">Jadwal dari guru akan muncul di sini</p>
  </div>
  @endforelse
 </div>

 @if(method_exists($schedules, 'hasPages') && $schedules->hasPages())
 <div class="mt-4">{{ $schedules->withQueryString()->links() }}</div>
 @endif

</div>
@endsection
