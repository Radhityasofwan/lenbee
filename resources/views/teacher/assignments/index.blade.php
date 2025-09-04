{{-- resources/views/teacher/assignments/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Tugas')

{{-- ==================== HERO (brand) ==================== --}}
@section('hero')
@php
    // Total aman untuk paginator/koleksi
    $totalAll  = method_exists($assignments, 'total') ? (int) $assignments->total()
               : (method_exists($assignments, 'count') ? (int) $assignments->count()
               : (is_iterable($assignments) ? count($assignments) : 0));

    // Hitung "due soon" (≤ 48 jam) pada koleksi halaman aktif
    $pageItems = method_exists($assignments, 'getCollection') ? $assignments->getCollection()
               : (is_iterable($assignments) ? collect($assignments) : collect());

    $dueSoonCount = $pageItems->filter(function ($a) {
        if (empty($a->due_date)) return false;
        $due = $a->due_date instanceof \DateTimeInterface
            ? \Illuminate\Support\Carbon::instance($a->due_date)
            : (is_string($a->due_date) ? \Illuminate\Support\Carbon::parse($a->due_date) : null);
        return $due && $due->isFuture() && $due->lte(now()->addHours(48));
    })->count();
@endphp

<x-hero.conic
    variant="cool"
    density="soft"
    position="top-left"
    layout="split"
    title="Kelola Tugas"
    subtitle="Buat, edit, dan kelola tugas untuk semua program yang Anda ajar."
    class="rounded-3xl"
>
    {{-- KPI ringkas: 2 kolom di mobile, 3 di sm+ --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
        <div class="p-1.5 sm:p-0">
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($totalAll) }}</div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Total Tugas</div>
        </div>
        <div class="p-1.5 sm:p-0">
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($dueSoonCount) }}</div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Jatuh Tempo ≤ 48j</div>
        </div>
        <div class="col-span-2 sm:col-span-1">
            @if (Route::has('teacher.assignments.create'))
            <a href="{{ route('teacher.assignments.create') }}"
               class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 rounded-xl bg-brand-600 text-white font-semibold shadow-sm hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                <x-icon name="plus" class="w-5 h-5" />
                <span>Tugas Baru</span>
            </a>
            @endif
        </div>
    </div>
</x-hero.conic>
@endsection

@section('content')
@php
    $programOptions = ($programs ?? []); // guard jika null
@endphp

<div class="space-y-6">

    {{-- ==================== FILTER (mobile-first, nyaman di mata) ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        <div class="p-4 sm:p-6">
            <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3" aria-label="Filter tugas">
                {{-- Search --}}
                <label class="block lg:col-span-2" for="q">
                    <span class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari judul tugas</span>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
                        </span>
                        <input
                            id="q"
                            type="search"
                            name="q"
                            value="{{ request('q','') }}"
                            placeholder="Cari judul tugas…"
                            class="pl-10 pr-3 py-2.5 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 bg-white/70 dark:bg-slate-900/50 text-sm sm:text-base text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-400"
                        />
                    </div>
                </label>

                {{-- Program --}}
                <label class="block" for="program_id">
                    <span class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Program</span>
                    <select
                        id="program_id"
                        name="program_id"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 bg-white/70 dark:bg-slate-900/50 text-sm sm:text-base focus:outline-none focus:ring-2 focus:ring-brand-400 text-slate-700 dark:text-slate-200"
                    >
                        <option value="">Semua Program</option>
                        @foreach($programOptions as $id => $name)
                            <option value="{{ $id }}" @selected((string)request('program_id') === (string)$id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </label>

                {{-- Tombol --}}
                <div class="flex items-center gap-2">
                    <button
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-brand-500 text-white font-semibold text-sm sm:text-base hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['q','program_id']))
                        <a href="{{ route('teacher.assignments.index') }}"
                           class="text-sm font-medium text-slate-600 dark:text-slate-300 underline-offset-2 hover:underline">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </x-section.conic>

    {{-- ==================== LIST MOBILE (CARD) ==================== --}}
    <x-section.conic variant="cool" density="soft" position="bottom-left" class="md:hidden !p-0">
        @forelse ($assignments as $a)
            @php
                // Normalisasi due date
                $due = null;
                if ($a->due_date instanceof \DateTimeInterface) {
                    $due = \Illuminate\Support\Carbon::instance($a->due_date);
                } elseif (is_string($a->due_date) && strlen($a->due_date)) {
                    try { $due = \Illuminate\Support\Carbon::parse($a->due_date); } catch (\Throwable $e) { $due = null; }
                }

                $statusText  = '—';
                $statusClass = 'bg-slate-100 text-slate-700 dark:bg-slate-500/20 dark:text-slate-300';
                if ($due) {
                    if ($due->isPast()) {
                        $statusText  = 'Terlambat';
                        $statusClass = 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300';
                    } elseif ($due->lte(now()->addHours(48))) {
                        $statusText  = 'Segera (≤48j)';
                        $statusClass = 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
                    } else {
                        $statusText  = 'Terjadwal';
                        $statusClass = 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300';
                    }
                }
            @endphp

            <div class="p-4 sm:p-5 transition hover:bg-white/60 dark:hover:bg-slate-800/60">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $a->title }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-2 break-words">
                            {{ $a->program->title ?? '—' }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Tenggat: {{ $due ? $due->format('d M Y, H:i') : '—' }}
                        </p>
                    </div>
                    <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusClass }}">
                        {{ $statusText }}
                    </span>
                </div>

                <div class="mt-3 flex flex-col sm:flex-row flex-wrap gap-2">
                    @if (Route::has('teacher.assignments.edit'))
                    <a href="{{ route('teacher.assignments.edit', $a->id) }}"
                       class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Edit
                    </a>
                    @endif

                    @if (Route::has('teacher.assignments.builder'))
                    <a href="{{ route('teacher.assignments.builder', $a->id) }}"
                       class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Build
                    </a>
                    @endif

                    @if (Route::has('teacher.assignments.submissions'))
                    <a href="{{ route('teacher.assignments.submissions', $a->id) }}"
                       class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Submissions
                    </a>
                    @endif

                    @if (Route::has('teacher.assignments.destroy'))
                    <form method="post" action="{{ route('teacher.assignments.destroy', $a->id) }}"
                          onsubmit="return confirm('Anda yakin ingin menghapus tugas ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-rose-600 text-white text-sm font-semibold hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400 transition">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <hr class="border-slate-200/70 dark:border-slate-700/50 last:hidden">
        @empty
            <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">Tidak ada data tugas ditemukan.</p>
        @endforelse

        @if (method_exists($assignments, 'hasPages') && $assignments->hasPages())
            <div class="px-4 py-3">
                {{ $assignments->withQueryString()->onEachSide(1)->links() }}
            </div>
        @endif
    </x-section.conic>

    {{-- ==================== TABEL DESKTOP (>= md) ==================== --}}
    <x-section.conic variant="default" density="soft" position="bottom-left" class="hidden md:block">
        <header class="mb-4">
            <h3 class="font-semibold text-slate-900 dark:text-white">Daftar Tugas</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tugas ditampilkan berdasarkan filter yang dipilih.</p>
        </header>

        <div class="overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                    <tr class="text-left text-slate-600 dark:text-slate-300">
                        <th class="py-2.5 px-3">Judul &amp; Program</th>
                        <th class="py-2.5 px-3 w-[220px]">Tenggat</th>
                        <th class="py-2.5 px-3 w-[160px]">Status</th>
                        <th class="py-2.5 px-3 w-64 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-slate-800 dark:text-slate-100">
                    @forelse ($assignments as $a)
                        @php
                            $due = null;
                            if ($a->due_date instanceof \DateTimeInterface) {
                                $due = \Illuminate\Support\Carbon::instance($a->due_date);
                            } elseif (is_string($a->due_date) && strlen($a->due_date)) {
                                try { $due = \Illuminate\Support\Carbon::parse($a->due_date); } catch (\Throwable $e) { $due = null; }
                            }

                            $statusText  = '—';
                            $statusClass = 'bg-slate-100 text-slate-700 dark:bg-slate-500/20 dark:text-slate-300';
                            if ($due) {
                                if ($due->isPast()) {
                                    $statusText  = 'Terlambat';
                                    $statusClass = 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300';
                                } elseif ($due->lte(now()->addHours(48))) {
                                    $statusText  = 'Segera (≤48j)';
                                    $statusClass = 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
                                } else {
                                    $statusText  = 'Terjadwal';
                                    $statusClass = 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300';
                                }
                            }
                        @endphp
                        <tr class="hover:bg-white/60 dark:hover:bg-slate-800/60 transition align-top">
                            <td class="py-2.5 px-3">
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900 dark:text-white truncate">{{ $a->title }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $a->program->title ?? '—' }}</div>
                                </div>
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                {{ $due ? $due->format('d M Y, H:i') : '—' }}
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="flex items-center justify-end flex-wrap gap-3">
                                    @if (Route::has('teacher.assignments.edit'))
                                    <a href="{{ route('teacher.assignments.edit', $a->id) }}"
                                       class="inline-flex items-center gap-1 text-brand-700 dark:text-brand-300 hover:text-brand-600 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                                        Edit
                                    </a>
                                    @endif
                                    @if (Route::has('teacher.assignments.builder'))
                                    <a href="{{ route('teacher.assignments.builder', $a->id) }}"
                                       class="inline-flex items-center gap-1 text-brand-700 dark:text-brand-300 hover:text-brand-600 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                                        Build
                                    </a>
                                    @endif
                                    @if (Route::has('teacher.assignments.submissions'))
                                    <a href="{{ route('teacher.assignments.submissions', $a->id) }}"
                                       class="inline-flex items-center gap-1 text-brand-700 dark:text-brand-300 hover:text-brand-600 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                                        Submissions
                                    </a>
                                    @endif
                                    @if (Route::has('teacher.assignments.destroy'))
                                    <form method="post" action="{{ route('teacher.assignments.destroy', $a->id) }}"
                                          onsubmit="return confirm('Anda yakin ingin menghapus tugas ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 text-rose-600 dark:text-rose-300 hover:text-rose-500 dark:hover:text-rose-200 underline-offset-2 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-7 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data tugas ditemukan.
                                @if (Route::has('teacher.assignments.index'))
                                <a href="{{ route('teacher.assignments.index') }}" class="text-brand-700 dark:text-brand-300 underline-offset-2 hover:underline">
                                    Reset filter
                                </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginasi (desktop) --}}
        @if (method_exists($assignments, 'hasPages') && $assignments->hasPages())
            <div class="mt-6">
                {{ $assignments->withQueryString()->onEachSide(1)->links() }}
            </div>
        @endif
    </x-section.conic>
</div>
@endsection
