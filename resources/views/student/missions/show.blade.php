@extends('layouts.app')
@section('title', $mission->name)

@section('hero')
@php
 $status = $progress->status;
 $pct = (int)($criteriaProgress['percent'] ?? 0);
 $completed = $status === \App\Models\UserMissionProgress::STATUS_COMPLETED;
 $scopeLabel = match($mission->scope_type) {
  \App\Models\Mission::SCOPE_CLASSROOM => 'Kelas ' . ($mission->classroom->name ?? ''),
  \App\Models\Mission::SCOPE_PROGRAM   => 'Program ' . ($mission->program->name ?? ''),
  default => 'Berlaku Umum',
 };
@endphp

<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 title="{{ $mission->name }}" subtitle="{{ $scopeLabel }}" class="rounded-3xl">

 @section('actions')
 <div class="flex items-center gap-2">
  @php
   $backUrl = route('student.classrooms.index');
   if ($mission->scope_type === \App\Models\Mission::SCOPE_CLASSROOM && $mission->scope_id) {
    $backUrl = route('student.classrooms.show', $mission->scope_id).'?tab=missions';
   } elseif ($mission->scope_type === \App\Models\Mission::SCOPE_PROGRAM && $mission->program?->classroom_id) {
    $backUrl = route('student.classrooms.show', $mission->program->classroom_id).'?tab=missions';
   }
  @endphp
  <a href="{{ $backUrl }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 shadow-sm transition">
   ← Kembali ke Kelas
  </a>
 </div>
 @endsection
</div>
@endsection

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">

 {{-- Status Card --}}
 <div class="rounded-2xl border-2 p-5 {{ $completed ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }}">
  <div class="flex items-center gap-4">
   <div class="text-4xl">{{ $completed ? '🏆' : '🎯' }}</div>
   <div class="flex-1">
    <div class="text-lg font-extrabold text-slate-800">{{ $completed ? 'Misi Selesai!' : 'Misi Berjalan' }}</div>
    <div class="text-sm text-slate-600 mt-0.5">{{ $mission->description }}</div>
    @if($mission->promotion_level)
    <div class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 rounded-full text-xs font-bold bg-white border border-slate-200">
     🚀 Syarat naik ke level <strong class="text-violet-600 ml-1">{{ ucfirst($mission->promotion_level) }}</strong>
    </div>
    @endif
   </div>
   {{-- Progress Ring --}}
   <div class="relative w-20 h-20 shrink-0">
    <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">
     <circle cx="50" cy="50" r="40" fill="none" stroke="#e5e7eb" stroke-width="10"/>
     <circle cx="50" cy="50" r="40" fill="none" stroke="{{ $completed ? '#34D399' : '#FBBF24' }}" stroke-width="10"
      stroke-dasharray="{{ 2 * 3.14159 * 40 }}" stroke-dashoffset="{{ 2 * 3.14159 * 40 * (1 - $pct/100) }}"
      stroke-linecap="round" class="transition-all duration-1000"/>
    </svg>
    <div class="absolute inset-0 flex items-center justify-center">
     <span class="text-lg font-extrabold {{ $completed ? 'text-emerald-600' : 'text-amber-600' }}">{{ $pct }}%</span>
    </div>
   </div>
  </div>
 </div>

 {{-- Kriteria — bahasa sederhana + visual --}}
 <div class="space-y-4">
  <h3 class="font-extrabold text-slate-800 text-lg">📋 Apa yang harus dilakukan?</h3>

  @foreach($criteriaProgress['criteria'] ?? [] as $c)
  @php $cpct = (int)($c['percent'] ?? 0); $done = $cpct >= 100; @endphp
  <div class="bg-white rounded-2xl border-2 {{ $done ? 'border-emerald-200' : 'border-slate-100' }} shadow-sm overflow-hidden">
   {{-- Header --}}
   <div class="flex items-center gap-3 px-5 py-4 {{ $done ? 'bg-emerald-50/50' : 'bg-slate-50/50' }} border-b border-slate-100">
    <span class="text-2xl">{{ $done ? '✅' : '⬜' }}</span>
    <div class="flex-1 min-w-0">
     <div class="text-sm font-bold text-slate-800">{{ $c['label'] ?? 'Syarat' }}</div>
     @if(!empty($c['summary']))
     <div class="text-xs text-slate-500 mt-0.5">{{ $c['summary'] }}</div>
     @endif
    </div>
    <div class="text-right shrink-0">
     <div class="text-lg font-extrabold {{ $done ? 'text-emerald-600' : 'text-amber-600' }}">{{ $cpct }}%</div>
     <div class="h-1.5 w-20 rounded-full bg-slate-200 mt-1 overflow-hidden">
      <div class="h-full rounded-full transition-all {{ $done ? 'bg-emerald-500' : 'bg-amber-400' }}" style="width:{{ $cpct }}%"></div>
     </div>
    </div>
   </div>

   {{-- Items checklist --}}
   @if(!empty($c['items']))
   <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-2">
    @foreach($c['items'] as $item)
    <div class="flex items-start gap-2.5 p-2 rounded-xl {{ !empty($item['done']) ? 'bg-emerald-50' : 'bg-slate-50' }}">
     <span class="mt-0.5 text-sm">{{ !empty($item['done']) ? '✅' : '⬜' }}</span>
     <div class="min-w-0">
      <div class="text-sm {{ !empty($item['done']) ? 'text-emerald-800 font-semibold' : 'text-slate-600' }} truncate">
       {{ $item['label'] ?? 'Item' }}
      </div>
      @if(!empty($item['meta']))
      <div class="text-[11px] text-slate-400">{{ $item['meta'] }}</div>
      @endif
     </div>
    </div>
    @endforeach
   </div>
   @if(!empty($c['items_total']) && $c['items_total'] > count($c['items']))
   <div class="px-4 pb-3 text-[11px] text-slate-400">+{{ $c['items_total'] - count($c['items']) }} lainnya</div>
   @endif
   @endif
  </div>
  @endforeach
 </div>

 {{-- Hadiah --}}
 @if($mission->rewards->isNotEmpty())
 <div class="bg-violet-50 rounded-2xl border-2 border-violet-200 p-5">
  <h3 class="font-extrabold text-slate-800 flex items-center gap-2 mb-3">🎁 Hadiah yang Didapat</h3>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
   @foreach($mission->rewards as $r)
   <div class="flex items-center gap-3 p-3 bg-white rounded-xl border border-violet-100">
    <span class="text-2xl">{{ match($r->type) { 'points'=>'⭐','badge'=>'🏅','certificate'=>'📜','unlock_level'=>'🔓',default=>'🎁' } }}</span>
    <div>
     <div class="text-sm font-bold text-slate-800">{{ $r->displayText() }}</div>
     <div class="text-[11px] text-slate-400">{{ match($r->type) { 'points'=>'Tambah semangat!','badge'=>'Koleksi lencana','certificate'=>'Bukti pencapaian','unlock_level'=>'Buka akses baru',default=>''} }}</div>
    </div>
   </div>
   @endforeach
  </div>
 </div>
 @endif

 {{-- Riwayat --}}
 @if($progressLogs->isNotEmpty())
 <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
  <h3 class="font-extrabold text-slate-800 mb-3">📝 Riwayat Aktivitas</h3>
  <div class="space-y-1.5">
   @foreach($progressLogs->take(8) as $log)
   @php $d = (array)($log->details ?? []); @endphp
   <div class="flex items-center gap-3 text-sm py-1 px-3 rounded-xl {{ $log->action === 'mission_completed' ? 'bg-emerald-50' : 'bg-slate-50' }}">
    <span class="text-base">{{ match($log->action) { 'mission_progress'=>'📈','mission_completed'=>'🏆','mission_level_up'=>'🚀',default=>'📌' } }}</span>
    <span class="flex-1 text-slate-700">
     {{ match($log->action) {
      'mission_progress' => 'Progres naik jadi '.($d['percent'] ?? 0).'%',
      'mission_completed' => 'Misi selesai!',
      'mission_level_up' => 'Level naik ke '.ucfirst($d['target_level'] ?? 'baru'),
      default => 'Aktivitas misi',
     } }}
    </span>
    <span class="text-xs text-slate-400">{{ $log->created_at?->diffForHumans() }}</span>
   </div>
   @endforeach
  </div>
 </div>
 @endif

</div>
@endsection
