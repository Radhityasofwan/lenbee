@extends('layouts.app')

@section('title', 'Daftar Program')

@section('content')
@php
    $q         = trim($q ?? request('q', ''));
    $programs  = $programs ?? collect(); // kalau bukan paginator, tetap iterable
    $total     = method_exists($programs, 'total') ? $programs->total() : $programs->count();
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Program Belajar"
        :subtitle="$q === '' ? 'Jelajahi semua program yang tersedia untuk Anda.'
                             : 'Menampilkan hasil untuk pencarian: “' . $q . '”'"
        class="rounded-3xl"
    >
        {{-- Ringkasan kecil dalam hero --}}
        <div class="grid grid-cols-3 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($total) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Total Program</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $q === '' ? '—' : Str::limit($q, 12) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Filter</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format( max(0, min(9999, is_iterable($programs) ? (method_exists($programs,'count') ? $programs->count() : count($programs)) : 0)) ) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Ditampilkan</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if ($q !== '')
                    <a href="{{ route('student.programs.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Hapus Filter
                    </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== KONTEN & PENCARIAN ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right">
        {{-- Pencarian --}}
        <form method="get" class="mb-6" x-data>
            <x-forms.search-input
                name="q"
                :value="$q"
                placeholder="Cari berdasarkan nama program…"
                :reset-href="route('student.programs.index')"
            />
        </form>

        {{-- Daftar Program --}}
        @php
            $isEmpty = (is_iterable($programs) ? (method_exists($programs,'count') ? $programs->count() : count($programs)) : 0) === 0;
        @endphp

        @if (!$isEmpty)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($programs as $p)
                    @php
                        $id    = $p->id ?? null;
                        $title = $p->title ?? 'Program Tanpa Judul';
                        $desc  = $p->description ?? null;
                        $thumb = $p->thumbnail_url ?? null; // opsional kalau ada
                    @endphp

                    <x-program.card
                        :id="$id"
                        :title="$title"
                        :desc="$desc"
                        :thumbnail="$thumb"
                        :route="route('student.programs.show', $id)"
                    />
                @endforeach
            </div>

            {{-- Pagination (jika paginator) --}}
            @if (method_exists($programs, 'hasPages') && $programs->hasPages())
                <div class="mt-6">
                    {{ $programs->withQueryString()->links() }}
                </div>
            @endif
        @else
            {{-- Empty state --}}
            <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl p-10 text-center">
                @if ($q === '')
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada program yang tersedia saat ini.</p>
                @else
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Tidak ada program yang cocok dengan pencarian
                        <span class="font-medium text-slate-700 dark:text-slate-200">“{{ $q }}”</span>.
                    </p>
                    <a href="{{ route('student.programs.index') }}"
                       class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                        Hapus filter
                    </a>
                @endif
            </div>
        @endif
    </x-section.conic>
</div>
@endsection
