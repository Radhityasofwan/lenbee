{{-- resources/views/student/classrooms/index.blade.php --}}
@extends('layouts.app')
@section('title','Kelas Saya')

@section('hero')
<x-hero.conic variant="cool" density="soft" position="top-left" layout="split"
    title="Kelas Saya" subtitle="Kumpulan kelas yang kamu ikuti & progres misi."
    class="rounded-3xl">
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-center">
        <div>
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $classrooms->count() }}</div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Total Kelas</div>
        </div>
        <div class="col-span-1 sm:col-span-2">
            <p class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300">Akses materi, tugas, & misi sesuai level.</p>
        </div>
    </div>
</x-hero.conic>
@endsection

@section('content')
<div class="space-y-6">
    <x-section.conic variant="default" density="soft" position="bottom-left" class="!p-0">
        <div class="p-3 sm:p-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">
            @forelse($classrooms as $c)
                @php
                    $pivot = $c->users->firstWhere('id', auth()->id())?->pivot;
                    $level = $pivot?->level ?: null; // basic|intermediate|advance|null
                    $levelText = $level ? ucfirst($level) : 'Semua Level';
                    [$done,$total] = $progressByClass[$c->id] ?? [0,0];
                    $done = (int)$done; $total = (int)$total;
                    $pct = $total ? intval(($done/$total)*100) : 0;
                @endphp
                <article class="rounded-2xl ring-1 ring-slate-900/10 dark:ring-white/10 bg-white/80 dark:bg-slate-900/50 p-4 hover:bg-white/70 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $c->name }}</h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                Wali Kelas: {{ $c->homeroomTeacher?->name ?? '—' }}
                            </p>
                        </div>
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium
                                     {{ $level ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                                               : 'bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200' }}">
                            {{ $levelText }}
                        </span>
                    </div>

                    <div class="mt-3">
                        <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                            <span>Misi</span><span>{{ $done }} / {{ $total }}</span>
                        </div>
                        <div class="mt-1 h-2 rounded-full bg-slate-200/70 dark:bg-slate-700/40 overflow-hidden">
                            <div class="h-full bg-gradient-brand-soft-26" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between">
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">
                            Program: {{ $c->programs->count() }}
                        </div>
                        <a href="{{ route('student.classrooms.show',$c) }}"
                           class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-600 text-white text-xs font-semibold hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                            Lihat Kelas
                        </a>
                    </div>
                </article>
            @empty
                <p class="p-6 text-center text-sm text-slate-500 dark:text-slate-400">Kamu belum bergabung ke kelas manapun.</p>
            @endforelse
        </div>
    </x-section.conic>
</div>
@endsection
