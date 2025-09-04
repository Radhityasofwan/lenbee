{{-- resources/views/parent/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Parent Dashboard')

@section('content')
<div class="space-y-8">

    {{-- HERO --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Halo, ' . ($parent->name ?? 'Orang Tua')"
        subtitle="Pantau perkembangan anak, jadwal terdekat, dan ringkasan aktivitas belajar mereka di LENBEE."
        class="rounded-3xl"
    >
        {{-- Kartu ringkas dalam hero --}}
        <div class="grid grid-cols-3 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($metrics['children_count'] ?? 0) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Anak</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($metrics['upcoming_count'] ?? 0) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Jadwal Dekat</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($metrics['certificates_cnt'] ?? 0) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Sertifikat Terbaru</div>
            </div>
        </div>

        <x-slot:actions>
            @if (Route::has('parent.children.index'))
            <a href="{{ route('parent.children.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-medium hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3a4 4 0 1 1-4 4 4 4 0 0 1 4-4Zm0 10c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5Z"/></svg>
                Lihat Anak
            </a>
            @endif
            @if (Route::has('parent.invoices.index'))
            <a href="{{ route('parent.invoices.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 text-slate-700 dark:text-slate-200 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h9l5 5v15a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm8 1.5V8h4.5L14 3.5Z"/></svg>
                Invoice
            </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    {{-- KPI GRID --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Anak</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($metrics['children_count'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-brand-100 text-brand-600 dark:bg-brand-500/20 dark:text-brand-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3a4 4 0 1 1-4 4 4 4 0 0 1 4-4Z"/></svg>
                </div>
            </div>
        </div>

        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Jadwal Dekat</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($metrics['upcoming_count'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-info-100 text-info-600 dark:bg-sky-500/20 dark:text-sky-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2v2H5a2 2 0 0 0-2 2v13a3 3 0 0 0 3 3h12a3 3 0 0 0 3-3V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm12 8H5v9a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-9Z"/></svg>
                </div>
            </div>
        </div>

        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Sertifikat Terbaru</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($metrics['certificates_cnt'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2 4 4 .6-3 3 .7 4-3.7-2-3.7 2 .7-4-3-3 4-.6 2-4Z"/></svg>
                </div>
            </div>
        </div>

        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Invoice Terbaru</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($metrics['invoices_cnt'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-accent-100 text-accent-600 dark:bg-accent-500/20 dark:text-accent-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M7 3h10l3 3v14a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm8 1.5V8h3.5L15 4.5Z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- GRID KONTEN --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        {{-- Upcoming schedules --}}
        <x-section.conic variant="default" density="soft" position="top-right">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Jadwal Terdekat</h2>
                @if (Route::has('parent.schedules.index'))
                <a href="{{ route('parent.schedules.index') }}"
                   class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                    Lihat semua
                </a>
                @endif
            </div>

            @if (count($upcomingSchedules ?? []) > 0)
                <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                    @foreach ($upcomingSchedules as $sch)
                        <li class="py-3 flex items-start justify-between gap-3">
                            <div>
                                <div class="font-medium text-slate-800 dark:text-slate-100">
                                    {{ $sch->title ?? 'Jadwal' }}
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ \Illuminate\Support\Carbon::parse($sch->start_time)->format('d M Y H:i') }}
                                </div>
                                @if(!empty($sch->child?->name))
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    Untuk: <span class="font-medium">{{ $sch->child->name }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="shrink-0 inline-flex items-center gap-1 rounded-full bg-info-100/70 text-info-700 dark:bg-sky-500/20 dark:text-sky-300 px-2 py-0.5 text-xs">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                Mendatang
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada jadwal.</p>
            @endif
        </x-section.conic>

        {{-- Recent scores --}}
        <x-section.conic variant="warm" density="soft" position="bottom-left">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Nilai Terbaru</h2>
                @if (Route::has('parent.scores.index'))
                <a href="{{ route('parent.scores.index') }}"
                   class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                    Lihat semua
                </a>
                @endif
            </div>

            @if (count($recentScores ?? []) > 0)
                <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                    @foreach ($recentScores as $sc)
                        <li class="py-3 flex items-start justify-between gap-3">
                            <div>
                                <div class="font-medium text-slate-800 dark:text-slate-100">
                                    Skor: {{ $sc->score ?? '-' }}
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $sc->created_at?->format('d M Y') }}
                                    @if(!empty($sc->child?->name))
                                        • <span class="font-medium">{{ $sc->child->name }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="shrink-0 inline-flex items-center gap-1 rounded-full bg-emerald-100/70 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300 px-2 py-0.5 text-xs">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Baru
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada nilai.</p>
            @endif
        </x-section.conic>
    </div>
</div>
@endsection
