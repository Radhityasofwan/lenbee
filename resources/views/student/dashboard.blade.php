{{-- resources/views/student/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
@php
    $user               = auth()->user();
    $totalPrograms      = $totalPrograms        ?? 0;
    $pendingAssignments = $pendingAssignments   ?? collect();
    $upcomingSchedules  = $upcomingSchedules    ?? collect();
    $progressPercent    = max(0, min(100, (int)($progressPercent ?? 0)));
    $recentMaterials    = $recentMaterials      ?? collect();
    $recentScores       = $recentScores         ?? collect();
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Selamat datang, ' . ($user?->name ?? 'Siswa') . '!'"
        subtitle="Lanjutkan belajar, cek tugas aktif dan jadwal terdekat di LENBEE."
        class="rounded-3xl"
    >
        {{-- Ringkasan kecil dalam hero --}}
        <div class="grid grid-cols-4 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($totalPrograms) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Program</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($pendingAssignments->count()) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Tugas Aktif</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($upcomingSchedules->count()) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Jadwal</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $progressPercent }}%
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Progres</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if (Route::has('student.programs.index'))
                <a href="{{ route('student.programs.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-medium hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                    Program Saya
                </a>
                @endif
                @if (Route::has('student.schedules.index'))
                <a href="{{ route('student.schedules.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                    Jadwal
                </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== KPI GRID ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total Program</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($totalPrograms) }}</h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-brand-100 text-brand-700 dark:bg-brand-500/20 dark:text-brand-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4V6Zm0 5h16v2H4v-2Zm0 5h16v2H4v-2Z"/></svg>
                </div>
            </div>
        </div>
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tugas Aktif</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($pendingAssignments->count()) }}</h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-secondary-100 text-secondary-700 dark:bg-secondary-500/20 dark:text-secondary-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="m9 16 10-10 1.41 1.41L9 18.83 3.59 13.4 5 12l4 4Z"/></svg>
                </div>
            </div>
        </div>
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Jadwal Mendatang</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($upcomingSchedules->count()) }}</h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2v2H5a2 2 0 0 0-2 2v13a3 3 0 0 0 3 3h12a3 3 0 0 0 3-3V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm12 8H5v9a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-9Z"/></svg>
                </div>
            </div>
        </div>
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Progres Saya</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">{{ $progressPercent }}%</h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 12a9 9 0 1 1 9 9v-2a7 7 0 1 0-7-7H3Z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== TUGAS & JADWAL ==================== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        {{-- Tugas yang Belum Selesai --}}
        <x-section.conic variant="default" density="soft" position="top-right">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Tugas Mendatang</h3>
                @if (Route::has('student.assignments.index'))
                <a href="{{ route('student.assignments.index') }}"
                   class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                    Lihat semua
                </a>
                @endif
            </div>

            <ul class="space-y-2">
                @forelse($pendingAssignments as $a)
                    <li class="glass surface-soft ring-1 ring-slate-900/5 rounded-xl px-3 py-2 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium text-slate-800 dark:text-slate-100 truncate">{{ $a->title }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Tenggat: {{ optional($a->due_date)->format('d M Y') ?? '—' }}
                            </p>
                        </div>
                        @if (Route::has('student.assignments.show'))
                        <a href="{{ route('student.assignments.show', $a->id) }}"
                           class="shrink-0 inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-brand-500 text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                            Kerjakan
                        </a>
                        @endif
                    </li>
                @empty
                    <li class="text-sm text-slate-500 dark:text-slate-400">Tidak ada tugas yang aktif saat ini.</li>
                @endforelse
            </ul>
        </x-section.conic>

        {{-- Jadwal Mendatang --}}
        <x-section.conic variant="cool" density="soft" position="bottom-left">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Jadwal Mendatang</h3>
                @if (Route::has('student.schedules.index'))
                <a href="{{ route('student.schedules.index') }}"
                   class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                    Lihat semua
                </a>
                @endif
            </div>

            <ul class="space-y-2">
                @forelse($upcomingSchedules as $s)
                    <li class="glass surface-soft ring-1 ring-slate-900/5 rounded-xl px-3 py-2">
                        <p class="font-medium text-slate-800 dark:text-slate-100">
                            {{ $s->program->title ?? 'Sesi Belajar' }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ optional($s->start_time)->format('d M Y, H:i') ?? '—' }}
                        </p>
                    </li>
                @empty
                    <li class="text-sm text-slate-500 dark:text-slate-400">Tidak ada jadwal mendatang.</li>
                @endforelse
            </ul>
        </x-section.conic>
    </div>

    {{-- ==================== MATERI & NILAI TERBARU ==================== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        {{-- Materi Terbaru --}}
        <x-section.conic variant="default" density="soft" position="top-right">
            <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Materi Terbaru</h3>
            <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                @forelse($recentMaterials as $m)
                    <li class="py-2">
                        @if (Route::has('student.materials.show'))
                        <a class="block text-sm text-slate-800 dark:text-slate-100 hover:underline hover:text-brand-600 dark:hover:text-brand-300"
                           href="{{ route('student.materials.show', ['materialId' => $m->id]) }}">
                            {{ $m->title }}
                        </a>
                        @else
                        <span class="block text-sm text-slate-800 dark:text-slate-100">
                            {{ $m->title }}
                        </span>
                        @endif
                        @if (!empty($m->created_at))
                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $m->created_at->format('d M Y') }}</div>
                        @endif
                    </li>
                @empty
                    <li class="py-2 text-sm text-slate-500 dark:text-slate-400">Belum ada materi yang ditambahkan.</li>
                @endforelse
            </ul>
        </x-section.conic>

        {{-- Nilai Terbaru --}}
        <x-section.conic variant="warm" density="soft" position="bottom-left">
            <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Nilai Terbaru</h3>
            <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                @forelse($recentScores as $sc)
                    <li class="py-2">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-medium text-slate-800 dark:text-slate-100 truncate">
                                    {{ $sc->assignment->title ?? 'Tugas' }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $sc->created_at?->format('d M Y') }}
                                </p>
                            </div>
                            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                {{ $sc->score }}
                            </span>
                        </div>
                    </li>
                @empty
                    <li class="py-2 text-sm text-slate-500 dark:text-slate-400">Belum ada nilai yang masuk.</li>
                @endforelse
            </ul>
        </x-section.conic>
    </div>
</div>
@endsection
