{{-- resources/views/student/classrooms/show.blade.php --}}
@extends('layouts.app')
@section('title', $classroom->name)

@section('hero')
<x-hero.conic variant="cool" density="soft" position="top-left" layout="split"
    :title="$classroom->name"
    :subtitle="'Akses program, materi, tugas, dan misi sesuai level kamu.'"
    class="rounded-3xl">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
        <div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Level Kamu</div>
            <div class="mt-0.5 text-sm sm:text-base font-semibold text-slate-900 dark:text-white">{{ $pivotLevel ? ucfirst($pivotLevel) : 'Semua Level' }}</div>
        </div>
        <div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Program</div>
            <div class="mt-0.5 text-sm sm:text-base font-semibold text-slate-900 dark:text-white">{{ $programs->count() }}</div>
        </div>
        <div class="col-span-2 sm:col-span-2">
            <div class="text-xs text-slate-500 dark:text-slate-400">Wali Kelas</div>
            <div class="mt-0.5 text-sm sm:text-base font-semibold text-slate-900 dark:text-white">{{ $classroom->homeroomTeacher?->name ?? '—' }}</div>
        </div>
    </div>

    <x-slot:actions>
        <a href="{{ route('student.classrooms.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60">
           Kelas Saya
        </a>
    </x-slot:actions>
</x-hero.conic>
@endsection

@section('content')
<div x-data="{tab:'program'}" class="space-y-6">
    {{-- Tabs (mobile friendly) --}}
    <div class="flex gap-2 overflow-x-auto no-scrollbar">
        @foreach(['program'=>'Program','missions'=>'Misi','schedule'=>'Jadwal'] as $k=>$v)
            <button @click="tab='{{ $k }}'"
                :class="tab==='{{ $k }}' ? 'bg-brand-600 text-white' : 'surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-slate-800 dark:text-slate-100'"
                class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap">
                {{ $v }}
            </button>
        @endforeach
    </div>

    {{-- ===== Program (hanya yang visible untuk student) ===== --}}
    <x-section.conic variant="default" density="soft" position="bottom-left" class="!p-0" x-show="tab==='program'">
        <div class="p-3 sm:p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
            @forelse($programs as $p)
                <article class="rounded-2xl ring-1 ring-slate-900/10 dark:ring-white/10 bg-white/80 dark:bg-slate-900/50 p-4 hover:bg-white/70 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white line-clamp-1">{{ $p->title }}</h3>
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium
                            {{ match($p->level){
                                 'basic' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',
                                 'intermediate' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                                 'advance' => 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300',
                                 default => 'bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200'
                            } }}">
                            {{ $p->level ? ucfirst($p->level) : 'Semua' }}
                        </span>
                    </div>
                    <div class="mt-3">
                        @if (Route::has('student.programs.show'))
                        <a href="{{ route('student.programs.show',$p->id) }}"
                           class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-600 text-white text-xs font-semibold hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                            Buka Program
                        </a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="p-6 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada program untuk level kamu.</p>
            @endforelse
        </div>
    </x-section.conic>

    {{-- ===== Misi (progress, checklist, reward) ===== --}}
    <x-section.conic variant="cool" density="soft" position="bottom-right" class="!p-0" x-show="tab==='missions'">
        <div class="p-3 sm:p-4 space-y-3">
            @forelse($missions as $m)
                @php
                    $p = $progress->get($m->id);
                    $status = $p->status ?? 'pending';
                    $done = (int) ($status === 'completed' || $status === 'rewarded');
                @endphp
                <article class="rounded-2xl ring-1 ring-slate-900/10 dark:ring-white/10 bg-white/80 dark:bg-slate-900/50 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $m->name }}</h4>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $m->description }}</p>
                        </div>
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium
                            {{ $done ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                                     : 'bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200' }}">
                            {{ $done ? 'Selesai' : ucfirst($status) }}
                        </span>
                    </div>

                    {{-- checklist kriteria (ringkas) --}}
                    <ul class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-[13px]">
                        @foreach($m->criteria as $c)
                            <li class="inline-flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $done ? 'bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600' }}"></span>
                                <span class="text-slate-700 dark:text-slate-200">{{ ucfirst(str_replace('_',' ',$c->type)) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    {{-- reward ringkas --}}
                    @if($m->rewards->count())
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach($m->rewards as $r)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] bg-gradient-mint-soft-26 font-medium">
                                    {{ ucfirst(str_replace('_',' ',$r->type)) }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </article>
            @empty
                <p class="p-6 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada misi untuk kelas ini.</p>
            @endforelse
        </div>
    </x-section.conic>

    {{-- ===== Jadwal terdekat (dari program kelas ini) ===== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0" x-show="tab==='schedule'">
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
                <div class="rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 p-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $p->title }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ \Illuminate\Support\Carbon::parse($sc->start_time)->format('d M Y, H:i') }}</div>
                    </div>
                    <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300">
                        Jadwal
                    </span>
                </div>
            @empty
                <p class="p-6 text-center text-sm text-slate-500 dark:text-slate-400">Tidak ada jadwal terdekat.</p>
            @endforelse
        </div>
    </x-section.conic>
</div>
@endsection
