{{-- resources/views/student/classrooms/show.blade.php --}}
@extends('layouts.app')
@section('title', $classroom->name)

@section('hero')
<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 :title="$classroom->name"
 :subtitle="'Akses program, materi, tugas, dan misi sesuai level kamu.'"
 class="rounded-3xl">
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
 <div>
  <div class="text-xs text-slate-500 ">Level Kamu</div>
  <div class="mt-0.5 text-sm sm:text-base font-semibold text-slate-900 ">{{ $pivotLevel ? ucfirst($pivotLevel) : 'Semua Level' }}</div>
 </div>
 <div>
  <div class="text-xs text-slate-500 ">Program</div>
  <div class="mt-0.5 text-sm sm:text-base font-semibold text-slate-900 ">{{ $programs->count() }}</div>
 </div>
 <div class="col-span-2 sm:col-span-2">
  <div class="text-xs text-slate-500 ">Wali Kelas</div>
  <div class="mt-0.5 text-sm sm:text-base font-semibold text-slate-900 ">{{ $classroom->homeroomTeacher?->name ?? '—' }}</div>
 </div>
 </div>

 @section('actions')
 <a href="{{ route('student.classrooms.index') }}"
  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 shadow-sm transition">
  ← Kelas Saya
 </a>
 @endsection
</div>
@endsection

@section('content')
<div x-data="{tab:'program'}" class="space-y-6">
 {{-- Tabs (mobile friendly) --}}
 <div class="flex gap-2 overflow-x-auto no-scrollbar">
 @foreach(['program'=>'Program','missions'=>'Misi','schedule'=>'Jadwal'] as $k=>$v)
  <button @click="tab='{{ $k }}'"
  :class="tab==='{{ $k }}' ? 'bg-brand-600 text-white' : 'bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] text-slate-800 '"
  class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap">
  {{ $v }}
  </button>
 @endforeach
 </div>

 {{-- ===== Program (hanya yang visible untuk student) ===== --}}
 <div class="card-soft" variant="default" density="soft" position="bottom-left" class="!p-0" x-show="tab==='program'">
 <div class="p-3 sm:p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
  @forelse($programs as $p)
  <article class="rounded-2xl ring-1 ring-slate-900/10 bg-white/80 p-4 hover:bg-white/70 transition">
   <div class="flex items-start justify-between gap-3">
   <h3 class="text-sm font-semibold text-slate-900 line-clamp-1">{{ $p->title }}</h3>
   <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold
    {{ match($p->level){
     'basic' => 'bg-emerald-100 text-emerald-700500/20 ',
     'intermediate' => 'bg-amber-100 text-amber-700500/20 ',
     'advance' => 'bg-sky-100 text-sky-700500/20300',
     default => 'bg-slate-100 text-slate-700 '
    } }}">
    {{ $p->level ? ucfirst($p->level) : 'Semua' }}
   </span>
   </div>
   <div class="mt-3">
   @if (Route::has('student.programs.show'))
   <a href="{{ route('student.programs.show',$p->id) }}"
    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-brand-600 text-white text-xs font-semibold hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
    Buka Program
   </a>
   @endif
   </div>
  </article>
  @empty
  <p class="p-6 text-center text-sm text-slate-500 ">Belum ada program untuk level kamu.</p>
  @endforelse
 </div>
 </div>

 {{-- ===== Misi (progress, checklist, reward) ===== --}}
 <div class="card-soft" variant="cool" density="soft" position="bottom-right" class="!p-0" x-show="tab==='missions'">
 <div class="p-3 sm:p-4 space-y-3">
  @forelse($missions as $m)
  @php
   $p = $progress->get($m->id);
   $status = $p->status ?? 'pending';
   $done = (int) ($status === 'completed' || $status === 'rewarded');
   $statusLabel = match ($status) {
   'completed', 'rewarded' => 'Selesai',
   'in_progress' => 'Berjalan',
   'pending' => 'Belum mulai',
   default => \Illuminate\Support\Str::headline($status),
   };
  @endphp
  <a href="{{ route('student.missions.show', $m) }}" class="block rounded-2xl ring-1 ring-slate-900/10 bg-white/80 p-4 hover:shadow-md hover:ring-violet-300 transition-all group">
   <div class="flex items-start justify-between gap-3">
   <div class="flex-1 min-w-0">
    <h4 class="text-sm font-semibold text-slate-900 group-hover:text-violet-700 transition-colors">{{ $m->name }}</h4>
    <p class="text-[11px] text-slate-500 mt-0.5">{{ $m->description }}</p>
   </div>
   <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold
    {{ $done ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
    {{ $done ? '✅ Selesai' : $statusLabel }}
    <span class="text-violet-400 opacity-0 group-hover:opacity-100 transition-opacity">→</span>
   </span>
   </div>

   {{-- checklist kriteria (ringkas) --}}
   <ul class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-[13px]">
   @foreach($m->criteria as $c)
    <li class="inline-flex items-center gap-2">
    <span class="w-2.5 h-2.5 rounded-full {{ $done ? 'bg-emerald-500' : 'bg-slate-300600' }}"></span>
    <span class="text-slate-700 ">{{ ucfirst(str_replace('_',' ',$c->type)) }}</span>
    </li>
   @endforeach
   </ul>

   {{-- progress detail per-kriteria --}}
   @php $cp = $criteriaProgress[$m->id] ?? null; @endphp
   @if ($cp)
   <div class="mt-3 space-y-3">
    <div>
    <div class="flex items-center justify-between text-[11px] text-slate-600 ">
     <span>Progres misi</span>
     <span class="font-semibold">{{ $cp['percent'] }}%</span>
    </div>
    <div class="mt-1 h-2 rounded-full bg-slate-200/70 overflow-hidden">
     <div class="h-2 bg-emerald-500/80" style="width: {{ $cp['percent'] }}%"></div>
    </div>
    </div>

    <div class="space-y-2">
    @foreach($cp['criteria'] as $c)
     <div class="rounded-2xl bg-white/70 ring-1 ring-slate-900/5 p-2.5">
     <div class="flex items-center justify-between text-[11px] text-slate-700 ">
      <span class="font-semibold">{{ $c['label'] ?? ucfirst($c['type'] ?? 'Syarat') }}</span>
      <span>{{ $c['percent'] ?? 0 }}%</span>
     </div>
     @if (!empty($c['summary']))
      <div class="text-[11px] text-slate-500 mt-0.5">{{ $c['summary'] }}</div>
     @endif
     @if (!empty($c['items']))
      <ul class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-[11px]">
      @foreach($c['items'] as $item)
       <li class="inline-flex items-center gap-2">
       <span class="w-2 h-2 rounded-full {{ !empty($item['done']) ? 'bg-emerald-500' : 'bg-slate-300600' }}"></span>
       <span class="text-slate-600 truncate">
        {{ $item['label'] ?? 'Item' }}
        @if (!empty($item['meta']))
        <span class="text-[10px] text-slate-400">({{ $item['meta'] }})</span>
        @endif
       </span>
       </li>
      @endforeach
      </ul>
      @if (!empty($c['items_total']) && $c['items_total'] > count($c['items']))
      <div class="mt-1 text-[10px] text-slate-400">
       +{{ $c['items_total'] - count($c['items']) }} item lainnya
      </div>
      @endif
     @endif
     </div>
    @endforeach
    </div>
   </div>
   @endif

   {{-- reward ringkas --}}
   @if($m->rewards->count())
   <div class="mt-2 flex flex-wrap gap-2">
    @foreach($m->rewards as $r)
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] bg-violet-50 text-violet-700 font-semibold">
     {{ $r->displayText() }}
    </span>
    @endforeach
   </div>
   @endif
  </article>
  @empty
  <p class="p-6 text-center text-sm text-slate-500 ">Belum ada misi untuk kelas ini.</p>
  @endforelse
 </div>
 </div>

 {{-- ===== Jadwal terdekat (dari program kelas ini) ===== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="!p-0" x-show="tab==='schedule'">
 <div class="p-3 sm:p-4 space-y-2">
  @php
  $items = collect();
  foreach ($upcoming as $p) {
   foreach ($p->schedules ?? [] as $sc) {
   $items->push(['program'=>$p,'sc'=>$sc]);
   }
  }
  $items = $items->sortBy(fn($x)=>$x['sc']->start_time)->values();
  @endphp
  @forelse($items as $row)
  @php $sc = $row['sc']; $p = $row['program']; @endphp
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-3 flex items-center justify-between gap-3">
   <div class="min-w-0">
   <div class="text-sm font-semibold text-slate-900 truncate">{{ $p->title }}</div>
   <div class="text-[11px] text-slate-500 truncate">{{ \Illuminate\Support\Carbon::parse($sc->start_time)->format('d M Y, H:i') }}</div>
   </div>
   <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] bg-sky-100 text-sky-700500/20300">
   Jadwal
   </span>
  </div>
  @empty
  <p class="p-6 text-center text-sm text-slate-500 ">Tidak ada jadwal terdekat.</p>
  @endforelse
 </div>
 </div>
</div>
@endsection
