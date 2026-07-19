@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
@php
 $user  = Auth::user();
 $nowLocal  = now()->timezone(config('app.timezone', 'Asia/Jakarta'));
 $stats  = $stats ?? [];
 $myPrograms = (int) data_get($stats, 'my_programs', 0);
 $openAssignments = (int) data_get($stats, 'open_assignments', 0);
 $upcomingClasses = (int) data_get($stats, 'upcoming_classes', 0);
 $toGrade  = (int) data_get($stats, 'to_grade', 0);
 $nextSchedules = $nextSchedules ?? collect();
 $recentSubmissions = $recentSubmissions ?? collect();
@endphp

<div class="space-y-8">

 {{-- HERO BANNER — gamified welcome --}}
 <div class="card-gamify !p-0 overflow-hidden">
 <div class="relative p-6 sm:p-8" style="background:linear-gradient(135deg,#FFF5F5,#F5FDFC,#FFFEF5)">
  <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
  <div>
   <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Selamat Datang, {{ $user->name ?? 'Guru' }}! 👩‍🏫</h2>
   <p class="text-slate-500 font-semibold mt-1">{{ $nowLocal->format('d M Y, H:i') }} • Siap mengajar hari ini?</p>
  </div>
  <div class="flex flex-wrap gap-2">
   @if (Route::has('teacher.assignments.create'))
   <a href="{{ route('teacher.assignments.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all" style="background:linear-gradient(135deg,#FF6B6B,#FF85A2)">
    <x-icon name="plus" class="w-4 h-4" strokeWidth="2.5"/> Buat Tugas
   </a>
   @endif
   @if (Route::has('teacher.schedules.create'))
   <a href="{{ route('teacher.schedules.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-bold text-slate-700 bg-white border-2 border-slate-100 hover:border-slate-200 hover:shadow-md transition-all">
    <x-icon name="schedule" class="w-4 h-4" color="peach"/> Jadwal Baru
   </a>
   @endif
  </div>
  </div>

  {{-- Mini KPIs inside hero --}}
  <div class="relative z-10 grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6">
  @php $heroKpis = [
   [$myPrograms, 'Program Saya', '#FF6B6B'],
   [$openAssignments, 'Tugas Terbuka', '#4ECDC4'],
   [$upcomingClasses, 'Kelas Mendatang', '#FFB347'],
   [$toGrade, 'Perlu Dinilai', '#A78BFA'],
  ]; @endphp
  @foreach($heroKpis as $hk)
  <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-4 text-center border-2 border-white shadow-[0_2px_12px_rgba(0,0,0,.04)]">
   <div class="text-2xl font-extrabold" style="color:{{ $hk[2] }}">{{ number_format($hk[0]) }}</div>
   <div class="text-xs font-semibold text-slate-500 mt-1">{{ $hk[1] }}</div>
  </div>
  @endforeach
  </div>
 </div>
 </div>

 {{-- MAIN GRID — Bento layout --}}
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
 {{-- Upcoming Classes --}}
 <div class="card-soft">
  <div class="flex items-center justify-between mb-4">
  <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
   <span class="w-8 h-8 rounded-2xl grid place-items-center" style="background:#FFECD2"><x-icon name="schedule" class="w-4 h-4" color="peach"/></span>
   Kelas Mendatang
  </h3>
  <span class="badge-pill badge-peach">{{ $nextSchedules->count() }} kelas</span>
  </div>
  @if($nextSchedules->count())
  <div class="space-y-3">
   @foreach($nextSchedules->take(5) as $sched)
   <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50 hover:bg-slate-100 transition-colors">
   <div class="w-10 h-10 rounded-2xl grid place-items-center shrink-0" style="background:#D4F8F4;color:#0d7377;font-weight:800;font-size:.8rem">
    {{ \Carbon\Carbon::parse($sched->start_time)->format('d') }}
   </div>
   <div class="flex-1 min-w-0">
    <div class="text-sm font-bold text-slate-800 truncate">{{ $sched->title ?? 'Kelas' }}</div>
    <div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($sched->start_time)->format('H:i') }}</div>
   </div>
   <span class="badge-pill badge-sky text-[10px]">{{ $sched->program->name ?? '' }}</span>
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 py-6 text-center">Belum ada jadwal kelas.</p>
  @endif
 </div>

 {{-- Recent Submissions --}}
 <div class="card-dashed">
  <div class="flex items-center justify-between mb-4">
  <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
   <span class="w-8 h-8 rounded-2xl grid place-items-center" style="background:#F2EDF7"><x-icon name="assignment" class="w-4 h-4" color="lavender"/></span>
   Pengumpulan Terbaru
  </h3>
  </div>
  @if($recentSubmissions->count())
  <div class="space-y-3">
   @foreach($recentSubmissions->take(5) as $sub)
   <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50 hover:bg-slate-100 transition-colors">
   <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white shrink-0" style="background:linear-gradient(135deg,#A78BFA,#C3AED6)">
    {{ substr($sub->student->name ?? 'S',0,1) }}
   </div>
   <div class="flex-1 min-w-0">
    <div class="text-sm font-bold text-slate-800 truncate">{{ $sub->student->name ?? 'Siswa' }}</div>
    <div class="text-xs text-slate-400">{{ $sub->assignment->title ?? 'Tugas' }}</div>
   </div>
   @if(isset($sub->score) && $sub->score !== null)
    <span class="badge-pill badge-mint">✓ Dinilai</span>
   @else
    <span class="badge-pill badge-coral">Menunggu</span>
   @endif
   </div>
   @endforeach
  </div>
  @else
  <p class="text-sm text-slate-400 py-6 text-center">Belum ada pengumpulan.</p>
  @endif
 </div>
 </div>

 {{-- Quick Actions — bento row --}}
 <div class="bento-grid-sm">
 <a href="{{ route('teacher.programs.index') }}" class="stat-card hover:border-coral-200" style="text-decoration:none">
  <div class="stat-card-icon" style="background:#FFE0E0;color:#FF6B6B"><x-icon name="program" class="w-5 h-5"/></div>
  <div><div class="stat-card-value text-base">Program</div><div class="stat-card-label">Kelola kurikulum & materi</div></div>
 </a>
 <a href="{{ route('teacher.materials.index') }}" class="stat-card hover:border-sky-200" style="text-decoration:none">
  <div class="stat-card-icon" style="background:#D4F8F4;color:#4ECDC4"><x-icon name="material" class="w-5 h-5"/></div>
  <div><div class="stat-card-value text-base">Materi</div><div class="stat-card-label">Upload PDF, video, modul</div></div>
 </a>
 <a href="{{ route('teacher.students.index') }}" class="stat-card hover:border-amber-200" style="text-decoration:none">
  <div class="stat-card-icon" style="background:#FFF9D4;color:#FFB347"><x-icon name="student" class="w-5 h-5"/></div>
  <div><div class="stat-card-value text-base">Siswa</div><div class="stat-card-label">Lihat daftar & progres</div></div>
 </a>
 </div>
</div>
@endsection
