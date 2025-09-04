@extends('layouts.app')

@section('title','Materials')

@section('content')
@php
    $filters        = $filters ?? [];
    $q              = trim($filters['q'] ?? request('q', ''));
    $programId      = (string)($filters['program_id'] ?? request('program_id', ''));
    $programOptions = $programOptions ?? [];
    $materials      = $materials ?? collect();

    $total = method_exists($materials, 'total')
        ? $materials->total()
        : (method_exists($materials, 'count') ? $materials->count() : (is_iterable($materials) ? count($materials) : 0));

    $hasFilter = filled($q) || filled($programId);
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Materials"
        :subtitle="$hasFilter
            ? 'Menampilkan materi sesuai filter yang dipilih.'
            : 'Semua materi dari program yang bisa kamu akses.'"
        class="rounded-3xl"
    >
        {{-- Ringkasan kecil dalam hero --}}
        <div class="grid grid-cols-2 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($total) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Jumlah Materi</div>
            </div>
            <div>
                <div class="text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-200 line-clamp-1">
                    {{ $hasFilter ? ( $q ? '“'.$q.'”' : '' ) . ( $programId ? ($q ? ' • ' : '') . ($programOptions[$programId] ?? 'Program') : '' ) : 'Tanpa filter' }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Filter</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if ($hasFilter && Route::has('student.materials.index'))
                    <a href="{{ route('student.materials.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Hapus Filter
                    </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== FILTER & LIST ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right">

        {{-- Form Filter --}}
        <form method="get" class="mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-start">

                {{-- Search --}}
                <div>
                    <label for="q" class="sr-only">Cari judul materi</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Zm-4 0C9.01 14 7 11.99 7 9.5S9.01 5 11.5 5 16 7.01 16 9.5 13.99 14 11.5 14Z"/>
                            </svg>
                        </span>
                        <input
                            id="q"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari judul materi…"
                            class="pl-10 pr-3 py-2 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"
                        />
                    </div>
                </div>

                {{-- Program Select --}}
                <div>
                    <label for="program_id" class="sr-only">Pilih program</label>
                    <select
                        id="program_id"
                        name="program_id"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 dark:text-slate-200"
                    >
                        <option value="">Semua Program</option>
                        @foreach ($programOptions as $pid => $title)
                            <option value="{{ $pid }}" @selected((string)$programId === (string)$pid)>{{ $title }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition w-full sm:w-auto">
                        Terapkan
                    </button>

                    @if ($hasFilter && Route::has('student.materials.index'))
                        <a href="{{ route('student.materials.index') }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 transition w-full sm:w-auto">
                            Hapus
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- List Materials --}}
        @php
            $isEmpty = $total === 0;
            $queryStr = http_build_query(array_filter([
                'q' => $q ?: null,
                'program_id' => $programId ?: null,
            ]));
        @endphp

        @if (!$isEmpty)
            <div class="divide-y divide-slate-200/70 dark:divide-slate-700/50 rounded-2xl overflow-hidden surface-soft ring-1 ring-slate-900/5 dark:ring-white/10">
                @foreach ($materials as $m)
                    @php
                        $detailUrl = route('student.materials.show', ['materialId' => $m->id]);
                        if ($queryStr) { $detailUrl .= '?' . $queryStr; }
                    @endphp
                    <a href="{{ $detailUrl }}" class="block p-4 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="font-medium text-slate-800 dark:text-slate-100 truncate">
                                    {{ $m->title ?? 'Materi' }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Program: {{ $m->program->title ?? '—' }}
                                    @if(!empty($m->created_at))
                                        • Dibuat: {{ $m->created_at->format('d M Y') }}
                                    @endif
                                </p>
                            </div>
                            <span class="shrink-0 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                by {{ $m->creator->name ?? 'N/A' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if (method_exists($materials, 'hasPages') && $materials->hasPages())
                <div class="mt-6">
                    {{ $materials->withQueryString()->links() }}
                </div>
            @endif
        @else
            {{-- Empty state --}}
            <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl p-10 text-center">
                @if (!$hasFilter)
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada materi.</p>
                @else
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Tidak ada materi yang cocok dengan filter saat ini.
                    </p>
                    @if (Route::has('student.materials.index'))
                        <a href="{{ route('student.materials.index') }}"
                           class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                            Hapus filter
                        </a>
                    @endif
                @endif
            </div>
        @endif

    </x-section.conic>

    {{-- ==================== PAGINATION (fallback jika diletakkan di luar section) ==================== --}}
    {{-- (Bisa dihapus; kita sudah tampilkan di dalam section di atas) --}}
    @if (method_exists($materials, 'hasPages') && $materials->hasPages())
        <div class="hidden">{{ $materials->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
