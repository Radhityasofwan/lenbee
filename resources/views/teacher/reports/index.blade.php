{{-- resources/views/teacher/reports/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
@php
    // Normalisasi input & fallback aman
    $stats    = $stats ?? [];
    $programs = $programs ?? [];

    $pending   = (int)($stats['pending_submissions'] ?? 0);
    $totalProg = (int)($stats['total_programs'] ?? 0);
    $avgScore  = (float)($stats['average_score'] ?? 0);
    $fmtAvg    = number_format($avgScore, 2);
@endphp

<div class="space-y-6 sm:space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Laporan & Ekspor"
        subtitle="Lihat ringkasan data dan ekspor laporan nilai siswa."
        class="rounded-3xl"
    >
        {{-- KPI ringkas: 2 kolom di mobile, 3 di sm+ --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($pending) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Tugas Perlu Dinilai</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($totalProg) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Total Program Saya</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $fmtAvg }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Rata-rata Nilai</div>
            </div>
        </div>

        <x-slot:actions>
            @if (Route::has('teacher.scores.index'))
                <a href="{{ route('teacher.scores.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition text-sm sm:text-base"
                   aria-label="Lihat nilai siswa">
                    Lihat Nilai
                </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== KARTU STATISTIK (opsional) ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        <div class="p-4 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <x-stat-card label="Tugas Perlu Dinilai" :value="number_format($pending)" />
                <x-stat-card label="Total Program Saya" :value="number_format($totalProg)" />
                <x-stat-card label="Rata-rata Nilai" :value="$fmtAvg" />
            </div>
        </div>
    </x-section.conic>

    {{-- ==================== FORM EKSPOR ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
        <header class="mb-3 sm:mb-4">
            <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Ekspor Laporan Nilai</h3>
            <p class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-1">
                Unduh laporan dalam format CSV untuk diolah lebih lanjut di spreadsheet.
            </p>
        </header>

        <form method="GET" action="{{ route('teacher.reports.export') }}" class="max-w-xl space-y-4" aria-label="Form ekspor laporan nilai">
            {{-- Tipe Laporan (saat ini hanya skor) --}}
            <input type="hidden" name="type" value="scores">

            {{-- Filter Program --}}
            <div>
                <label for="program_id" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                    Filter Berdasarkan Program (Opsional)
                </label>
                <select
                    id="program_id"
                    name="program_id"
                    class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5 text-sm sm:text-base
                           text-slate-700 dark:text-slate-200"
                >
                    <option value="">Semua Program</option>
                    @foreach($programs as $id => $title)
                        <option value="{{ $id }}">{{ $title }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    Kosongkan untuk mengekspor nilai dari semua program yang Anda ajar.
                </p>
            </div>

            {{-- Tombol Aksi --}}
            <div class="pt-1.5">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-full
                           bg-brand-500 text-white font-semibold text-sm sm:text-base
                           hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400
                           transition"
                    aria-label="Unduh laporan CSV"
                >
                    Unduh Laporan (CSV)
                </button>
            </div>
        </form>
    </x-section.conic>
</div>
@endsection
