{{-- resources/views/teacher/students/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
@php
    $q        = trim(request('q', ''));
    $students = $students ?? collect();

    // Metrik aman untuk paginator/koleksi
    $total     = method_exists($students, 'total') ? $students->total()
                 : (method_exists($students, 'count') ? $students->count() : (is_iterable($students) ? count($students) : 0));
    $pageCount = method_exists($students, 'count') ? $students->count()
                 : (is_iterable($students) ? count($students) : 0);

    $hasFilter = ($q !== '');
@endphp

<div class="space-y-6 sm:space-y-8">

    {{-- ==================== HERO ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Daftar Siswa"
        :subtitle="$hasFilter ? ('Hasil dengan filter — kata kunci: “' . $q . '”.') : 'Lihat semua siswa yang terdaftar di institusi Anda.'"
        class="rounded-3xl"
    >
        {{-- KPI ringkas: 2 kolom di mobile, 3 di sm+ --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
            <div class="p-2 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($total) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Total</div>
            </div>
            <div class="p-2 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($pageCount) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Ditampilkan</div>
            </div>
            <div class="col-span-2 sm:col-span-1 p-2 sm:p-0">
                @if ($hasFilter && Route::has('teacher.students.index'))
                    <a href="{{ route('teacher.students.index') }}"
                       class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition text-sm sm:text-base"
                       aria-label="Hapus filter pencarian siswa">
                        Hapus Filter
                    </a>
                @endif
            </div>
        </div>
    </x-hero.conic>

    {{-- ==================== FILTER ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
        <form method="get" class="w-full sm:max-w-md">
            <label for="q" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari siswa</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
                </span>
                <input
                    id="q"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari berdasarkan nama siswa…"
                    class="pl-10 pr-3 py-2.5 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm sm:text-base text-slate-700 dark:text-slate-200
                           placeholder-slate-400 dark:placeholder-slate-500"
                />
            </div>
        </form>
    </x-section.conic>

    {{-- ==================== LIST MOBILE (CARD) ==================== --}}
    <x-section.conic variant="default" density="soft" position="bottom-left" class="sm:hidden !p-0 rounded-3xl">
        @forelse ($students as $s)
            <article class="p-3 sm:p-4 surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 rounded-2xl hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $s->name }}</h3>
                        @if(!empty($s->email))
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400 break-words">{{ $s->email }}</p>
                        @endif
                    </div>
                    @if (Route::has('teacher.students.show'))
                        <a href="{{ route('teacher.students.show', $s->id) }}"
                           class="shrink-0 inline-flex items-center px-3 py-1.5 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus-ring transition">
                            Lihat
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">Tidak ada data siswa ditemukan.</p>
        @endforelse

        @if (method_exists($students, 'hasPages') && $students->hasPages())
            <div class="px-4 py-3 flex justify-center">
                {{ $students->withQueryString()->onEachSide(1)->links() }}
            </div>
        @endif
    </x-section.conic>

    {{-- ==================== TABEL DESKTOP (sm+) ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="hidden sm:block rounded-3xl">
        <div class="overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                    <tr class="text-left text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
                        <th class="p-3 sm:p-3.5">Nama</th>
                        <th class="p-3 sm:p-3.5">Email</th>
                        <th class="p-3 sm:p-3.5 w-36 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-slate-800 dark:text-slate-100">
                    @forelse ($students as $s)
                        <tr class="bg-white/70 dark:bg-slate-900/40 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                            <td class="p-3 sm:p-3.5">{{ $s->name }}</td>
                            <td class="p-3 sm:p-3.5 text-slate-600 dark:text-slate-300 break-words">{{ $s->email }}</td>
                            <td class="p-3 sm:p-3.5">
                                <div class="flex items-center justify-end">
                                    @if (Route::has('teacher.students.show'))
                                        <a href="{{ route('teacher.students.show', $s->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus-ring transition">
                                            Lihat Detail
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-6 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data siswa ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($students, 'hasPages') && $students->hasPages())
            <div class="mt-6">
                {{ $students->withQueryString()->links() }}
            </div>
        @endif
    </x-section.conic>
</div>
@endsection
