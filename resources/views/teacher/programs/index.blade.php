{{-- resources/views/teacher/programs/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Program')

@section('content')
@php
    $q        = trim($q ?? request('q', ''));
    $programs = $programs ?? collect();

    // Metrik
    $total     = method_exists($programs, 'total') ? $programs->total()
                 : (method_exists($programs, 'count') ? $programs->count() : (is_iterable($programs) ? count($programs) : 0));
    $pageCount = method_exists($programs, 'count') ? $programs->count()
                 : (is_iterable($programs) ? count($programs) : 0);
    $hasFilter = ($q !== '');

    // Hitung aktif di halaman tampilan
    $activeOnPage = 0;
    foreach ($programs as $p) { if (!empty($p->is_active)) $activeOnPage++; }
@endphp

<div class="space-y-6 sm:space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Kelola Program"
        :subtitle="$hasFilter ? ('Hasil dengan filter — kata kunci: “' . $q . '”.') : 'Buat, edit, atau hapus program pembelajaran yang Anda ajar.'"
        class="rounded-3xl"
    >
        {{-- KPI ringkas: 2 kolom di mobile, 4 di desktop --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 text-center">
            <div class="p-2 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($total) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Total</div>
            </div>
            <div class="p-2 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($pageCount) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Ditampilkan</div>
            </div>
            <div class="p-2 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($activeOnPage) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Aktif (hal.)</div>
            </div>
            <div class="p-2 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $hasFilter ? 'Aktif' : '—' }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Filter</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if ($hasFilter && Route::has('teacher.programs.index'))
                    <a href="{{ route('teacher.programs.index') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition text-sm"
                       aria-label="Hapus filter pencarian program">
                        Hapus Filter
                    </a>
                @endif

                @if (Route::has('teacher.programs.create'))
                    <a href="{{ route('teacher.programs.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition text-sm sm:text-base"
                       aria-label="Buat program baru">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
                        Program Baru
                    </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== KONTEN ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
        {{-- Aksi & Pencarian --}}
        <div class="flex flex-col sm:flex-row items-stretch sm:items-end justify-between gap-3 sm:gap-4 mb-4 sm:mb-5">
            <form method="get" class="w-full sm:max-w-md">
                <label for="q" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari program</label>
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
                        placeholder="Cari berdasarkan nama program…"
                        class="pl-10 pr-3 py-2.5 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm sm:text-base text-slate-700 dark:text-slate-200
                               placeholder-slate-400 dark:placeholder-slate-500"
                    />
                </div>
            </form>
        </div>

        {{-- ====== LIST MOBILE (kartu) ====== --}}
        <ul class="sm:hidden space-y-2">
            @forelse ($programs as $p)
                @php
                    $isActive = !empty($p->is_active);
                    $badgeCls = $isActive
                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                        : 'bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200';
                    $badgeTxt = $isActive ? 'Aktif' : 'Tidak Aktif';
                @endphp
                <li class="rounded-2xl p-3 surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $p->title }}</div>
                            <span class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeCls }}">{{ $badgeTxt }}</span>
                        </div>
                        <div class="shrink-0 flex items-center gap-1.5">
                            @if (Route::has('teacher.programs.edit'))
                                <a href="{{ route('teacher.programs.edit', $p->id) }}"
                                   class="px-3 py-1.5 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus-ring">
                                    Edit
                                </a>
                            @endif
                            @if (Route::has('teacher.programs.destroy'))
                                <form method="post" action="{{ route('teacher.programs.destroy', $p->id) }}"
                                      onsubmit="return confirm('Anda yakin ingin menghapus program ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-rose-500/90 text-white text-xs font-semibold hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="rounded-2xl p-6 text-center text-slate-500 dark:text-slate-400 surface-soft ring-1 ring-slate-900/10 dark:ring-white/10">
                    Tidak ada data program ditemukan.
                </li>
            @endforelse
        </ul>

        {{-- ====== TABEL DESKTOP (sm+) ====== --}}
        <div class="hidden sm:block overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                    <tr class="text-left">
                        <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 dark:text-slate-200">Nama Program</th>
                        <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 dark:text-slate-200">Status</th>
                        <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 dark:text-slate-200 w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                    @forelse ($programs as $p)
                        @php
                            $isActive = !empty($p->is_active);
                            $badgeCls = $isActive
                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                                : 'bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200';
                            $badgeTxt = $isActive ? 'Aktif' : 'Tidak Aktif';
                        @endphp
                        <tr class="bg-white/70 dark:bg-slate-900/40 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                            <td class="p-3 sm:p-3.5 text-slate-800 dark:text-slate-100">{{ $p->title }}</td>
                            <td class="p-3 sm:p-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $badgeCls }}">{{ $badgeTxt }}</span>
                            </td>
                            <td class="p-3 sm:p-3.5">
                                <div class="flex items-center gap-2">
                                    @if (Route::has('teacher.programs.edit'))
                                        <a href="{{ route('teacher.programs.edit', $p->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                                            Edit
                                        </a>
                                    @endif
                                    @if (Route::has('teacher.programs.destroy'))
                                        <form method="post" action="{{ route('teacher.programs.destroy', $p->id) }}"
                                              class="inline-flex"
                                              onsubmit="return confirm('Anda yakin ingin menghapus program ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-500/90 text-white text-xs font-semibold hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-6 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data program ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginasi --}}
        @if (method_exists($programs, 'hasPages') && $programs->hasPages())
            <div class="mt-5 sm:mt-6">
                {{ $programs->withQueryString()->links() }}
            </div>
        @endif
    </x-section.conic>
</div>
@endsection
