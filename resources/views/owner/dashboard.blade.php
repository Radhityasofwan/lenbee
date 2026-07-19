{{-- Owner Dashboard — Bento Design System --}}
@extends('layouts.app')

@section('content')
@php
 $stats  = $stats ?? [];
 $recentStudents = $recentStudents ?? collect();
 $upcomingSchedules= $upcomingSchedules ?? collect();
 $revenueTrend = $revenueTrend ?? collect();
 $programStats = $programStats ?? collect();
 function rupiah($v) {
 try { return 'Rp ' . number_format((float)$v, 0, ',', '.'); }
 catch (\Throwable $e) { return 'Rp 0'; }
 }
 $roleRaw = auth()->user()?->role;
 $roleKey = $roleRaw instanceof \BackedEnum ? strtolower((string) $roleRaw->value) : strtolower((string) $roleRaw);
 $dashTitle = $roleKey === 'admin' ? 'Dasbor Admin' : 'Dasbor Pemilik';
@endphp

<div class="space-y-8">
 <div>
 <h1 class="text-2xl font-extrabold text-slate-800">{{ $dashTitle }}</h1>
 <p class="text-sm text-slate-500 font-semibold mt-1">Ringkasan aktivitas, keuangan, dan program.</p>
 </div>

 {{-- STAT CARDS — Bento Grid --}}
 <div class="bento-grid-sm" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
 @php $kpis = [
  ['Total Guru', number_format(data_get($stats,'teacher_count',0)), '👩‍🏫', '#FF6B6B', '#FFE0E0'],
  ['Total Siswa', number_format(data_get($stats,'student_count',0)), '🎒', '#4ECDC4', '#D4F8F4'],
  ['Program Aktif', number_format(data_get($stats,'program_count',0)), '📚', '#A78BFA', '#F2EDF7'],
  ['Invoice Pending', number_format(data_get($stats,'invoice_pending',0)), '💰', '#FFB347', '#FFECD2'],
  ['Pendapatan Bulan', rupiah(data_get($stats,'revenue_month',0)), '📈', '#34D399', '#E8F8F0'],
  ['Total Pendapatan', rupiah(data_get($stats,'revenue_total',0)), '💎', '#60A5FA', '#E8F0FE'],
 ]; @endphp
 @foreach($kpis as $kpi)
 <div class="stat-card">
  <div class="stat-card-icon" style="background:{{ $kpi[4] }};font-size:1.2rem">{{ $kpi[2] }}</div>
  <div>
  <div class="stat-card-label">{{ $kpi[0] }}</div>
  <div class="stat-card-value text-base">{{ $kpi[1] }}</div>
  </div>
 </div>
 @endforeach
 </div>

 {{-- 2-COLUMN BENTO --}}
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
 {{-- Recent Students --}}
 <div class="card-soft p-0 overflow-hidden">
  <div class="p-5 border-b-2 border-slate-50 flex items-center justify-between">
  <h3 class="text-base font-bold text-slate-800">Siswa Terbaru</h3>
  <span class="badge-pill badge-sky">{{ $recentStudents->count() }} siswa</span>
  </div>
  @if($recentStudents->count())
  <div class="divide-y divide-slate-50">
   @foreach($recentStudents as $stu)
   <div class="flex items-center gap-3 px-5 py-3 text-sm hover:bg-slate-50/50 transition-colors">
   <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white shrink-0" style="background:linear-gradient(135deg,#4ECDC4,#A8E6CF)">{{ substr($stu->name ?? 'S',0,1) }}</div>
   <div class="flex-1"><div class="font-semibold text-slate-800">{{ $stu->name }}</div><div class="text-xs text-slate-400">{{ $stu->email }}</div></div>
   <span class="badge-pill badge-mint text-[10px]">{{ $stu->created_at?->format('d M') }}</span>
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 p-5">Belum ada siswa.</p>
  @endif
 </div>

 {{-- Upcoming Schedules --}}
 <div class="card-dashed p-0 overflow-hidden">
  <div class="p-5 border-b-2 border-slate-50/50"><h3 class="text-base font-bold text-slate-800">Jadwal Mendatang</h3></div>
  @if($upcomingSchedules->count())
  <div class="divide-y divide-slate-50">
   @foreach($upcomingSchedules->take(5) as $sched)
   <div class="flex items-center gap-3 px-5 py-3 text-sm hover:bg-slate-50/50 transition-colors">
   <div class="w-10 h-10 rounded-2xl grid place-items-center shrink-0 text-xs font-extrabold" style="background:#FFECD2;color:#c06014">{{ \Carbon\Carbon::parse($sched->start_time)->format('d') }}</div>
   <div class="flex-1"><div class="font-semibold text-slate-800">{{ $sched->title ?? 'Kelas' }}</div><div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($sched->start_time)->format('H:i') }}</div></div>
   <span class="badge-pill badge-peach text-[10px]">{{ $sched->program->name ?? '' }}</span>
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 p-5">Belum ada jadwal.</p>
  @endif
 </div>
 </div>
</div>
@endsection
