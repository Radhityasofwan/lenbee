{{-- Parent Dashboard — Friendly Design System --}}
@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')

@section('content')
@php
 $parent  = $parent ?? auth()->user();
 $children  = $children ?? collect();
 $upcomingSchedules = $upcomingSchedules ?? collect();
 $recentScores = $recentScores ?? collect();
 $recentInvoices = $recentInvoices ?? collect();
@endphp

<div class="space-y-8">

 {{-- HERO — warm welcome --}}
 <div class="card-gamify !p-0 overflow-hidden" style="border-color:#FFECD2">
 <div class="relative p-6 sm:p-8" style="background:linear-gradient(135deg,#FFFEF5,#FFF5F5,#F5FDFC)">
  <div class="relative z-10">
  <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Halo, {{ $parent->name ?? 'Orang Tua' }}! ☕</h2>
  <p class="text-slate-500 font-semibold mt-1">Pantau perkembangan belajar anak Anda di Lenbee.</p>
  </div>

  {{-- Mini KPIs --}}
  <div class="relative z-10 grid grid-cols-3 gap-3 mt-5">
  @php $heroKpis = [
   [$children->count(), 'Anak', '👶', '#FFB347', '#FFECD2'],
   [$upcomingSchedules->count(), 'Jadwal', '📅', '#4ECDC4', '#D4F8F4'],
   [isset($certificates) ? $certificates->count() : 0, 'Sertifikat', '🎓', '#A78BFA', '#F2EDF7'],
  ]; @endphp
  @foreach($heroKpis as $hk)
  <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-3 text-center border-2 border-white shadow-[0_2px_12px_rgba(0,0,0,.04)]">
   <div class="text-lg font-extrabold" style="color:{{ $hk[3] }}">{{ number_format($hk[0]) }}</div>
   <div class="text-[11px] font-semibold text-slate-400">{{ $hk[2] }} {{ $hk[1] }}</div>
  </div>
  @endforeach
  </div>
 </div>
 </div>

 {{-- BENTO — 2 column --}}
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

 {{-- Children Cards --}}
 <div class="card-soft p-0 overflow-hidden">
  <div class="p-5 border-b-2 border-slate-50"><h3 class="text-base font-bold text-slate-800">Anak Saya</h3></div>
  @if($children->count())
  <div class="divide-y divide-slate-50">
   @foreach($children as $child)
   <div class="flex items-center gap-3 px-5 py-3.5 text-sm hover:bg-slate-50/50 transition-colors">
   <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-sm font-extrabold text-white shrink-0" style="background:linear-gradient(135deg,#FFB347,#FF6B6B)">{{ substr($child->name ?? 'A',0,1) }}</div>
   <div class="flex-1">
    <div class="font-bold text-slate-800">{{ $child->name }}</div>
    <div class="text-xs text-slate-400">{{ $child->email }}</div>
   </div>
   <a href="{{ route('parent.children.show', $child) }}" class="badge-pill badge-peach cursor-pointer" style="text-decoration:none">Detail</a>
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 p-5">Belum ada data anak terdaftar.</p>
  @endif
 </div>

 {{-- Upcoming Schedules — dashed card --}}
 <div class="card-dashed p-0 overflow-hidden">
  <div class="p-5 border-b-2 border-slate-50/50"><h3 class="text-base font-bold text-slate-800">Jadwal Mendatang</h3></div>
  @if($upcomingSchedules->count())
  <div class="divide-y divide-slate-50">
   @foreach($upcomingSchedules->take(5) as $sched)
   <div class="flex items-center gap-3 px-5 py-3 text-sm hover:bg-slate-50/50 transition-colors">
   <div class="w-10 h-10 rounded-2xl grid place-items-center shrink-0 text-xs font-extrabold" style="background:#D4F8F4;color:#0d7377">{{ \Carbon\Carbon::parse($sched->start_time)->format('d') }}</div>
   <div class="flex-1"><div class="font-semibold text-slate-800">{{ $sched->title ?? 'Kelas' }}</div><div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($sched->start_time)->format('H:i') }} • {{ $sched->student->name ?? '' }}</div></div>
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 p-5">Belum ada jadwal.</p>
  @endif
 </div>

 {{-- Recent Scores — paper card --}}
 <div class="card-paper">
  <h3 class="text-base font-bold text-slate-800 mb-4">Nilai Terbaru</h3>
  @if($recentScores->count())
  <div class="space-y-2">
   @foreach($recentScores->take(5) as $score)
   <div class="flex items-center gap-3 p-2.5 rounded-2xl hover:bg-white/80 transition-colors">
   <div class="w-9 h-9 rounded-2xl grid place-items-center shrink-0 text-xs font-extrabold text-white" style="background:linear-gradient(135deg,#A78BFA,#C3AED6)">{{ $score->score ?? '-' }}</div>
   <div class="flex-1 min-w-0"><div class="text-sm font-bold text-slate-800 truncate">{{ $score->assignment->title ?? 'Tugas' }}</div><div class="text-xs text-slate-400">{{ $score->student->name ?? '' }} • {{ $score->created_at?->format('d M') }}</div></div>
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 py-4 text-center">Belum ada nilai.</p>
  @endif
 </div>

 {{-- Invoices — stitched card --}}
 <div class="card-stitched">
  <div class="flex items-center justify-between mb-4">
  <h3 class="text-base font-bold text-slate-800">Invoice</h3>
  <a href="{{ route('parent.invoices.index') }}" class="badge-pill badge-coral" style="text-decoration:none">Lihat Semua</a>
  </div>
  @if($recentInvoices->count())
  <div class="space-y-2">
   @foreach($recentInvoices->take(5) as $inv)
   <div class="flex items-center gap-3 p-2.5 rounded-2xl hover:bg-slate-50/50 transition-colors">
   <span class="text-lg shrink-0">🧾</span>
   <div class="flex-1 min-w-0"><div class="text-sm font-bold text-slate-800">{{ $inv->description ?? 'Invoice #'.$inv->id }}</div><div class="text-xs text-slate-400">{{ $inv->created_at?->format('d M Y') }}</div></div>
   <span class="text-sm font-bold {{ ($inv->status ?? '') === 'paid' ? 'text-emerald-600' : 'text-coral-600' }}">{{ ($inv->status ?? '') === 'paid' ? 'Lunas' : 'Pending' }}</span>
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 py-4 text-center">Tidak ada invoice.</p>
  @endif
 </div>
 </div>
</div>
@endsection
