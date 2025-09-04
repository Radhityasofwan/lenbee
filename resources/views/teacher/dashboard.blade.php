@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
@php
    $user              = Auth::user();
    $nowLocal          = now()->timezone(config('app.timezone', 'Asia/Jakarta'));

    // Stats defensif
    $stats             = $stats ?? [];
    $myPrograms        = (int) data_get($stats, 'my_programs', 0);
    $openAssignments   = (int) data_get($stats, 'open_assignments', 0);
    $dueToday          = (int) data_get($stats, 'due_today', 0);
    $upcomingClasses   = (int) data_get($stats, 'upcoming_classes', 0);
    $toGrade           = (int) data_get($stats, 'to_grade', 0);

    $nextSchedules     = $nextSchedules ?? collect();
    $recentSubmissions = $recentSubmissions ?? collect();
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Teacher Dashboard"
        :subtitle="'Selamat datang kembali, ' . ($user->name ?? 'Guru') . ' • ' . $nowLocal->format('d M Y, H:i')"
        class="rounded-3xl"
    >
        {{-- Ringkasan kecil dalam hero --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($myPrograms) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Program Saya</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($openAssignments) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Tugas Terbuka</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($upcomingClasses) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Kelas Mendatang</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($toGrade) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Perlu Dinilai</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if (Route::has('teacher.assignments.create'))
                    <a href="{{ route('teacher.assignments.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                        Buat Tugas
                    </a>
                @endif
                @if (Route::has('teacher.schedules.create'))
                    <a href="{{ route('teacher.schedules.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Jadwal Baru
                    </a>
                @endif
                @if (Route::has('teacher.programs.index'))
                    <a href="{{ route('teacher.programs.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Kelola Program
                    </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== NOTIFIKASI ==================== --}}
    @if (session('success'))
        <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl px-4 py-3 text-sm text-rose-700 dark:text-rose-300">
            <ul class="list-disc ml-5 space-y-1">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ==================== KPI GRID (opsional, pakai x-stat-card jika tersedia) ==================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-stat-card label="Program Saya"      :value="number_format($myPrograms)"       :route="Route::has('teacher.programs.index') ? route('teacher.programs.index') : null" />
        <x-stat-card label="Tugas Terbuka"     :value="number_format($openAssignments)"  :route="Route::has('teacher.assignments.index') ? route('teacher.assignments.index') : null" />
        <x-stat-card label="Tenggat Hari Ini"  :value="number_format($dueToday)"         :route="Route::has('teacher.assignments.index') ? route('teacher.assignments.index') : null" />
        <x-stat-card label="Kelas Mendatang"   :value="number_format($upcomingClasses)"  :route="Route::has('teacher.schedules.index') ? route('teacher.schedules.index') : null" />
        <x-stat-card label="Perlu Dinilai"     :value="number_format($toGrade)"          :route="Route::has('teacher.assignments.index') ? route('teacher.assignments.index') : null" />
    </div>

    <div class="grid gap-8 md:grid-cols-2">

        {{-- ==================== KELAS MENDATANG ==================== --}}
        <x-section.conic variant="default" density="soft" position="top-right" class="p-0">
            <div class="p-4 sm:p-5 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 dark:text-white">Kelas Mendatang</h3>
                @if (Route::has('teacher.schedules.index'))
                    <a href="{{ route('teacher.schedules.index') }}"
                       class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                        Lihat semua
                    </a>
                @endif
            </div>

            @if(($nextSchedules instanceof \Illuminate\Contracts\Pagination\Paginator && $nextSchedules->count()) || (is_iterable($nextSchedules) && count($nextSchedules)))
                <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                    @foreach ($nextSchedules as $sch)
                        @php
                            $st = \Illuminate\Support\Carbon::parse($sch->start_time)->timezone(config('app.timezone', 'Asia/Jakarta'));
                            $dateText = $st->format('d M Y, H:i');
                        @endphp
                        <li class="p-4 sm:p-5 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-medium truncate text-slate-800 dark:text-slate-100">
                                        {{ $sch->program->title ?? '-' }}
                                    </div>
                                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate">
                                        {{ $sch->title ?? 'Sesi Belajar' }} • {{ $sch->location ?? '—' }}
                                    </div>
                                </div>
                                <div class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 shrink-0">
                                    {{ $dateText }}
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-4 sm:px-5 pb-5 text-sm text-slate-500 dark:text-slate-400">Tidak ada kelas mendatang.</p>
            @endif
        </x-section.conic>

        {{-- ==================== PENGUMPULAN TERBARU ==================== --}}
        <x-section.conic variant="cool" density="soft" position="bottom-left" class="p-0">
            <div class="p-4 sm:p-5 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 dark:text-white">Pengumpulan Terbaru</h3>
                @if (Route::has('teacher.assignments.index'))
                    <a href="{{ route('teacher.assignments.index') }}"
                       class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                        Kelola
                    </a>
                @endif
            </div>

            @if(($recentSubmissions instanceof \Illuminate\Contracts\Pagination\Paginator && $recentSubmissions->count()) || (is_iterable($recentSubmissions) && count($recentSubmissions)))
                <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                    @foreach ($recentSubmissions as $s)
                        @php
                            $submittedAt = \Illuminate\Support\Carbon::parse($s->submitted_at)->timezone(config('app.timezone', 'Asia/Jakarta'));
                        @endphp
                        <li class="p-4 sm:p-5 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                            <div class="min-w-0">
                                <div class="font-medium truncate text-slate-800 dark:text-slate-100">
                                    {{ $s->student->name ?? '-' }}
                                </div>
                                <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                    Tugas: {{ $s->assignment->title ?? '-' }}
                                    <span class="text-slate-300 dark:text-slate-600 mx-1">•</span>
                                    {{ $submittedAt->diffForHumans() }}
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-4 sm:px-5 pb-5 text-sm text-slate-500 dark:text-slate-400">Belum ada tugas yang dikumpulkan.</p>
            @endif
        </x-section.conic>

    </div>
</div>
@endsection
