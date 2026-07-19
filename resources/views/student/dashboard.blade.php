{{-- Student Dashboard — Clean, Focused, Motivating --}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php
 $user  = auth()->user();
 $totalPrograms = $totalPrograms ?? 0;
 $pendingAssignments = $pendingAssignments ?? collect();
 $upcomingSchedules = $upcomingSchedules ?? collect();
 $progressPercent = max(0, min(100, (int)($progressPercent ?? 0)));
 $recentMaterials = $recentMaterials ?? collect();
 $recentScores = $recentScores ?? collect();
 $missionLevelUp = $missionLevelUp ?? null;
 $studentLevel = $studentLevel ?? 'basic';
 $byLevel = $byLevel ?? ['basic'=>0,'intermediate'=>0,'advance'=>0];
 $unlockedCount = $unlockedCount ?? 0;
 $lockedCount = $lockedCount ?? 0;
 $studentLevelIndex = $studentLevelIndex ?? 0;
 $missionProgress = $missionProgress ?? [];
 $activeMissions = $activeMissions ?? collect();

 $levelNames = ['basic' => '⭐ Pemula', 'intermediate' => '🌟 Menengah', 'advance' => '💎 Mahir'];
 $levelColors = ['basic' => ['bg'=>'#FFF5F5','dot'=>'#FF6B6B','bar'=>'#FF6B6B','grad'=>'linear-gradient(135deg,#FF6B6B,#FF85A2)'],
                 'intermediate' => ['bg'=>'#F5FDFC','dot'=>'#4ECDC4','bar'=>'#4ECDC4','grad'=>'linear-gradient(135deg,#4ECDC4,#A8E6CF)'],
                 'advance' => ['bg'=>'#F5F0FF','dot'=>'#A78BFA','bar'=>'#A78BFA','grad'=>'linear-gradient(135deg,#A78BFA,#C3AED6)']];
 $lc = $levelColors[$studentLevel] ?? $levelColors['basic'];
 $nextLevel = $studentLevelIndex < 2 ? ['basic','intermediate','advance'][$studentLevelIndex+1] : null;
@endphp

<div class="space-y-6">

 {{-- AI Feedback --}}
 @php $aiFeedbacks = $aiFeedbacks ?? collect(); @endphp
 @if($aiFeedbacks->isNotEmpty())
 <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl border-2 border-amber-200 p-4">
  <div class="flex items-center gap-2 mb-3"><span class="text-lg">📢</span><h3 class="text-sm font-bold text-amber-800">Feedback dari Guru</h3></div>
  <div class="space-y-2">
   @foreach($aiFeedbacks as $fb)
   <div class="flex items-start justify-between gap-3 p-3 bg-white rounded-xl border border-amber-100">
    <p class="text-sm text-slate-700 flex-1">💬 {{ $fb->message }}</p>
    <button onclick="dismissFeedback({{ $fb->id }})" class="shrink-0 w-6 h-6 rounded-lg grid place-items-center text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-colors">✕</button>
   </div>
   @endforeach
  </div>
 </div>
 <script>
 async function dismissFeedback(id){
  try{await fetch('/student/ai-feedback/'+id+'/dismiss',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}});}catch(e){}
  event.target.closest('.flex').remove();
 }
 </script>
 @endif

 {{-- ═══ LEVEL CARD ═══ --}}
 <div class="relative overflow-hidden rounded-2xl shadow-md" style="background:{{ $lc['grad'] }}">
  <div class="absolute inset-0 opacity-10"><div class="absolute -top-8 -right-8 w-36 h-36 rounded-full bg-white"></div><div class="absolute -bottom-6 -left-6 w-28 h-28 rounded-full bg-white"></div></div>
  <div class="relative z-10 p-5 sm:p-6 text-white">
   <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
     <p class="text-white/60 font-bold text-xs uppercase tracking-widest">Level Kamu</p>
     <h1 class="text-2xl sm:text-3xl font-extrabold mt-1">{{ $levelNames[$studentLevel] }}</h1>
    </div>
    {{-- XP Ring --}}
    <div class="relative w-20 h-20 shrink-0">
     <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">
      <circle cx="50" cy="50" r="42" fill="none" stroke="rgba(255,255,255,.2)" stroke-width="8"/>
      <circle cx="50" cy="50" r="42" fill="none" stroke="white" stroke-width="8"
       stroke-dasharray="{{ 2 * 3.14159 * 42 }}" stroke-dashoffset="{{ 2 * 3.14159 * 42 * (1 - $progressPercent/100) }}"
       stroke-linecap="round" class="transition-all duration-1000"/>
     </svg>
     <div class="absolute inset-0 flex flex-col items-center justify-center">
      <span class="text-lg font-extrabold leading-none">{{ $progressPercent }}<span class="text-[10px]">%</span></span>
      <span class="text-[9px] text-white/70 font-semibold">progres</span>
     </div>
    </div>
   </div>

   {{-- Level bar --}}
   <div class="mt-4">
    <div class="flex justify-between text-xs font-bold text-white/70 mb-1">
     <span>{{ $levelNames[$studentLevel] }}</span>
     @if($nextLevel)<span>{{ $levelNames[$nextLevel] }} →</span>@endif
    </div>
    <div class="h-2.5 rounded-full bg-white/20 overflow-hidden">
     <div class="h-full rounded-full bg-white transition-all duration-700" style="width:{{ $progressPercent }}%"></div>
    </div>
   </div>

   {{-- Stats --}}
   <div class="grid grid-cols-4 gap-2 mt-4">
    @foreach([['🎯',$unlockedCount,'Terbuka'],['🔒',$lockedCount,'Terkunci'],['📝',$pendingAssignments->count(),'Tugas'],['📅',$upcomingSchedules->count(),'Jadwal']] as $s)
    <div class="rounded-xl p-2.5 text-center" style="background:rgba(255,255,255,.15)"><div class="text-lg font-extrabold text-white">{{ number_format($s[1]) }}</div><div class="text-[10px] font-bold text-white/70">{{ $s[0] }} {{ $s[2] }}</div></div>
    @endforeach
   </div>
  </div>
 </div>

 {{-- ═══ LEVEL BREAKDOWN ═══ --}}
 <div class="grid grid-cols-3 gap-3">
  @foreach(['basic','intermediate','advance'] as $idx => $lvl)
  @php $lvlColor = $levelColors[$lvl]; $unlocked = $idx <= $studentLevelIndex; $cnt = $byLevel[$lvl] ?? 0; @endphp
  <div class="rounded-xl p-4 text-center border-2 transition-all {{ $unlocked ? 'shadow-sm' : 'opacity-50' }}"
   style="border-color:{{ $unlocked ? $lvlColor['dot'].'40' : '#e5e7eb' }};background:{{ $unlocked ? $lvlColor['bg'] : '#f9fafb' }}">
   <div class="text-xl mb-0.5">{{ $unlocked ? ['⭐','🌟','💎'][$idx] : '🔒' }}</div>
   <div class="font-extrabold text-lg" style="color:{{ $unlocked ? $lvlColor['dot'] : '#9ca3af' }}">{{ $cnt }}</div>
   <div class="text-[11px] font-bold text-slate-400">{{ ['Pemula','Menengah','Mahir'][$idx] }}</div>
  </div>
  @endforeach
 </div>

 {{-- ═══ ACTIVE MISSIONS — grouped by classroom ═══ --}}
 @php $missionsByClassroom = $missionsByClassroom ?? []; @endphp
 @if(!empty($missionsByClassroom))
 <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
  <h3 class="font-extrabold text-slate-800 flex items-center gap-2 mb-4">
   <span class="w-9 h-9 rounded-xl grid place-items-center text-white text-sm" style="background:linear-gradient(135deg,#A78BFA,#C3AED6)">🎯</span>
   Misi Aktif
   <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-violet-100 text-violet-700">{{ $activeMissions->count() }}</span>
  </h3>
  @foreach($missionsByClassroom as $groupName => $classMissions)
  <div class="mb-4 last:mb-0">
   <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 px-1">{{ $groupName === 'global' ? '🌐 Berlaku Umum' : '🏫 '.$groupName }}</h4>
   <div class="space-y-2">
    @foreach($classMissions as $m)
    @php $mp = $missionProgress[$m->id] ?? null; $pct = $mp ? min(100,max(0,(int)($mp['progress_percent']??0))) : 0; @endphp
    <a href="{{ route('student.missions.show', $m) }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-violet-50 transition-colors group">
     <div class="w-9 h-9 rounded-xl grid place-items-center shrink-0 text-sm" style="background:{{ $lc['bg'] }}">{{ $mp['icon'] ?? '🎯' }}</div>
     <div class="flex-1 min-w-0">
      <div class="flex items-center justify-between gap-2 mb-1">
       <span class="text-sm font-bold text-slate-800 truncate group-hover:text-violet-700 transition-colors">{{ $m->name }}</span>
       <span class="text-xs font-bold {{ $pct >= 100 ? 'text-emerald-600' : 'text-violet-600' }}">{{ $pct }}%</span>
      </div>
      <div class="h-1.5 rounded-full bg-slate-200 overflow-hidden">
       <div class="h-full rounded-full transition-all duration-500" style="width:{{ $pct }}%;background:{{ $pct >= 100 ? '#34D399' : '#A78BFA' }}"></div>
      </div>
     </div>
    </a>
    @endforeach
   </div>
  </div>
  @endforeach
 </div>
 @endif

 {{-- ═══ MISSION LEVEL UP ═══ --}}
 @if($missionLevelUp)
 <div class="rounded-2xl border-2 p-5 flex items-center gap-4 animate-pulse" style="border-color:#FFB347;background:linear-gradient(135deg,#FFF9D4,#FFECD2)">
  <span class="text-3xl">🏆</span><div><h3 class="font-extrabold text-slate-800">Misi Terselesaikan!</h3><p class="text-sm text-slate-600 font-semibold">{{ $missionLevelUp }}</p></div>
 </div>
 @endif

 {{-- ═══ BENTO: Tugas + Jadwal + Materi + Nilai ═══ --}}
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

  {{-- Tugas Aktif --}}
  <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
   <div class="flex items-center justify-between mb-4">
    <h3 class="font-extrabold text-slate-800 flex items-center gap-2">
     <span class="w-9 h-9 rounded-xl grid place-items-center text-white text-sm" style="background:linear-gradient(135deg,#FF6B6B,#FF85A2)">📝</span> Tugas Aktif
    </h3>
    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-red-50 text-red-500">{{ $pendingAssignments->count() }}</span>
   </div>
   @if($pendingAssignments->count())
   <div class="space-y-2">
    @foreach($pendingAssignments->take(5) as $asgn)
    <a href="{{ route('student.assignments.show', $asgn) }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-red-50 transition-colors group">
     <div class="w-10 h-10 rounded-xl grid place-items-center shrink-0 text-xs font-extrabold text-white" style="background:linear-gradient(135deg,#FF6B6B,#FF85A2)">{{ \Carbon\Carbon::parse($asgn->due_date ?? now())->format('d') }}</div>
     <div class="flex-1 min-w-0"><div class="text-sm font-bold text-slate-800 truncate group-hover:text-red-600">{{ $asgn->title }}</div><div class="text-xs text-slate-400">{{ $asgn->program->title ?? '' }}</div></div>
     <span class="text-xs font-bold text-red-400 opacity-0 group-hover:opacity-100">→</span>
    </a>
    @endforeach
   </div>
   @else
   <p class="text-sm text-slate-400 py-6 text-center">🎉 Tidak ada tugas — santai dulu!</p>
   @endif
  </div>

  {{-- Jadwal --}}
  <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
   <h3 class="font-extrabold text-slate-800 flex items-center gap-2 mb-4">
    <span class="w-9 h-9 rounded-xl grid place-items-center text-white text-sm" style="background:linear-gradient(135deg,#4ECDC4,#A8E6CF)">📅</span> Jadwal Mendatang
   </h3>
   @if($upcomingSchedules->count())
   <div class="space-y-2">
    @foreach($upcomingSchedules->take(5) as $sched)
    @php $st = \Carbon\Carbon::parse($sched->start_time); @endphp
    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-sky-50 transition-colors">
     <div class="w-10 h-10 rounded-xl grid place-items-center shrink-0 text-xs font-extrabold text-white" style="background:linear-gradient(135deg,#4ECDC4,#A8E6CF)">{{ $st->format('H:i') }}</div>
     <div class="flex-1 min-w-0"><div class="text-sm font-bold text-slate-800 truncate">{{ $sched->title }}</div><div class="text-xs text-slate-400">{{ $st->translatedFormat('l, d M') }}</div></div>
    </div>
    @endforeach
   </div>
   @else
   <p class="text-sm text-slate-400 py-6 text-center">Belum ada jadwal.</p>
   @endif
  </div>

  {{-- Materi --}}
  <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
   <h3 class="font-extrabold text-slate-800 flex items-center gap-2 mb-4">
    <span class="w-9 h-9 rounded-xl grid place-items-center text-white text-sm" style="background:linear-gradient(135deg,#A8E6CF,#34D399)">📖</span> Materi Terbaru
   </h3>
   @if($recentMaterials->count())
   <div class="space-y-1">
    @foreach($recentMaterials->take(5) as $mat)
    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-emerald-50 transition-colors">
     <span class="text-sm">📄</span>
     <div class="flex-1 min-w-0"><div class="text-sm font-bold text-slate-800 truncate">{{ $mat->title }}</div><div class="text-xs text-slate-400">{{ $mat->program->title ?? '' }}</div></div>
    </div>
    @endforeach
   </div>
   @else
   <p class="text-sm text-slate-400 py-6 text-center">Belum ada materi.</p>
   @endif
  </div>

  {{-- Nilai --}}
  <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
   <h3 class="font-extrabold text-slate-800 flex items-center gap-2 mb-4">
    <span class="w-9 h-9 rounded-xl grid place-items-center text-white text-sm" style="background:linear-gradient(135deg,#A78BFA,#C3AED6)">🏅</span> Nilai Terbaru
   </h3>
   @if($recentScores->count())
   <div class="space-y-2">
    @foreach($recentScores->take(5) as $score)
    @php $sc = (int)($score->score ?? 0); $scColor = $sc >= 80 ? '#34D399' : ($sc >= 60 ? '#FBBF24' : '#FF6B6B'); @endphp
    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-violet-50 transition-colors">
     <div class="w-10 h-10 rounded-xl grid place-items-center shrink-0 text-xs font-extrabold text-white" style="background:{{ $scColor }}">{{ $sc }}</div>
     <div class="flex-1 min-w-0"><div class="text-sm font-bold text-slate-800 truncate">{{ $score->assignment->title ?? 'Tugas' }}</div><div class="text-xs text-slate-400">{{ $score->created_at?->format('d M Y') ?? '' }}</div></div>
    </div>
    @endforeach
   </div>
   @else
   <p class="text-sm text-slate-400 py-6 text-center">Belum ada nilai — kerjakan tugas dulu! 💪</p>
   @endif
  </div>
 </div>

 {{-- ═══ QUICK MENU ═══ --}}
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
  @foreach([
   ['student.classrooms.index',  '🏫', 'Kelas',      'linear-gradient(135deg,#4ECDC4,#A8E6CF)'],
   ['student.programs.index',    '📚', 'Program',    'linear-gradient(135deg,#60A5FA,#818CF8)'],
   ['student.assignments.index', '📝', 'Tugas',      'linear-gradient(135deg,#FF6B6B,#FF85A2)'],
   ['student.missions.index',    '🎯', 'Misi',       'linear-gradient(135deg,#A78BFA,#C3AED6)'],
  ] as $q)
  <a href="{{ route($q[0]) }}" class="rounded-2xl p-4 text-white font-bold text-sm text-center shadow-md hover:shadow-lg hover:scale-[1.03] transition-all flex flex-col items-center gap-2" style="background:{{ $q[3] }}">
   <span class="text-2xl">{{ $q[1] }}</span><span>{{ $q[2] }}</span>
  </a>
  @endforeach
 </div>

</div>
@endsection
